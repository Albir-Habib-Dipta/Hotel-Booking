# 🏨 LuxStay Hotel Management System

**Laravel 12 · PHP 8.2 · MySQL**

A fully-featured hotel management system with user authentication, room management, and booking workflows.

---

## ✅ What's Included

| Feature | Details |
|---|---|
| **Framework** | Laravel 12 (latest stable) |
| **PHP** | 8.2+ |
| **Database** | MySQL (migrated from SQLite) |
| **Auth** | Laravel built-in session auth |
| **Models** | User, Room, Booking with Eloquent relationships |
| **Controllers** | AuthController, BookingController, DashboardController, HomeController |
| **Migrations** | users, rooms, bookings, sessions, cache, jobs tables |
| **Seeders** | Admin + Guest users, 8 sample rooms |
| **Views** | Blade with Bootstrap 5.3 + FontAwesome |

---

## 🚀 Quick Setup

### 1. Requirements
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js + npm

### 2. Install Dependencies
```bash
composer install
npm install && npm run build
```

### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create MySQL Database
```sql
CREATE DATABASE hotel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 6. Start the Server
```bash
php artisan serve
```

Open: **http://localhost:8000**

---

## 🔑 Demo Login Credentials

| Role | Email | Password |
|---|---|---|
| Guest | guest@hotel.com | password |
| Admin | admin@hotel.com | password |

---

## 📁 Project Structure

```
app/
  Http/Controllers/
    AuthController.php       ← Login, Register, Logout
    BookingController.php    ← Create, Store, My Bookings, Cancel
    DashboardController.php  ← Dashboard stats
    HomeController.php       ← Landing page
  Models/
    User.php                 ← With phone, role, bookings()
    Room.php                 ← Room types, amenities
    Booking.php              ← Full booking lifecycle

database/
  migrations/
    ..._create_users_table.php
    ..._create_rooms_table.php      ← NEW
    ..._create_bookings_table.php   ← NEW
    ..._add_phone_role_to_users.php ← NEW
  seeders/
    DatabaseSeeder.php              ← Users + 8 Rooms

resources/views/
  layouts/app.blade.php       ← Main layout with navbar
  home.blade.php              ← Landing page with rooms
  dashboard.blade.php         ← User dashboard with stats
  auth/
    login.blade.php
    register.blade.php
  booking/
    create.blade.php          ← Booking form with live price calc
    my-bookings.blade.php     ← User's bookings list

routes/web.php                ← Clean named routes with middleware
```

---

## 🛠 Useful Artisan Commands

```bash
# Check DB connection
php artisan tinker
>>> DB::connection()->getPdo()
>>> User::count()
>>> Room::count()
>>> Booking::count()

# Clear all caches after .env changes
php artisan config:clear && php artisan cache:clear && php artisan view:clear

# Re-run migrations fresh (⚠ deletes all data)
php artisan migrate:fresh --seed
```

---

## 🔄 Key Changes from Original

| Before | After |
|---|---|
| `DB_CONNECTION=sqlite` | `DB_CONNECTION=mysql` |
| All routes were closures | Proper named route + controller MVC |
| POST /login redirected blindly | Real `Auth::attempt()` with session |
| No Room or Booking model | Full `Room` + `Booking` Eloquent models |
| No migrations for rooms/bookings | 3 new migrations added |
| booking.blade.php was JS-only (no backend) | Full server-side booking with validation |
| Mixed view styles, no layout | Unified `layouts/app.blade.php` |
