from app.routers.user import router as user_router
from fastapi import FastAPI
from app.database import get_connection
from app.routers.auth import router as auth_router
from app.routers.role import router as role_router
from app.routers.permission import router as permission_router
app = FastAPI(
    title="Clothing Shop POS API",
    description="Python Backend API for Clothing Shop POS System",
    version="1.0.0"
    
)
app.include_router(user_router)
app.include_router(auth_router)
app.include_router(role_router)
app.include_router(permission_router)

@app.get("/")
def home():
    return {
        "message": "Clothing Shop POS Python Backend is Running!",
        "status": "success"
    }


@app.get("/health")
def health_check():
    connection = None

    try:
        connection = get_connection()

        result = connection.execute(
            "SELECT COUNT(*) AS total FROM users"
        ).fetchone()

        return {
            "status": "healthy",
            "service": "Python Backend",
            "database": "connected",
            "users_count": result["total"]
        }

    except Exception as error:
        return {
            "status": "error",
            "database": "disconnected",
            "message": str(error)
        }

    finally:
        if connection:
            connection.close()
