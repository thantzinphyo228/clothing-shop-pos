from fastapi import APIRouter, Depends, HTTPException

from app.database import get_db
from app.routers.user import require_permission
from app.schemas.role import (
    RoleCreate,
    RoleResponse,
    RoleUpdate,
    RolePermissionUpdate
)
from app.services.role_service import (
    create_role,
    update_role,
    delete_role,
    set_role_permissions
)
router = APIRouter(
    prefix="/roles",
    tags=["Role Management"]
)


# GET: List all roles
@router.get("/")
def list_roles(
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    roles = connection.execute(
        """
        SELECT
            r.id,
            r.name,
            r.description,
            COUNT(DISTINCT ur.user_id) AS total_users
        FROM roles r
        LEFT JOIN user_roles ur ON ur.role_id = r.id
        GROUP BY r.id
        ORDER BY r.id ASC
        """
    ).fetchall()

    return [dict(role) for role in roles]

# POST: Create new role
@router.post("/", response_model=RoleResponse, status_code=201)
def create_new_role(
    role_data: RoleCreate,
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    try:
        role = create_role(
            connection,
            role_data.name,
            role_data.description
        )

        return {
            "id": role["id"],
            "name": role["name"],
            "description": role["description"],
            "total_users": 0
        }

    except ValueError as error:
        raise HTTPException(
            status_code=409,
            detail=str(error)
        )

# PUT: Update existing role
@router.put("/{role_id}", response_model=RoleResponse)
def update_existing_role(
    role_id: int,
    role_data: RoleUpdate,
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    try:
        role = update_role(
            connection,
            role_id,
            role_data.name,
            role_data.description
        )

        return {
            "id": role["id"],
            "name": role["name"],
            "description": role["description"],
            "total_users": connection.execute(
                "SELECT COUNT(*) FROM user_roles WHERE role_id = ?",
                (role_id,)
            ).fetchone()[0]
        }

    
    except PermissionError as error:
        raise HTTPException(status_code=403, detail=str(error))

    except LookupError as error:
        raise HTTPException(status_code=404, detail=str(error))

    except ValueError as error:
        raise HTTPException(status_code=409, detail=str(error))


# DELETE: Delete existing role
@router.delete("/{role_id}")
def delete_existing_role(
    role_id: int,
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    try:
        delete_role(connection, role_id)

        return {
            "message": "Role deleted successfully",
            "role_id": role_id
        }

    except PermissionError as error:
        raise HTTPException(status_code=400, detail=str(error))

    except LookupError as error:
        raise HTTPException(status_code=404, detail=str(error))

    except ValueError as error:
        raise HTTPException(status_code=409, detail=str(error))

@router.get("/{role_id}/permissions")
def get_role_permissions(
    role_id: int,
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    role = connection.execute(
        """
        SELECT id, name, description
        FROM roles
        WHERE id = ?
        """,
        (role_id,)
    ).fetchone()

    if not role:
        raise HTTPException(
            status_code=404,
            detail="Role not found"
        )

    permissions = connection.execute(
        """
        SELECT p.id, p.name, p.description
        FROM permissions p
        INNER JOIN role_permissions rp
            ON rp.permission_id = p.id
        WHERE rp.role_id = ?
        ORDER BY p.id ASC
        """,
        (role_id,)
    ).fetchall()

    return {
        "role": dict(role),
        "total_permissions": len(permissions),
        "permissions": [
            dict(permission) for permission in permissions
        ]
    }

@router.put("/{role_id}/permissions")
def update_role_permissions(
    role_id: int,
    permission_data: RolePermissionUpdate,
    current_user=Depends(require_permission("manage_roles")),
    connection=Depends(get_db)
):
    try:
        set_role_permissions(
            connection,
            role_id,
            permission_data.permission_ids
        )

        return {
            "message": "Role permissions updated successfully",
            "role_id": role_id,
            "total_permissions": len(
                permission_data.permission_ids
            )
        }

    except LookupError as error:
        raise HTTPException(
            status_code=404,
            detail=str(error)
        )

    except PermissionError as error:
        raise HTTPException(
            status_code=403,
            detail=str(error)
        )

    except ValueError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )