from fastapi import APIRouter, Depends, HTTPException
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials

from app.database import get_db
from app.schemas.user import UserCreate, UserResponse, UserUpdate
from app.services.user_service import (
    get_user_by_email,
    create_user,
    update_user,
    delete_user
)
from app.services.security import verify_access_token


router = APIRouter(
    prefix="/users",
    tags=["User Management"]
)

security = HTTPBearer()


# Verify logged-in user
def get_current_user(
    credentials: HTTPAuthorizationCredentials = Depends(security),
    connection=Depends(get_db)
):
    user_id = verify_access_token(credentials.credentials)

    if not user_id:
        raise HTTPException(
            status_code=401,
            detail="Invalid or expired token"
        )

    user = connection.execute(
        "SELECT id, name, email FROM users WHERE id = ?",
        (user_id,)
    ).fetchone()

    if not user:
        raise HTTPException(
            status_code=401,
            detail="User not found"
        )

    return user


# Check user permission
def require_permission(permission_name: str):
    def permission_checker(
        current_user=Depends(get_current_user),
        connection=Depends(get_db)
    ):
        permission = connection.execute(
            """
            SELECT 1
            FROM user_roles ur
            JOIN role_permissions rp ON ur.role_id = rp.role_id
            JOIN permissions p ON rp.permission_id = p.id
            WHERE ur.user_id = ?
            AND p.name = ?
            LIMIT 1
            """,
            (current_user["id"], permission_name)
        ).fetchone()

        if not permission:
            raise HTTPException(
                status_code=403,
                detail="Permission denied"
            )

        return current_user

    return permission_checker


# GET: List all users
@router.get("/", response_model=list[UserResponse])
def list_users(
    current_user=Depends(require_permission("view_users")),
    connection=Depends(get_db)
):
    users = connection.execute(
        """
        SELECT id, name, email,
               email_verified_at, created_at, updated_at
        FROM users
        ORDER BY id DESC
        """
    ).fetchall()

    return [dict(user) for user in users]


# POST: Create new user with role
@router.post("/", response_model=UserResponse, status_code=201)
def register_user(
    user_data: UserCreate,
    current_user=Depends(require_permission("create_users")),
    connection=Depends(get_db)
):
    try:
        new_user = create_user(
            connection=connection,
            name=user_data.name,
            email=user_data.email,
            password=user_data.password,
            role_id=user_data.role_id
        )

        return dict(new_user)

    except ValueError as error:
        raise HTTPException(
            status_code=409,
            detail=str(error)
        )

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="Unable to create user"
        )


# PUT: Update existing user
@router.put("/{user_id}", response_model=UserResponse)
def edit_user(
    user_id: int,
    user_data: UserUpdate,
    current_user=Depends(require_permission("edit_users")),
    connection=Depends(get_db)
):
    try:
        updated_user = update_user(
            connection=connection,
            user_id=user_id,
            name=user_data.name,
            email=user_data.email
        )

        return dict(updated_user)

    except ValueError as error:
        if str(error) == "User not found":
            raise HTTPException(
                status_code=404,
                detail=str(error)
            )

        raise HTTPException(
            status_code=409,
            detail=str(error)
        )

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="Unable to update user"
        )


# DELETE: Delete existing user
@router.delete("/{user_id}")
def remove_user(
    user_id: int,
    current_user=Depends(require_permission("delete_users")),
    connection=Depends(get_db)
):
    try:
        delete_user(
            connection=connection,
            user_id=user_id
        )

        return {
            "message": "User deleted successfully",
            "user_id": user_id
        }

    except ValueError as error:
        if str(error) == "User not found":
            raise HTTPException(
                status_code=404,
                detail=str(error)
            )

        raise HTTPException(
            status_code=400,
            detail=str(error)
        )

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="Unable to delete user"
        )
