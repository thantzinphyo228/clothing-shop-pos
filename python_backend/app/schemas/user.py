from pydantic import BaseModel, EmailStr, Field


class UserCreate(BaseModel):
    name: str = Field(min_length=2, max_length=255)
    email: EmailStr
    password: str = Field(min_length=8, max_length=72)
    role_id: int = Field(gt=0)


class UserResponse(BaseModel):
    id: int
    name: str
    email: str
    email_verified_at: str | None = None
    created_at: str | None = None
    updated_at: str | None = None


class UserUpdate(BaseModel):
    name: str = Field(min_length=2, max_length=255)
    email: EmailStr
