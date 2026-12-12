import bcrypt
import sqlite3

from getpass import getpass
from datetime import datetime

from app.database import DATABASE_PATH


def main():
    print("=== CREATE FIRST ADMIN ACCOUNT ===")

    name = input("Admin Name: ").strip()
    email = input("Admin Email: ").strip().lower()

    if len(name) < 2:
        print("Error: Name must contain at least 2 characters.")
        return

    if "@" not in email or "." not in email:
        print("Error: Invalid email address.")
        return

    password = getpass("Admin Password: ")
    confirm_password = getpass("Confirm Password: ")

    if password != confirm_password:
        print("Error: Passwords do not match.")
        return

    password_bytes = password.encode("utf-8")

    if len(password_bytes) < 8 or len(password_bytes) > 72:
        print("Error: Password must be 8 to 72 UTF-8 bytes.")
        return

    hashed_password = bcrypt.hashpw(
        password_bytes,
        bcrypt.gensalt(rounds=12)
    ).decode("utf-8")

    connection = sqlite3.connect(
        DATABASE_PATH,
        timeout=10
    )

    connection.row_factory = sqlite3.Row

    try:
        connection.execute("PRAGMA foreign_keys = ON")
        connection.execute("BEGIN IMMEDIATE")

        # Allow bootstrap only when no users exist
        user_count = connection.execute(
            "SELECT COUNT(*) AS total FROM users"
        ).fetchone()["total"]

        if user_count != 0:
            raise ValueError(
                "Admin bootstrap blocked: Users already exist."
            )

        # Find Admin role
        admin_role = connection.execute(
            "SELECT id FROM roles WHERE name = ?",
            ("Admin",)
        ).fetchone()

        if not admin_role:
            raise ValueError("Admin role not found.")

        now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

        # Create Admin user
        cursor = connection.execute(
            """
            INSERT INTO users (
                name,
                email,
                password,
                created_at,
                updated_at
            )
            VALUES (?, ?, ?, ?, ?)
            """,
            (name, email, hashed_password, now, now)
        )

        user_id = cursor.lastrowid

        # Assign Admin role
        connection.execute(
            """
            INSERT INTO user_roles (user_id, role_id)
            VALUES (?, ?)
            """,
            (user_id, admin_role["id"])
        )

        connection.commit()

        print("\nAdmin Account Created Successfully!")
        print("User ID:", user_id)
        print("Name:", name)
        print("Email:", email)
        print("Role: Admin")
        print("Password: [HIDDEN]")

    except (ValueError, sqlite3.Error) as error:
        connection.rollback()
        print("\nError:", error)

    finally:
        connection.close()


if __name__ == "__main__":
    main()
