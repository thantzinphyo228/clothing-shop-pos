from app.database import get_connection

connection = get_connection()

print("=== DATABASE TABLES ===")

tables = connection.execute(
    "SELECT name FROM sqlite_master WHERE type='table' ORDER BY name"
).fetchall()

for table in tables:
    print(table["name"])


print("\n=== USERS TABLE STRUCTURE ===")

columns = connection.execute(
    "PRAGMA table_info(users)"
).fetchall()

for column in columns:
    print(dict(column))


connection.close()

print("\nDatabase Inspection: SUCCESS")
