from app.database import get_connection

connection = get_connection()

try:
    connection.execute("PRAGMA foreign_keys = ON")

    with connection:

        # 1. Roles Table
        connection.execute("""
            CREATE TABLE IF NOT EXISTS roles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name VARCHAR(100) NOT NULL UNIQUE,
                description TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        """)

        # 2. Permissions Table
        connection.execute("""
            CREATE TABLE IF NOT EXISTS permissions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name VARCHAR(150) NOT NULL UNIQUE,
                description TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        """)

        # 3. User Roles Table
        connection.execute("""
            CREATE TABLE IF NOT EXISTS user_roles (
                user_id INTEGER NOT NULL,
                role_id INTEGER NOT NULL,

                PRIMARY KEY (user_id, role_id),

                FOREIGN KEY (user_id)
                    REFERENCES users(id)
                    ON DELETE CASCADE,

                FOREIGN KEY (role_id)
                    REFERENCES roles(id)
                    ON DELETE CASCADE
            )
        """)

        # 4. Role Permissions Table
        connection.execute("""
            CREATE TABLE IF NOT EXISTS role_permissions (
                role_id INTEGER NOT NULL,
                permission_id INTEGER NOT NULL,

                PRIMARY KEY (role_id, permission_id),

                FOREIGN KEY (role_id)
                    REFERENCES roles(id)
                    ON DELETE CASCADE,

                FOREIGN KEY (permission_id)
                    REFERENCES permissions(id)
                    ON DELETE CASCADE
            )
        """)

        # Insert Default Roles
        roles = [
            ("Admin", "Full system access"),
            ("Manager", "Manage daily business operations"),
            ("Staff", "Perform assigned staff tasks"),
            ("Cashier", "Manage sales and customer payments")
        ]

        connection.executemany("""
            INSERT OR IGNORE INTO roles (name, description)
            VALUES (?, ?)
        """, roles)

    print("RBAC Database Setup: SUCCESS")

    print("\n=== CREATED RBAC TABLES ===")

    for table in [
        "roles",
        "permissions",
        "user_roles",
        "role_permissions"
    ]:
        print(table)

    print("\n=== REGISTERED ROLES ===")

    results = connection.execute(
        "SELECT id, name, description FROM roles ORDER BY id"
    ).fetchall()

    for role in results:
        print(dict(role))

finally:
    connection.close()
