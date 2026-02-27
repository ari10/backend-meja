# 🍽️ Resto App - Backend API

Backend API untuk aplikasi manajemen restoran.
Dibangun menggunakan Laravel 12 dan Laravel Sanctum untuk authentication.

---

## 🚀 Features (Current Progress)

* Authentication (API)

  * Register user (multi role: pelayan, kasir)
  * Login user (token based)
  * Get authenticated user
  * Logout (revoke token)

---

## 🛠️ Tech Stack

* Laravel 12
* MySQL
* Laravel Sanctum (API Authentication)

---
## 🗄️ Database

Database menggunakan MySQL.

Table default dari Laravel:
- users
- migrations
- cache, jobs, sessions
---
## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/ari10/backend-meja.git
cd repo-name
```

### 2. Install Dependency

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Edit database di `.env`:

```env
DB_DATABASE=meja_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4. Generate Key

```bash
php artisan key:generate
```

---

### 5. Run Migration

```bash
php artisan migrate
```

---

### 6. Run Server

```bash
php artisan serve
```

Server berjalan di:

```
http://127.0.0.1:8000
```

---

## 🔑 API Endpoint

### Register

```
POST /api/register
```

```json
{
  "name": "User",
  "email": "user@mail.com",
  "password": "123456",
  "role": "pelayan"
}
```

---

### Login

```
POST /api/login
```

```json
{
  "email": "user@mail.com",
  "password": "123456"
}
```

---

### Get User (Auth Required)

```
GET /api/me
```

Header:

```
Authorization: Bearer TOKEN
```

---

### Logout

```
POST /api/logout
```

---

## 📌 Notes

* Menggunakan Laravel Sanctum untuk authentication token.
* Role saat ini:

  * pelayan
  * kasir
* Endpoint lain akan dikembangkan pada tahap berikutnya.

---

## 📦 Next Development

* Middleware Role (Authorization)
* Dashboard Meja
* CRUD Makanan
* Order Management
* Generate Receipt PDF
