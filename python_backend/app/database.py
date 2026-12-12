from pathlib import Path
import sqlite3

# Project root directory
BASE_DIR = Path(__file__).resolve().parents[2]

# Existing Laravel SQLite database
DATABASE_PATH = BASE_DIR / "database" / "database.sqlite"


# Database connection
def get_db():
    connection = sqlite3.connect(
        DATABASE_PATH,
        timeout=10,
        check_same_thread=False
    )

    connection.row_factory = sqlite3.Row

    try:
        yield connection
    finally:
        connection.close()


# Direct database connection
def get_connection():
    connection = sqlite3.connect(
        DATABASE_PATH,
        timeout=10
    )

    connection.row_factory = sqlite3.Row

    return connection
