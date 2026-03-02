# 🍽️ POS Backend API (Laravel)

## 📌 Overview

Backend API untuk sistem POS (Point of Sale) restoran menggunakan Laravel + Sanctum.

---

## 🚀 Features

* Authentication (Login, Register, Logout)
* Table Management
* Order Management (Open, Add Item, Process, Close)
* Transaction History
* PDF Receipt (Struk)
* Role-based (Kasir & Pelayan)

---

## 🛠️ Tech Stack

* Laravel 10+
* Laravel Sanctum
* MySQL
* DomPDF

---

## ⚙️ Installation

```bash
git clone https://github.com/ari10/backend-meja.git
cd pos-backend

composer install
cp .env.example .env
php artisan key:generate
```

### Setup Database

```bash
php artisan migrate
php artisan db:seed
```

### Run Server

```bash
php artisan serve
```

---

## 🔐 Authentication

Gunakan Bearer Token:

```
Authorization: Bearer {token}
```

---

## 📡 API Endpoints

### Auth

* POST `/api/register`
* POST `/api/login`
* GET `/api/me`

### Tables

* GET `/api/tables`

### Orders

* POST `/api/orders/open/{tableId}`
* POST `/api/orders/{id}/add-item`
* POST `/api/orders/{id}/process`
* POST `/api/orders/{id}/close`
* GET `/api/orders/{id}`
* GET `/api/orders/history`
* DELETE `/api/orders/{id}`

### Receipt

* GET `/api/orders/{id}/receipt`

---

## 📄 Notes

* Status order: `open → process → closed`
* Meja hanya kembali available saat `closed`

---

## ✅ Status

✔️ Production Ready (Mini Project)
