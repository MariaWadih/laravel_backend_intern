# 🚗 BabiAuto: Vehicle Rental & Fleet Management API

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

## 📋 Executive Summary
BabiAuto is a comprehensive backend solution for a vehicle rental and fleet management system. Built using **Laravel 11** and secured with **Laravel Sanctum**, this API provides robust endpoints for managing the entire vehicle lifecycle, streamlining user reservations with real-time availability checks, and integrating payment tracking.

---

## ✨ Core Features

### 🔐 Authentication & Security
- **Secure Onboarding**: Token-based authentication using Laravel Sanctum.
- **Role-Based Access Control (RBAC)**: Strict separation between **Customers** and **Admins**.
- **User Profiles**: Manage personal details and track rental history.
- **Password Recovery**: Integrated security flows.

### 🚘 Fleet Management
- **Dynamic Catalog**: Advanced filtering by category, availability, and location.
- **Rich Profiles**: Track make, model, year, and high-resolution images.
- **Maintenance Tracking**: Log repairs and inspections to ensure fleet safety.
- **Tiered Pricing**: Support for daily, weekly, and monthly rates.

### 📅 Reservation Engine
- **Conflict Prevention**: Real-time validation to prevent overlapping bookings.
- **Automated Billing**: Logic-driven cost calculation based on duration.
- **Insurance Integration**: Attach multiple insurance plans with dynamic pricing.
- **Lifecycle Management**: Track status from `pending` to `completed`.

### 💳 Payment & Transactions
- **Secure Logging**: Automated payment tracking linked to reservations.
- **Workflow Automation**: Reservations automatically confirm upon successful payment.
- **Ownership Verification**: Multi-layer security to prevent unauthorized transactions.

---

## 🛠️ Technical Stack
- **Framework**: [Laravel 11.x](https://laravel.com)
- **Authentication**: Laravel Sanctum
- **Database**: SQLite (Development) / Relational Database
- **API Standard**: RESTful JSON API
- **Utilities**: Carbon for date/time management

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2 or higher
- Composer
- SQLite (or your preferred database)

### Installation
1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd laravel_backend_intern
   ```

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Migration**:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Run the server**:
   ```bash
   php artisan serve
   ```

---

## 📮 API Documentation
The API collection and environment files are located in the `/postman` directory:
- **Collection**: `postman/BabiAuto-intern.postman_collection.json`
- **Environment**: `postman/BabiAuto Local.postman_environment.json`

Import these into [Postman](https://www.postman.com/) to start testing the endpoints.

---

## 📜 License
This project is open-sourced software licensed under the [MIT license](LICENSE).
