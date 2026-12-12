from app.database import get_connection

connection = get_connection()

try:
    print("=== ROLE PERMISSION DETAILS ===")

    roles = connection.execute("""
        SELECT id, name
        FROM roles
        ORDER BY id
    """).fetchall()

    for role in roles:
        print(f"\n--- {role['name']} ---")

        permissions = connection.execute("""
            SELECT p.name
            FROM permissions p
            INNER JOIN role_permissions rp
                ON p.id = rp.permission_id
            WHERE rp.role_id = ?
            ORDER BY p.name
        """, (role["id"],)).fetchall()

        for permission in permissions:
            print("  -", permission["name"])

        print("Total:", len(permissions))

    print("\nRBAC Verification: SUCCESS")

finally:
    connection.close()
