from datetime import datetime
from typing import Optional


class User:
    def __init__(
        self,
        id: int,
        name: str,
        email: str,
        password: str,
        email_verified_at: Optional[str] = None,
        remember_token: Optional[str] = None,
        created_at: Optional[str] = None,
        updated_at: Optional[str] = None
    ):
        self.id = id
        self.name = name
        self.email = email
        self.password = password
        self.email_verified_at = email_verified_at
        self.remember_token = remember_token
        self.created_at = created_at
        self.updated_at = updated_at
