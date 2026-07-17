# 🏢 CorpHQ — Enterprise Company Dashboard API

A production-grade REST API built with Laravel 11 for the CorpHQ Company Dashboard.

## 🚀 Tech Stack
- **Laravel 11** — PHP Framework
- **MySQL** — Database
- **Laravel Sanctum** — API Authentication
- **Spatie Laravel Permission** — Roles & Permissions
- **Spatie Activity Log** — Audit Trail

## ✨ Features
- 🔐 JWT-based Authentication (Login/Logout/Register)
- 👥 Role & Permission Management (Admin, Manager, Employee)
- 👨‍💼 Employee Directory API (CRUD + Search + Filter)
- 📋 Project Management API
- ✅ Task Management API with status updates
- 📊 Analytics endpoints
- 🔔 Notifications system
- 📁 File Management
- 🕐 Activity Log / Audit Trail

## 🔑 Demo Credentials
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@company.com | password |
| Manager | manager@company.com | password |
| Employee | employee@company.com | password |

## 🛠️ Installation
```bash
git clone https://github.com/Priyapaulraj0014/company-dashboard-api.git
cd company-dashboard-api
composer install
cp .env.example .env
# Configure your database in .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## 📡 API Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/auth/login | Login |
| POST | /api/auth/logout | Logout |
| GET | /api/auth/me | Current user |
| GET | /api/employees | List employees |
| POST | /api/employees | Create employee |
| GET | /api/projects | List projects |
| POST | /api/projects | Create project |
| GET | /api/tasks | List tasks |
| PATCH | /api/tasks/{id}/status | Update task status |

## 👩‍💻 Developer
**Jeya Priya** — Full Stack Developer
- GitHub: [@Priyapaulraj0014](https://github.com/Priyapaulraj0014)
- LinkedIn: [jeyapriyacp14](https://linkedin.com/in/jeyapriyacp14/)