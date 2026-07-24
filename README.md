# 🎪 EventHub - Event Organizing System

![Laravel](https://img.shields.io/badge/Laravel-10-red?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8-orange?style=flat&logo=mysql)
![Status](https://img.shields.io/badge/Status-Completed-brightgreen)

## 📋 Overview

**EventHub** is a full-stack event management system built with Laravel 10 and MySQL. It allows event organizers to create and manage events, attendees to register and purchase tickets, and administrators to oversee the entire platform with role-based access control.

### Key Highlights

- ✅ Role-based access control (Admin, Organizer, Attendee, Visitor)
- ✅ Secure authentication with bcrypt hashing
- ✅ Event creation & management with capacity control
- ✅ Ticket booking & payment simulation
- ✅ Organizer approval workflow
- ✅ Revenue tracking & analytics
- ✅ Fully responsive design

---

## ✨ Features

### 🔐 Authentication & Registration

- Register as **Attendee** (immediate activation) or **Organizer** (pending admin approval)
- Secure login with email/password
- Role-based redirection after login
- Session-based authentication

### 🎯 Core Features

- **Event Management** - Create, edit, delete events with status (Draft/Confirmed/Cancelled)
- **Event Listings** - Browse events with filters (category, date, location) & pagination (6 per page)
- **Ticket Booking** - Purchase tickets with capacity validation & unique reference codes
- **Payment Simulation** - Dummy payment page for paid events
- **Booking Management** - View & cancel bookings (with 1-day deadline before event)
- **Admin Dashboard** - Stats cards, user/event management, organizer approvals

### 🛡️ Security Features

- CSRF protection on all forms
- Bcrypt password hashing
- Role-based middleware for route protection
- Server-side validation on all POST requests
- Duplicate email prevention

### 📊 Additional Features

- **Organizer Approval Workflow** - Admin must approve organizers before activation
- **Revenue Tracking** - Total revenue from all paid bookings
- **Capacity Management** - Auto-disable booking when event is full
- **Role Promotion/Demotion** - Admin can change user roles
- **Flash Notifications** - Success/error messages for every action
- **Responsive Design** - Works on all screen sizes (desktop, tablet, mobile)

---

## 🛠 Tech Stack

| Component          | Technology                             |
| ------------------ | -------------------------------------- |
| **Backend**        | Laravel 10 (PHP 8.2)                   |
| **Database**       | MySQL 8 / SQLite                       |
| **Frontend**       | Blade Templates, HTML5, CSS3           |
| **Authentication** | Laravel Auth (Session-based)           |
| **Validation**     | JavaScript (Client) + Laravel (Server) |
| **File Storage**   | Laravel Storage (Public Disk)          |

---

## 👥 User Roles

| Role          | Access Level | Description                                                            |
| ------------- | ------------ | ---------------------------------------------------------------------- |
| **Visitor**   | Lowest       | Unauthenticated user - can view landing page, events, register & login |
| **Attendee**  | Low          | Browse events, purchase tickets, view & cancel bookings                |
| **Organizer** | Medium       | Create, edit, delete own events (requires admin approval)              |
| **Admin**     | Full         | Full system access - manages users, events, bookings & approvals       |

---

## 💻 Installation

### Prerequisites

- PHP 8.2+
- Composer
- MySQL 8 / SQLite

### Steps

```bash
# 1. Clone repository
git clone https://github.com/your-username/eventhub.git
cd eventhub

# 2. Install dependencies
composer install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Configure .env file - Update database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventhub
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations & seeders
php artisan migrate
php artisan db:seed

# 6. Create storage link
php artisan storage:link

# 7. Start server
php artisan serve
```
