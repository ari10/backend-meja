# 🍽️ Resto App - Backend API

Backend API untuk aplikasi manajemen restoran, dibangun menggunakan Laravel.

---

## 🚀 Features

### 🔐 Authentication

* Login & Register
* Token-based authentication (Sanctum)
* Role: kasir & pelayan

### 🪑 Table Management

* List meja
* Status meja (available / occupied)

### 🍔 Food Management

* List menu makanan

### 🧾 Order System

* Open order berdasarkan meja
* Tambah item ke order
* Hitung total otomatis
* Detail order
* Close order

---

## 🛠️ Tech Stack

* Laravel 12
* MySQL
* Laravel Sanctum

---

## ⚙️ Installation

```bash
git clone https://github.com/ari10/backend-meja.git
cd backend-repo
composer install
cp .env.example .env
php artisan key:generate
```

---

## 🗄️ Database Setup

```bash
php artisan migrate:fresh --seed
```

---

## ▶️ Run Server

```bash
php artisan serve
```

---

## 🔑 API Endpoints

### Auth

* POST `/api/register`
* POST `/api/login`
* POST `/api/logout`

### Tables

* GET `/api/tables`

### Foods

* GET `/api/foods`

### Orders

* POST `/api/orders/open/{tableId}`
* POST `/api/orders/{id}/add-item`
* GET `/api/orders/{id}`
* POST `/api/orders/{id}/close`

---

## 📌 Notes

* Semua endpoint (kecuali login & register) menggunakan Bearer Token
* Seeder otomatis membuat:

  * 20 meja
  * beberapa menu makanan
