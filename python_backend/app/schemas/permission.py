from pydantic import BaseModel, Field


class PermissionCreate(BaseModel):
    name: str = Field(min_length=2, max_length=100)
    description: str | None = Field(default=None, max_length=255)


class PermissionResponse(BaseModel):
    id: int
    name: str
    description: str | None = None
    total_roles: int = 0

class PermissionUpdate(BaseModel):
    name: str = Field(min_length=2, max_length=100)
    description: str | None = Field(default=None, max_length=255)