# Clothing Shop POS – Python Backend

Python FastAPI REST API backend for the Clothing Shop Point of Sale (POS) System.

## 1. Project Overview

This backend provides User Management, Role Management, Permission Management, and JWT Authentication for the Clothing Shop POS System.

It uses the existing Laravel POS SQLite database and is designed to integrate with the Laravel application through REST APIs.

## 2. Technology Stack

- Python 3.11
- FastAPI
- Uvicorn
- SQLite
- bcrypt
- PyJWT
- Pydantic
- python-dotenv

## 3. Project Structure

```text
python_backend/
│
├── app/
│   ├── models/
│   ├── routers/
│   │   ├── auth.py
│   │   ├── user.py
│   │   ├── role.py
│   │   └── permission.py
│   ├── schemas/
│   ├── services/
│   │   ├── auth_service.py
│   │   ├── security.py
│   │   ├── user_service.py
│   │   ├── role_service.py
│   │   └── permission_service.py
│   ├── database.py
│   └── main.py
│
├── create_first_admin.py
├── setup_rbac.py
├── setup_permissions.py
├── setup_role_permissions.py
├── check_database.py
├── check_role_permissions.py
├── requirements.txt
└── .gitignore
```

## 4. Installation

Open PowerShell inside the `python_backend` directory.

Create a virtual environment:

```powershell
python -m venv venv
```

Activate the virtual environment:

```powershell
.\venv\Scripts\Activate.ps1
```

Install dependencies:

```powershell
python -m pip install -r requirements.txt
```

## 5. Environment Configuration

Create a `.env` file inside `python_backend/`.

Add the following configuration:

```env
JWT_SECRET_KEY=YOUR_LONG_RANDOM_SECRET_KEY
```

Keep the actual secret private. Never commit `.env` to GitHub.

## 6. Database Configuration

The backend connects to the existing Laravel SQLite database:

```text
../database/database.sqlite
```

The database connection is configured in:

```text
app/database.py
```

The backend uses Python's built-in `sqlite3` module.

## 7. Database Setup

Run the setup scripts in this order when initializing a new database:

```powershell
python setup_rbac.py
python setup_permissions.py
python setup_role_permissions.py
```

These scripts create and configure the RBAC tables, permissions, and role-permission assignments.

**Important:** Do not run initialization scripts against an existing database without first checking their behavior and backing up the database.

## 8. Create First Admin

Run:

```powershell
python create_first_admin.py
```

The script securely prompts for the Admin account details and password.

It only allows initial Admin creation when the users table is empty.

## 9. Run FastAPI Server

Start the development server:

```powershell
python -m uvicorn app.main:app --reload --port 8001
```

API Base URL:

```text
http://127.0.0.1:8001
```

Interactive API Documentation:

```text
http://127.0.0.1:8001/docs
```

## 10. API Endpoints

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/auth/login` | User login |

### User Management

| Method | Endpoint | Description |
|---|---|---|
| GET | `/users/` | List users |
| POST | `/users/` | Create user |
| PUT | `/users/{user_id}` | Update user |
| DELETE | `/users/{user_id}` | Delete user |

### Role Management

| Method | Endpoint | Description |
|---|---|---|
| GET | `/roles/` | List roles |
| POST | `/roles/` | Create role |
| PUT | `/roles/{role_id}` | Update role |
| DELETE | `/roles/{role_id}` | Delete role |
| GET | `/roles/{role_id}/permissions` | View role permissions |
| PUT | `/roles/{role_id}/permissions` | Assign role permissions |

### Permission Management

| Method | Endpoint | Description |
|---|---|---|
| GET | `/permissions/` | List permissions |
| POST | `/permissions/` | Create permission |
| PUT | `/permissions/{permission_id}` | Update permission |
| DELETE | `/permissions/{permission_id}` | Delete permission |

## 11. Authentication & Security

- JWT Bearer Token Authentication
- Password hashing using bcrypt
- Role-Based Access Control (RBAC)
- Permission checks on protected API endpoints
- Database-backed role and permission verification
- Protected primary Admin account

Protected endpoints require an Authorization header:

```text
Authorization: Bearer YOUR_ACCESS_TOKEN
```

Access tokens expire after 30 minutes.

## 12. Default Roles

| Role | Description |
|---|---|
| Admin | Full system access |
| Manager | Manage daily business operations |
| Staff | Perform assigned staff tasks |
| Cashier | Manage sales and customer payments |

## 13. Development Status

**Implemented:**
- FastAPI backend
- SQLite database integration
- User CRUD APIs
- JWT authentication
- bcrypt password hashing
- Role Management APIs
- Permission Management APIs
- Role-Permission Assignment
- RBAC authorization

**Planned:**
- Laravel frontend integration
- User login integration
- Admin and Staff management interface
- Additional backend services

---

**Project:** Clothing Shop POS System  
**Backend:** Python FastAPI  
**Database:** SQLite  
**Version:** 1.0.0