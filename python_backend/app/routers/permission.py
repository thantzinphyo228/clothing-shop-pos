from fastapi import APIRouter, Depends

from app.database import get_db
from app.routers.user import require_permission
from fastapi import HTTPException
from app.schemas.permission import (
    PermissionCreate,
    PermissionResponse,
    PermissionUpdate
)

from app.services.permission_service import (
    create_permission,
    update_permission,
    delete_permission
)
router = APIRouter(
    prefix="/permissions",
    tags=["Permission Management"]
)


# GET: List all permissions
@router.get("/")
def list_permissions(
    current_user=Depends(require_permission("manage_permissions")),
    connection=Depends(get_db)
):
    permissions = connection.execute(
        """
        SELECT
            p.id,
            p.name,
            p.description,
            COUNT(DISTINCT rp.role_id) AS total_roles
        FROM permissions p
        LEFT JOIN role_permissions rp
            ON rp.permission_id = p.id
        GROUP BY p.id
        ORDER BY p.id ASC
        """
    ).fetchall()

    return [dict(permission) for permission in permissions]

# POST: Create new permission
@router.post("/", response_model=PermissionResponse, status_code=201)
def create_new_permission(
    permission_data: PermissionCreate,
    current_user=Depends(require_permission("manage_permissions")),
    connection=Depends(get_db)
):
    try:
        permission = create_permission(
            connection,
            permission_data.name,
            permission_data.description
        )

        return {
            "id": permission["id"],
            "name": permission["name"],
            "description": permission["description"],
            "total_roles": 0
        }

    except ValueError as error:
        raise HTTPException(
            status_code=409,
            detail=str(error)
        )

# PUT: Update existing permission
@router.put("/{permission_id}", response_model=PermissionResponse)
def update_existing_permission(
    permission_id: int,
    permission_data: PermissionUpdate,
    current_user=Depends(require_permission("manage_permissions")),
    connection=Depends(get_db)
):
    try:
        permission = update_permission(
            connection,
            permission_id,
            permission_data.name,
            permission_data.description
        )

        total_roles = connection.execute(
            """
            SELECT COUNT(DISTINCT role_id)
            FROM role_permissions
            WHERE permission_id = ?
            """,
            (permission_id,)
        ).fetchone()[0]

        return {
            "id": permission["id"],
            "name": permission["name"],
            "description": permission["description"],
            "total_roles": total_roles
        }

    except LookupError as error:
        raise HTTPException(status_code=404, detail=str(error))

    except ValueError as error:
        raise HTTPException(status_code=409, detail=str(error))

# DELETE: Delete existing permission
@router.delete("/{permission_id}")
def delete_existing_permission(
    permission_id: int,
    current_user=Depends(require_permission("manage_permissions")),
    connection=Depends(get_db)
):
    try:
        delete_permission(connection, permission_id)

        return {
            "message": "Permission deleted successfully",
            "permission_id": permission_id
        }

    except PermissionError as error:
        raise HTTPException(status_code=400, detail=str(error))

    except LookupError as error:
        raise HTTPException(status_code=404, detail=str(error))

    except ValueError as error:
        raise HTTPException(status_code=409, detail=str(error))