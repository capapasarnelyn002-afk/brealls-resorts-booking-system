# Web-Based Brealls Resorts Lodge and Cottage Booking System

A beginner-friendly Laravel system for managing lodge and cottage reservations at Brealls Resorts. The system supports three roles: Administrator, Staff/Receptionist, and Customer/Guest.

## 1. Project Overview

The **Web-Based Brealls Resorts Lodge and Cottage Booking System** is a centralized online platform that allows customers to view available accommodations, submit booking requests, track reservation status, and allows administrators and staff to manage rooms, cottages, bookings, payments, guest check-in/check-out, and operational reports.

## 2. Objectives

- Provide secure login/logout and role-based system access.
- Allow customers to reserve rooms and cottages online.
- Help staff monitor bookings, update reservation status, record payments, and handle check-in/check-out.
- Allow administrators to manage accommodations, users, pricing, and reports.
- Store all users, accommodations, bookings, payment records, and generated report snapshots in a database.

## 3. System Scope

### Included

- User authentication and secure login/logout
- Role-based access control for Administrator, Staff/Receptionist, and Customer/Guest
- Room and cottage management
- Pricing and accommodation details management
- Online reservation and booking submission
- Availability checking for rooms and cottages
- Booking status management
- Guest check-in and check-out management
- Payment recording and transaction monitoring
- Customer reservation tracking
- Admin dashboard summaries
- Report generation for bookings, payments, and accommodation usage
- Database storage for all users, bookings, accommodations, payments, and reports

### Excluded / Future Enhancements

- Housekeeping management
- Maintenance scheduling
- Smart room or IoT controls
- Direct third-party payment gateway integration
- Mobile application development
- AI recommendations
- External travel or booking platform integration

## 4. User Roles and Permissions

| Role | Main Permissions |
|---|---|
| Administrator | Manage users, rooms, cottages, pricing, bookings, payments, dashboard summaries, and reports. |
| Staff/Receptionist | View and process bookings, update booking status, check guests in/out, and record payments. |
| Customer/Guest | Register/login, view accommodations, submit reservations, and track booking status. |

## 5. Database Design

### Main Tables

#### users
Stores all account types.

- id
- name
- email
- password
- role: admin, staff, customer
- phone
- address
- status: active, inactive

#### accommodations
Stores resort rooms and cottages.

- id
- code
- type: room, cottage
- name
- description
- capacity
- price_per_night
- features
- status: available, unavailable, maintenance

#### bookings
Stores reservation records.

- id
- booking_reference
- user_id
- accommodation_id
- guest_name
- guest_email
- guest_phone
- check_in_date
- check_out_date
- number_of_guests
- status: pending, approved, checked_in, checked_out, cancelled, rejected
- total_amount
- special_requests
- approved_by
- checked_in_at
- checked_out_at

#### payments
Stores payment records.

- id
- booking_id
- payment_reference
- amount
- payment_method
- payment_date
- status: unpaid, partial, paid, refunded
- recorded_by
- notes

#### reports
Stores saved report snapshots.

- id
- generated_by
- type: bookings, payments, usage
- date_from
- date_to
- summary

## 6. Table Relationships

- `User hasMany Booking`
- `Accommodation hasMany Booking`
- `Booking belongsTo User`
- `Booking belongsTo Accommodation`
- `Booking hasMany Payment`
- `Payment belongsTo Booking`
- `Payment belongsTo User` as recorder
- `Report belongsTo User` as generator

## 7. Installation Guide

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL or MariaDB
- Laravel 12 compatible environment

### Step 1: Extract the ZIP

Extract this project folder into your preferred development directory, for example:

```bash
C:\xampp\htdocs\brealls-resorts-booking-system
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Create Environment File

```bash
cp .env.example .env
```

For Windows Command Prompt:

```bash
copy .env.example .env
```

### Step 4: Configure Database

Create a MySQL database named:

```sql
brealls_resorts
```

Then update `.env`:

```env
DB_DATABASE=brealls_resorts
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Generate App Key

```bash
php artisan key:generate
```

### Step 6: Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

### Step 7: Start the Server

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## 8. Sample User Accounts

All accounts use this password:

```text
password
```

| Role | Email | Password |
|---|---|---|
| Administrator | admin@brealls.test | password |
| Staff/Receptionist | staff@brealls.test | password |
| Customer/Guest | customer@brealls.test | password |

## 9. Main System Flow

### Customer Booking Flow

1. Customer registers or logs in.
2. Customer views available rooms and cottages.
3. Customer selects accommodation.
4. Customer enters check-in/check-out dates and guest details.
5. System checks if the accommodation is available.
6. System calculates total booking amount.
7. Customer submits reservation.
8. Booking is saved as `pending`.
9. Staff/Admin reviews and approves/rejects the booking.
10. Customer tracks status under “My Reservations.”

### Staff Processing Flow

1. Staff logs in.
2. Staff opens booking management.
3. Staff views pending/approved bookings.
4. Staff approves, rejects, checks in, or checks out guests.
5. Staff records payment transactions.
6. System updates booking and payment monitoring data.

### Admin Management Flow

1. Admin logs in.
2. Admin views dashboard summaries.
3. Admin manages accommodations and prices.
4. Admin manages users.
5. Admin monitors bookings and payments.
6. Admin generates booking, payment, and usage reports.

## 10. Availability Checking Logic

The system checks overlapping bookings using this rule:

```text
Existing check_in_date < Requested check_out_date
AND
Existing check_out_date > Requested check_in_date
```

Only active booking statuses are considered conflict records:

- pending
- approved
- checked_in

Cancelled, rejected, and checked-out bookings do not block future reservations.

## 11. Payment Recording Logic

Payments are linked to bookings. Staff/Admin can record one or more payments. The system compares total paid amount with booking total amount:

- total paid = 0 → unpaid
- total paid < total amount → partial
- total paid >= total amount → paid

## 12. Report Generation

The report module supports:

- Booking reports
- Payment reports
- Accommodation usage reports

Reports can be filtered by date range and saved as report snapshots in the database.

## 13. Testing Instructions

After running migrations and seeders:

1. Login as customer.
2. Create a reservation.
3. Logout.
4. Login as staff.
5. Approve the booking.
6. Record payment.
7. Check in guest.
8. Check out guest.
9. Logout.
10. Login as admin.
11. View dashboard and generate reports.

## 14. Project Structure

```text
app/
  Http/Controllers/
  Http/Middleware/
  Models/
  Services/
database/
  migrations/
  seeders/
resources/views/
routes/web.php
```

## 15. Notes

This ZIP contains the source code and setup guide. It does not include the `vendor` folder. Run `composer install` after extracting the project.
