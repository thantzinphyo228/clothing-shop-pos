from app.database import get_connection

connection = get_connection()

# Admin receives all permissions.
role_permissions = {
    "Admin": "*",

    "Manager": [
        "view_dashboard",

        "view_products", "create_products",
        "edit_products", "delete_products",

        "view_categories", "create_categories",
        "edit_categories", "delete_categories",

        "view_customers", "create_customers",
        "edit_customers", "delete_customers",

        "view_suppliers", "create_suppliers",
        "edit_suppliers", "delete_suppliers",

        "view_purchases", "create_purchases",

        "view_sales", "create_sales", "cancel_sales",

        "view_payments", "create_payments",

        "view_expenses", "create_expenses", "edit_expenses",

        "view_reports", "export_reports",

        "view_users"
    ],

    "Staff": [
        "view_dashboard",

        "view_products",
        "view_categories",

        "view_customers", "create_customers", "edit_customers",

        "view_suppliers",
        "view_purchases",

        "view_sales", "create_sales",

        "view_payments", "create_payments"
    ],

    "Cashier": [
        "view_dashboard",

        "view_products",
        "view_categories",

        "view_customers", "create_customers",

        "view_sales", "create_sales",

        "view_payments", "create_payments"
    ]
}

try:
    with connection:

        for role_name, permission_names in role_permissions.items():

            # Find Role
            role = connection.execute(
                "SELECT id FROM roles WHERE name = ?",
                (role_name,)
            ).fetchone()

            if role is None:
                raise ValueError(f"Role not found: {role_name}")

            role_id = role["id"]

            # Admin gets all permissions
            if permission_names == "*":
                permissions = connection.execute(
                    "SELECT id FROM permissions"
                ).fetchall()

            else:
                placeholders = ",".join(
                    "?" for _ in permission_names
                )

                permissions = connection.execute(
                    f"""
                    SELECT id FROM permissions
                    WHERE name IN ({placeholders})
                    """,
                    permission_names
                ).fetchall()

                if len(permissions) != len(permission_names):
                    raise ValueError(
                        f"Some permissions are missing for {role_name}"
                    )

            # Assign permissions to role
            connection.executemany(
                """
                INSERT OR IGNORE INTO role_permissions
                (role_id, permission_id)
                VALUES (?, ?)
                """,
                [(role_id, p["id"]) for p in permissions]
            )

    print("Role Permission Setup: SUCCESS")

    print("\n=== ROLE PERMISSION SUMMARY ===")

    results = connection.execute("""
        SELECT
            roles.name AS role_name,
            COUNT(role_permissions.permission_id) AS total_permissions
        FROM roles
        LEFT JOIN role_permissions
            ON roles.id = role_permissions.role_id
        GROUP BY roles.id
        ORDER BY roles.id
    """).fetchall()

    for row in results:
        print(f"{row['role_name']}: {row['total_permissions']} permissions")

finally:
    connection.close()
