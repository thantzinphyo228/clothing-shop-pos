from datetime import datetime


def create_permission(connection, name: str, description: str | None = None):
    # Check duplicate permission name
    existing_permission = connection.execute(
        """
        SELECT id
        FROM permissions
        WHERE LOWER(name) = LOWER(?)
        """,
        (name,)
    ).fetchone()

    if existing_permission:
        raise ValueError("Permission name already exists")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    cursor = connection.execute(
        """
        INSERT INTO permissions (name, description, created_at, updated_at)
        VALUES (?, ?, ?, ?)
        """,
        (name.strip(), description, now, now)
    )

    connection.commit()

    return connection.execute(
        """
        SELECT id, name, description
        FROM permissions
        WHERE id = ?
        """,
        (cursor.lastrowid,)
    ).fetchone()

def update_permission(connection, permission_id: int, name: str, description: str | None = None):
    # Check permission exists
    existing_permission = connection.execute(
        "SELECT id FROM permissions WHERE id = ?",
        (permission_id,)
    ).fetchone()

    if not existing_permission:
        raise LookupError("Permission not found")

    # Check duplicate name
    duplicate_permission = connection.execute(
        """
        SELECT id
        FROM permissions
        WHERE LOWER(name) = LOWER(?)
        AND id != ?
        """,
        (name, permission_id)
    ).fetchone()

    if duplicate_permission:
        raise ValueError("Permission name already exists")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    connection.execute(
        """
        UPDATE permissions
        SET name = ?, description = ?, updated_at = ?
        WHERE id = ?
        """,
        (name.strip(), description, now, permission_id)
    )

    connection.commit()

    return connection.execute(
        """
        SELECT id, name, description
        FROM permissions
        WHERE id = ?
        """,
        (permission_id,)
    ).fetchone()

def delete_permission(connection, permission_id: int):
    # Check permission exists
    permission = connection.execute(
        "SELECT id FROM permissions WHERE id = ?",
        (permission_id,)
    ).fetchone()

    if not permission:
        raise LookupError("Permission not found")

    # Protect core system permissions
    if permission_id <= 36:
        raise PermissionError("Cannot delete built-in system permissions")

    # Check assigned roles
    assigned_roles = connection.execute(
        """
        SELECT COUNT(*)
        FROM role_permissions
        WHERE permission_id = ?
        """,
        (permission_id,)
    ).fetchone()[0]

    if assigned_roles > 0:
        raise ValueError("Cannot delete a permission assigned to roles")

    connection.execute(
        "DELETE FROM permissions WHERE id = ?",
        (permission_id,)
    )

    connection.commit()

    return True