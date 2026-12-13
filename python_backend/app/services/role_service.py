from datetime import datetime


def create_role(connection, name: str, description: str | None = None):
    # Check duplicate role name
    existing_role = connection.execute(
        """
        SELECT id
        FROM roles
        WHERE LOWER(name) = LOWER(?)
        """,
        (name,)
    ).fetchone()

    if existing_role:
        raise ValueError("Role name already exists")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    cursor = connection.execute(
        """
        INSERT INTO roles (name, description, created_at, updated_at)
        VALUES (?, ?, ?, ?)
        """,
        (name.strip(), description, now, now)
    )

    connection.commit()

    return connection.execute(
        """
        SELECT id, name, description
        FROM roles
        WHERE id = ?
        """,
        (cursor.lastrowid,)
    ).fetchone()

def update_role(connection, role_id: int, name: str, description: str | None = None):
    # Protect built-in system roles
    if role_id in (1, 2, 3, 4):
        raise PermissionError(
            "Cannot modify built-in system roles"
        )
    # Check role exists
    existing_role = connection.execute(
        "SELECT id FROM roles WHERE id = ?",
        (role_id,)
    ).fetchone()

    if not existing_role:
        raise LookupError("Role not found")

    # Check duplicate name
    duplicate_role = connection.execute(
        """
        SELECT id
        FROM roles
        WHERE LOWER(name) = LOWER(?)
        AND id != ?
        """,
        (name, role_id)
    ).fetchone()

    if duplicate_role:
        raise ValueError("Role name already exists")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    connection.execute(
        """
        UPDATE roles
        SET name = ?, description = ?, updated_at = ?
        WHERE id = ?
        """,
        (name.strip(), description, now, role_id)
    )

    connection.commit()

    return connection.execute(
        """
        SELECT id, name, description
        FROM roles
        WHERE id = ?
        """,
        (role_id,)
    ).fetchone()

def delete_role(connection, role_id: int):
    # Protect built-in system roles
    if role_id in (1, 2, 3, 4):
        raise PermissionError("Cannot delete built-in system roles")

    # Check role exists
    role = connection.execute(
        "SELECT id FROM roles WHERE id = ?",
        (role_id,)
    ).fetchone()

    if not role:
        raise LookupError("Role not found")

    # Check assigned users
    assigned_users = connection.execute(
        """
        SELECT COUNT(*)
        FROM user_roles
        WHERE role_id = ?
        """,
        (role_id,)
    ).fetchone()[0]

    if assigned_users > 0:
        raise ValueError("Cannot delete a role assigned to users")

    connection.execute(
        "DELETE FROM role_permissions WHERE role_id = ?",
        (role_id,)
    )

    connection.execute(
        "DELETE FROM roles WHERE id = ?",
        (role_id,)
    )

    connection.commit()

    return True

def set_role_permissions(
    connection,
    role_id: int,
    permission_ids: list[int]
):
    # Prevent modifying Admin permissions
    if role_id == 1:
        raise PermissionError(
            "Cannot modify Admin role permissions"
        )

    # Check role exists
    role = connection.execute(
        "SELECT id FROM roles WHERE id = ?",
        (role_id,)
    ).fetchone()

    if not role:
        raise LookupError("Role not found")

    # Check duplicate permission IDs
    if len(permission_ids) != len(set(permission_ids)):
        raise ValueError("Duplicate permission IDs are not allowed")

    # Check all permissions exist
    for permission_id in permission_ids:
        permission = connection.execute(
            "SELECT id FROM permissions WHERE id = ?",
            (permission_id,)
        ).fetchone()

        if not permission:
            raise LookupError(
                f"Permission ID {permission_id} not found"
            )

    try:
        connection.execute("BEGIN")

        connection.execute(
            "DELETE FROM role_permissions WHERE role_id = ?",
            (role_id,)
        )

        connection.executemany(
            """
            INSERT INTO role_permissions (role_id, permission_id)
            VALUES (?, ?)
            """,
            [
                (role_id, permission_id)
                for permission_id in permission_ids
            ]
        )

        connection.commit()

    except Exception:
        connection.rollback()
        raise

    return True