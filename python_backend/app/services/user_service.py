import bcrypt
import sqlite3

from datetime import datetime


def get_user_by_email(connection: sqlite3.Connection, email: str):
    return connection.execute(
        """
        SELECT id, name, email, password,
               email_verified_at, created_at, updated_at
        FROM users
        WHERE lower(email) = lower(?)
        LIMIT 1
        """,
        (email,)
    ).fetchone()


def create_user(
    connection: sqlite3.Connection,
    name: str,
    email: str,
    password: str,
    role_id: int
):
    existing_user = get_user_by_email(connection, email)

    if existing_user:
        raise ValueError("Email already exists")

    # Check role
    role = connection.execute(
        "SELECT id FROM roles WHERE id = ?",
        (role_id,)
    ).fetchone()

    if not role:
        raise ValueError("Invalid role ID")

    password_bytes = password.encode("utf-8")

    if len(password_bytes) > 72:
        raise ValueError("Password must not exceed 72 UTF-8 bytes")

    hashed_password = bcrypt.hashpw(
        password_bytes,
        bcrypt.gensalt(rounds=12)
    ).decode("utf-8")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    try:
        connection.execute("BEGIN")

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

        # Assign role
        connection.execute(
            """
            INSERT INTO user_roles (user_id, role_id)
            VALUES (?, ?)
            """,
            (user_id, role_id)
        )

        connection.commit()

        return connection.execute(
            """
            SELECT id, name, email, created_at, updated_at
            FROM users
            WHERE id = ?
            """,
            (user_id,)
        ).fetchone()

    except Exception:
        connection.rollback()
        raise


def update_user(
    connection: sqlite3.Connection,
    user_id: int,
    name: str,
    email: str
):
    existing_user = connection.execute(
        """
        SELECT id FROM users
        WHERE lower(email) = lower(?)
        AND id != ?
        LIMIT 1
        """,
        (email, user_id)
    ).fetchone()

    if existing_user:
        raise ValueError("Email already exists")

    user = connection.execute(
        "SELECT id FROM users WHERE id = ?",
        (user_id,)
    ).fetchone()

    if not user:
        raise ValueError("User not found")

    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    connection.execute(
        """
        UPDATE users
        SET name = ?, email = ?, updated_at = ?
        WHERE id = ?
        """,
        (name, email, now, user_id)
    )

    connection.commit()

    return connection.execute(
        """
        SELECT id, name, email, created_at, updated_at
        FROM users
        WHERE id = ?
        """,
        (user_id,)
    ).fetchone()


def delete_user(
    connection: sqlite3.Connection,
    user_id: int
):
    user = connection.execute(
        "SELECT id FROM users WHERE id = ?",
        (user_id,)
    ).fetchone()

    if not user:
        raise ValueError("User not found")

    if user_id == 1:
        raise ValueError("Cannot delete the primary Admin account")

    connection.execute("BEGIN")

    try:
        connection.execute(
            "DELETE FROM user_roles WHERE user_id = ?",
            (user_id,)
        )

        connection.execute(
            "DELETE FROM users WHERE id = ?",
            (user_id,)
        )

        connection.commit()

        return True

    except Exception:
        connection.rollback()
        raise
