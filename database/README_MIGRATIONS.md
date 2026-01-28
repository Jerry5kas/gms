# Database Migrations - Phase 1

## How to Run Migrations

### ✅ Method 1: Using PHP Migration Runner (Easiest)
```bash
php database/run_migrations.php
```
This will automatically run both migrations and show progress.

---

### Method 2: Using phpMyAdmin
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select your `garments` database
3. Click on "SQL" tab
4. Copy and paste the contents of `database/migrations/001_create_settings_tables.sql`
5. Click "Go" to execute
6. Repeat for `database/migrations/002_create_auth_tables.sql`

---

### Method 3: Using MySQL Command Line
```bash
mysql -u root -p garments < database/migrations/001_create_settings_tables.sql
mysql -u root -p garments < database/migrations/002_create_auth_tables.sql
```

---

### ❌ Don't Do This
```bash
php database/migrations/001_create_settings_tables.sql  # ❌ Wrong - PHP can't execute SQL files
```
SQL files are not PHP scripts - they need to be executed by MySQL.

## What's Created

### Settings Tables
- ✅ designations
- ✅ shifts  
- ✅ salary_types
- ✅ units
- ✅ order_statuses
- ✅ payment_modes

### Auth Tables
- ✅ roles
- ✅ users (updated with role_id foreign key)

## Default Data Included

### Designations
- Manager, Supervisor, Operator, Helper

### Shifts
- Day Shift (08:00-17:00)
- Night Shift (20:00-05:00)
- General Shift (09:00-18:00)

### Salary Types
- Daily Wage
- Monthly Salary
- Piece Rate

### Units
- Kilogram (kg), Gram (g), Piece (pcs), Meter (m), Centimeter (cm)

### Order Statuses
- Inquiry, Sample, Confirmed, In Production, Completed, Dispatched

### Payment Modes
- Cash, Bank Transfer, Cheque, UPI, Credit Card

### Roles
- Admin, HR, Production Manager, Inventory Manager, Accounts, Supervisor

---

**Note**: After running migrations, you can access:
- Settings: `/admin/settings/designations/index.php` (and other settings)
- Auth: `/admin/auth/users/index.php` and `/admin/auth/roles/index.php`

