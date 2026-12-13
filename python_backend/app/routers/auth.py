
from fastapi import APIRouter, Depends, HTTPException

from app.database import get_db
from app.schemas.auth import LoginRequest, TokenResponse
from app.services.auth_service import authenticate_user
from app.routers.user import get_current_user


router = APIRouter(
    prefix="/auth",
    tags=["Authentication"]
)


@router.post("/login", response_model=TokenResponse)
def login(
    login_data: LoginRequest,
    connection=Depends(get_db)
):
    result = authenticate_user(
        connection=connection,
        email=login_data.email,
        password=login_data.password
    )

    if not result:
        raise HTTPException(
            status_code=401,
            detail="Invalid email or password"
        )

    return result


@router.get("/me")
def get_authenticated_user(
    current_user=Depends(get_current_user),
    connection=Depends(get_db)
):
    user_id = current_user["id"]

    # Get user's roles
    roles = connection.execute(
        """
        SELECT r.id, r.name, r.description
        FROM user_roles ur
        JOIN roles r ON ur.role_id = r.id
        WHERE ur.user_id = ?
        ORDER BY r.id
        """,
        (user_id,)
    ).fetchall()

    # Get user's permissions
    permissions = connection.execute(
        """
        SELECT DISTINCT p.id, p.name, p.description
        FROM user_roles ur
        JOIN role_permissions rp ON ur.role_id = rp.role_id
        JOIN permissions p ON rp.permission_id = p.id
        WHERE ur.user_id = ?
        ORDER BY p.name
        """,
        (user_id,)
    ).fetchall()

    return {
        "id": user_id,
        "name": current_user["name"],
        "email": current_user["email"],
        "roles": [dict(role) for role in roles],
        "permissions": [
            dict(permission) for permission in permissions
        ]
    }
