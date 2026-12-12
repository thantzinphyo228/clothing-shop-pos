from app.database import get_connection

connection = get_connection()

permissions = [
    # Dashboard
    ("view_dashboard", "View dashboard"),

    # Products
    ("view_products", "View products"),
    ("create_products", "Create products"),
    ("edit_products", "Edit products"),
    ("delete_products", "Delete products"),

    # Categories
    ("view_categories", "View categories"),
    ("create_categories", "Create categories"),
    ("edit_categories", "Edit categories"),
    ("delete_categories", "Delete categories"),

    # Customers
    ("view_customers", "View customers"),
    ("create_customers", "Create customers"),
    ("edit_customers", "Edit customers"),
    ("delete_customers", "Delete customers"),

    # Suppliers
    ("view_suppliers", "View suppliers"),
    ("create_suppliers", "Create suppliers"),
    ("edit_suppliers", "Edit suppliers"),
    ("delete_suppliers", "Delete suppliers"),

    # Purchases
    ("view_purchases", "View purchases"),
    ("create_purchases", "Create purchases"),

    # Sales
    ("view_sales", "View sales"),
    ("create_sales", "Create sales"),
    ("cancel_sales", "Cancel sales"),

    # Payments
    ("view_payments", "View customer payments"),
    ("create_payments", "Create customer payments"),

    # Expenses
    ("view_expenses", "View expenses"),
    ("create_expenses", "Create expenses"),
    ("edit_expenses", "Edit expenses"),
    ("delete_expenses", "Delete expenses"),

    # Reports
    ("view_reports", "View reports"),
    ("export_reports", "Export reports"),

    # User Management
    ("view_users", "View users"),
    ("create_users", "Create users"),
    ("edit_users", "Edit users"),
    ("delete_users", "Delete users"),

    # Role Management
    ("manage_roles", "Manage roles"),
    ("manage_permissions", "Manage permissions"),
]

try:
    with connection:
        connection.executemany("""
            INSERT OR IGNORE INTO permissions (name, description)
            VALUES (?, ?)
        """, permissions)

    total = connection.execute(
        "SELECT COUNT(*) FROM permissions"
    ).fetchone()[0]

    print("Permission Setup: SUCCESS")
    print("Total Permissions:", total)

    print("\n=== REGISTERED PERMISSIONS ===")

    rows = connection.execute("""
        SELECT id, name, description
        FROM permissions
        ORDER BY id
    """).fetchall()

    for row in rows:
        print(dict(row))

finally:
    connection.close()
