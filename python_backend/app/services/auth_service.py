from app.services.user_service import get_user_by_email
from app.services.security import verify_password, create_access_token


def authenticate_user(connection, email: str, password: str):
    user = get_user_by_email(connection, email)

    if not user:
        return None

    if not verify_password(password, user["password"]):
        return None

    access_token = create_access_token(user["id"])

    return {
        "access_token": access_token,
        "token_type": "bearer"
    }
