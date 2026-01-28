# 🧵 GARMENTS MANAGEMENT SYSTEM - BUILD ORDER & CHECKLIST

## 🏗️ PROPER BUILD ORDER (Database Dependencies Considered)

### PHASE 1: FOUNDATION & MASTER DATA (Build First - No Dependencies)
**Why First**: These are referenced by other modules via foreign keys

#### 1️⃣ SETTINGS & MASTER DATA MODULE
**Database Tables:**
- `designations` (id, name, status, created_at, updated_at)
- `shifts` (id, name, start_time, end_time, status, created_at, updated_at)
- `salary_types` (id, name, description, status, created_at, updated_at)
- `units` (id, name, symbol, status, created_at, updated_at)
- `order_statuses` (id, name, color, sequence, status, created_at, updated_at)
- `payment_modes` (id, name, status, created_at, updated_at)

**Files to Create:**
- [ ] Migrations: `database/migrations/001_create_settings_tables.php`
- [ ] Models: `app/Models/Designation.php`, `app/Models/Shift.php`, `app/Models/SalaryType.php`, `app/Models/Unit.php`, `app/Models/OrderStatus.php`, `app/Models/PaymentMode.php`
- [ ] Controllers: `admin/settings/designations.php`, `admin/settings/shifts.php`, `admin/settings/salary_types.php`, `admin/settings/units.php`, `admin/settings/order_statuses.php`, `admin/settings/payment_modes.php`
- [ ] Views: CRUD views for each master data
- [ ] Routes: Settings routes

**Status**: ❌ NOT STARTED

---

#### 2️⃣ ADMIN & AUTH MODULE
**Database Tables:**
- `users` (id, username, email, password, role_id, status, created_at, updated_at)
- `roles` (id, name, description, status, created_at, updated_at)

**Files to Create:**
- [ ] Migrations: `database/migrations/002_create_auth_tables.php`
- [ ] Models: `app/Models/User.php`, `app/Models/Role.php`
- [ ] Controllers: `admin/auth/users.php`, `admin/auth/roles.php`
- [ ] Middleware: `middleware/auth_check.php` (already exists, may need update)
- [ ] Views: User management, Role management
- [ ] Routes: Auth routes

**Status**: ⚠️ PARTIAL (Login/Logout done, need Users & Roles CRUD)

---

### PHASE 2: CORE ENTITIES (Independent Modules)

#### 3️⃣ LOCATION MODULE
**Database Tables:**
- `locations` (id, name, status, created_at, updated_at) ✅ Already exists

**Files Created:**
- ✅ `admin/locations/index.php` - List all locations with table UI
- ✅ `admin/locations/create.php` - Add new location form
- ✅ `admin/locations/edit.php` - Edit location form
- ✅ `admin/locations/store.php` - Create location handler
- ✅ `admin/locations/update.php` - Update location handler
- ✅ `admin/locations/delete.php` - Delete location handler

**Status**: ✅ COMPLETE

---

#### 4️⃣ DEPARTMENTS MODULE
**Database Tables:**
- `departments` (id, name, description, status, created_at, updated_at) ✅ Already exists

**Files Created:**
- ✅ `admin/departments/index.php` - List all departments with table UI
- ✅ `admin/departments/create.php` - Add new department form
- ✅ `admin/departments/edit.php` - Edit department form
- ✅ `admin/departments/store.php` - Create department handler
- ✅ `admin/departments/update.php` - Update department handler
- ✅ `admin/departments/delete.php` - Delete department handler

**Status**: ✅ COMPLETE

---

### PHASE 3: STAFF & HR (Depends on Settings)

#### 5️⃣ STAFF / HR MODULE
**Database Tables:**
- `staff` (id, employee_id, name, email, phone, address, department_id, designation_id, shift_id, salary_type_id, location_id, joining_date, status, created_at, updated_at)
- `attendance` (id, staff_id, date, shift_id, check_in, check_out, overtime_hours, status, created_at, updated_at)
- `salaries` (id, staff_id, salary_type_id, basic_salary, allowances, deductions, net_salary, month, year, status, created_at, updated_at)

**Foreign Keys:**
- staff.department_id → departments.id
- staff.designation_id → designations.id
- staff.shift_id → shifts.id
- staff.salary_type_id → salary_types.id
- staff.location_id → locations.id
- attendance.staff_id → staff.id
- attendance.shift_id → shifts.id
- salaries.staff_id → staff.id
- salaries.salary_type_id → salary_types.id

**Files to Create:**
- [ ] Migrations: `database/migrations/003_create_staff_tables.php`
- [ ] Models: `app/Models/Staff.php`, `app/Models/Attendance.php`, `app/Models/Salary.php`
- [ ] Controllers: `admin/staff/index.php` (fix empty), `admin/staff/edit.php`, `admin/staff/update.php`, `admin/staff/delete.php`, `admin/staff/attendance.php`, `admin/staff/salaries.php`
- [ ] Views: Staff CRUD, Attendance entry, Salary management
- [ ] Routes: Staff routes

**Files Created:**
- ✅ `database/migrations/004_create_staff_tables.sql` - Staff, Attendance, Salaries tables
- ✅ `admin/staff/index.php` - List all staff with table UI
- ✅ `admin/staff/create.php` - Add new staff form
- ✅ `admin/staff/edit.php` - Edit staff form
- ✅ `admin/staff/store.php` - Create staff handler
- ✅ `admin/staff/update.php` - Update staff handler
- ✅ `admin/staff/delete.php` - Delete staff handler
- ✅ `admin/staff/attendance/index.php` - Attendance list
- ✅ `admin/staff/attendance/create.php` - Add attendance form
- ✅ `admin/staff/attendance/edit.php` - Edit attendance form
- ✅ `admin/staff/attendance/store.php` - Create attendance handler
- ✅ `admin/staff/attendance/update.php` - Update attendance handler
- ✅ `admin/staff/attendance/delete.php` - Delete attendance handler
- ✅ `admin/staff/salaries/index.php` - Salaries list
- ✅ `admin/staff/salaries/create.php` - Add salary form
- ✅ `admin/staff/salaries/edit.php` - Edit salary form
- ✅ `admin/staff/salaries/store.php` - Create salary handler
- ✅ `admin/staff/salaries/update.php` - Update salary handler
- ✅ `admin/staff/salaries/delete.php` - Delete salary handler

**Status**: ✅ COMPLETE

---

### PHASE 4: CLIENTS (Needed by Orders)

#### 6️⃣ CLIENTS / BUYING OFFICE MODULE
**Database Tables:**
- `clients` (id, name, client_type, email, phone, address, gstin, status, created_at, updated_at)
- `client_contacts` (id, client_id, name, designation, email, phone, status, created_at, updated_at)
- `client_documents` (id, client_id, document_type, document_name, file_path, status, created_at, updated_at)

**Foreign Keys:**
- client_contacts.client_id → clients.id
- client_documents.client_id → clients.id

**Files to Create:**
- [ ] Migrations: `database/migrations/004_create_clients_tables.php`
- [ ] Models: `app/Models/Client.php`, `app/Models/ClientContact.php`, `app/Models/ClientDocument.php`
- [ ] Controllers: `admin/clients/index.php`, `admin/clients/create.php`, `admin/clients/store.php`, `admin/clients/edit.php`, `admin/clients/update.php`, `admin/clients/delete.php`, `admin/clients/contacts.php`, `admin/clients/documents.php`
- [ ] Views: Client CRUD, Contacts management, Documents management
- [ ] Routes: Client routes

**Status**: ❌ NOT STARTED

---

### PHASE 5: ORDERS (Depends on Clients & Settings)

#### 7️⃣ ORDER MANAGEMENT MODULE
**Database Tables:**
- `orders` (id, order_no, client_id, order_type, delivery_date, total_amount, status_id, created_at, updated_at) ✅ Partially exists
- `order_styles` (id, order_id, style_name, style_code, quantity, created_at, updated_at)
- `order_sizes` (id, order_id, size_name, quantity, created_at, updated_at)
- `order_colors` (id, order_id, color_name, color_code, quantity, created_at, updated_at)
- `order_inquiries` (id, client_id, inquiry_date, description, status, created_at, updated_at)
- `sample_orders` (id, client_id, sample_date, description, status, created_at, updated_at)
- `order_status_logs` (id, order_id, status_id, changed_by, notes, created_at)

**Foreign Keys:**
- orders.client_id → clients.id
- orders.status_id → order_statuses.id
- order_styles.order_id → orders.id
- order_sizes.order_id → orders.id
- order_colors.order_id → orders.id
- order_inquiries.client_id → clients.id
- sample_orders.client_id → clients.id
- order_status_logs.order_id → orders.id
- order_status_logs.status_id → order_statuses.id
- order_status_logs.changed_by → users.id

**Files to Create:**
- [ ] Migrations: `database/migrations/005_create_orders_tables.php` (update existing)
- [ ] Models: `app/Models/Order.php`, `app/Models/OrderStyle.php`, `app/Models/OrderSize.php`, `app/Models/OrderColor.php`, `app/Models/OrderInquiry.php`, `app/Models/SampleOrder.php`, `app/Models/OrderStatusLog.php`
- [ ] Controllers: `admin/orders/styles/`, `admin/orders/sizes/`, `admin/orders/colours/`, `admin/orders/inquiries.php`, `admin/orders/samples.php`, `admin/orders/status_logs.php`
- [ ] Views: Styles, Sizes, Colors, Inquiries, Samples, Status Logs
- [ ] Routes: Order sub-module routes

**Files Created:**
- ✅ `database/migrations/007_create_orders_tables.sql` - Orders, Order Styles, Sizes, Colors, Inquiries, Samples, Status Logs tables
- ✅ `admin/orders/index.php` - List all orders with table UI
- ✅ `admin/orders/create.php` - Add new order form
- ✅ `admin/orders/edit.php` - Edit order form
- ✅ `admin/orders/store.php` - Create order handler (with status logging)
- ✅ `admin/orders/update.php` - Update order handler (with status logging)
- ✅ `admin/orders/delete.php` - Delete order handler
- ✅ `admin/orders/styles/index.php` - Order styles list
- ✅ `admin/orders/styles/create.php` - Add style form
- ✅ `admin/orders/styles/edit.php` - Edit style form
- ✅ `admin/orders/styles/store.php` - Create style handler
- ✅ `admin/orders/styles/update.php` - Update style handler
- ✅ `admin/orders/styles/delete.php` - Delete style handler
- ✅ `admin/orders/sizes/index.php` - Order sizes list
- ✅ `admin/orders/sizes/create.php` - Add size form
- ✅ `admin/orders/sizes/edit.php` - Edit size form
- ✅ `admin/orders/sizes/store.php` - Create size handler
- ✅ `admin/orders/sizes/update.php` - Update size handler
- ✅ `admin/orders/sizes/delete.php` - Delete size handler
- ✅ `admin/orders/colors/index.php` - Order colors list (with color preview)
- ✅ `admin/orders/colors/create.php` - Add color form
- ✅ `admin/orders/colors/edit.php` - Edit color form
- ✅ `admin/orders/colors/store.php` - Create color handler
- ✅ `admin/orders/colors/update.php` - Update color handler
- ✅ `admin/orders/colors/delete.php` - Delete color handler
- ✅ `admin/orders/inquiries/index.php` - Order inquiries list
- ✅ `admin/orders/inquiries/create.php` - Add inquiry form
- ✅ `admin/orders/inquiries/edit.php` - Edit inquiry form
- ✅ `admin/orders/inquiries/store.php` - Create inquiry handler
- ✅ `admin/orders/inquiries/update.php` - Update inquiry handler
- ✅ `admin/orders/inquiries/delete.php` - Delete inquiry handler
- ✅ `admin/orders/samples/index.php` - Sample orders list
- ✅ `admin/orders/samples/create.php` - Add sample order form
- ✅ `admin/orders/samples/edit.php` - Edit sample order form
- ✅ `admin/orders/samples/store.php` - Create sample order handler
- ✅ `admin/orders/samples/update.php` - Update sample order handler
- ✅ `admin/orders/samples/delete.php` - Delete sample order handler
- ✅ `admin/orders/status_logs/index.php` - Order status logs list
- ✅ `admin/orders/status_logs/delete.php` - Delete status log handler

**Status**: ✅ COMPLETE

---

### PHASE 6: PRODUCTION (Depends on Orders & Departments)

#### 8️⃣ PRODUCTION MODULE
**Database Tables:**
- `production_entries` (id, order_id, department_id, date, quantity_produced, quantity_rejected, notes, created_by, created_at, updated_at)
- `production_targets` (id, order_id, department_id, target_date, target_quantity, created_at, updated_at)
- `rejection_logs` (id, production_entry_id, rejection_reason, quantity, created_at, updated_at)

**Foreign Keys:**
- production_entries.order_id → orders.id
- production_entries.department_id → departments.id
- production_entries.created_by → users.id
- production_targets.order_id → orders.id
- production_targets.department_id → departments.id
- rejection_logs.production_entry_id → production_entries.id

**Files to Create:**
- [ ] Migrations: `database/migrations/006_create_production_tables.php`
- [ ] Models: `app/Models/ProductionEntry.php`, `app/Models/ProductionTarget.php`, `app/Models/RejectionLog.php`
- [ ] Controllers: `admin/production/entries.php`, `admin/production/targets.php`, `admin/production/rejections.php`
- [ ] Views: Production entry, Targets, Rejections
- [ ] Routes: Production routes

**Status**: ❌ NOT STARTED

---

### PHASE 7: INVENTORY (Depends on Settings)

#### 9️⃣ INVENTORY MANAGEMENT MODULE
**Database Tables:**
- `inventory_categories` (id, name, description, status, created_at, updated_at)
- `inventory_items` (id, category_id, name, code, unit_id, current_stock, status, created_at, updated_at)
- `stock_transactions` (id, item_id, transaction_type, quantity, reference_type, reference_id, notes, created_by, created_at, updated_at)

**Foreign Keys:**
- inventory_items.category_id → inventory_categories.id
- inventory_items.unit_id → units.id
- stock_transactions.item_id → inventory_items.id
- stock_transactions.created_by → users.id

**Files to Create:**
- [ ] Migrations: `database/migrations/007_create_inventory_tables.php`
- [ ] Models: `app/Models/InventoryCategory.php`, `app/Models/InventoryItem.php`, `app/Models/StockTransaction.php`
- [ ] Controllers: `admin/inventory/categories.php`, `admin/inventory/items.php`, `admin/inventory/transactions.php`
- [ ] Views: Categories, Items, Stock In/Out
- [ ] Routes: Inventory routes

**Files Created:**
- ✅ `database/migrations/009_create_inventory_tables.sql` - Inventory Categories, Items, Stock Transactions tables
- ✅ `admin/inventory/categories/index.php` - Inventory categories list
- ✅ `admin/inventory/categories/create.php` - Add category form
- ✅ `admin/inventory/categories/edit.php` - Edit category form
- ✅ `admin/inventory/categories/store.php` - Create category handler
- ✅ `admin/inventory/categories/update.php` - Update category handler
- ✅ `admin/inventory/categories/delete.php` - Delete category handler
- ✅ `admin/inventory/items/index.php` - Inventory items list
- ✅ `admin/inventory/items/create.php` - Add item form
- ✅ `admin/inventory/items/edit.php` - Edit item form
- ✅ `admin/inventory/items/store.php` - Create item handler
- ✅ `admin/inventory/items/update.php` - Update item handler
- ✅ `admin/inventory/items/delete.php` - Delete item handler
- ✅ `admin/inventory/transactions/index.php` - Stock transactions list (with item selection)
- ✅ `admin/inventory/transactions/create.php` - Add transaction form
- ✅ `admin/inventory/transactions/edit.php` - Edit transaction form
- ✅ `admin/inventory/transactions/store.php` - Create transaction handler (auto-updates stock)
- ✅ `admin/inventory/transactions/update.php` - Update transaction handler (auto-updates stock)
- ✅ `admin/inventory/transactions/delete.php` - Delete transaction handler (auto-reverses stock)

**Status**: ✅ COMPLETE

---

### PHASE 8: PAYMENTS (Depends on Orders, Clients, Settings)

#### 🔟 PAYMENT & ACCOUNTS MODULE
**Database Tables:**
- `invoices` (id, invoice_no, order_id, client_id, invoice_date, subtotal, gst_amount, total_amount, status, created_at, updated_at)
- `payments` (id, invoice_id, client_id, payment_mode_id, amount, payment_date, reference_no, notes, created_by, created_at, updated_at)
- `expenses` (id, expense_type, description, amount, expense_date, payment_mode_id, notes, created_by, created_at, updated_at)

**Foreign Keys:**
- invoices.order_id → orders.id
- invoices.client_id → clients.id
- payments.invoice_id → invoices.id
- payments.client_id → clients.id
- payments.payment_mode_id → payment_modes.id
- payments.created_by → users.id
- expenses.payment_mode_id → payment_modes.id
- expenses.created_by → users.id

**Files to Create:**
- [ ] Migrations: `database/migrations/008_create_payment_tables.php`
- [ ] Models: `app/Models/Invoice.php`, `app/Models/Payment.php`, `app/Models/Expense.php`
- [ ] Controllers: `admin/payments/invoices.php`, `admin/payments/payments.php`, `admin/payments/expenses.php`
- [ ] Views: Simple CRUD for all payment features
- [ ] Routes: Payment routes

**Status**: ❌ NOT STARTED

---

### PHASE 9: REPORTS (Depends on All Modules)

#### 1️⃣1️⃣ REPORTS & ANALYTICS MODULE
**Reports to Create:**
- [ ] Order Status Report (depends on Orders)
- [ ] Production Efficiency Report (depends on Production, Orders)
- [ ] Staff Attendance Report (depends on Attendance, Staff)
- [ ] Salary Summary Report (depends on Salaries, Staff)

**Files to Create:**
- [ ] Controllers: `admin/reports/orders.php`, `admin/reports/production.php`, `admin/reports/attendance.php`, `admin/reports/salaries.php`
- [ ] Views: Report views with filters and export options
- [ ] Routes: Report routes

**Status**: ❌ NOT STARTED

---

## 📊 IMPLEMENTATION CHECKLIST BY PHASE

### ✅ PHASE 1: FOUNDATION
- [ ] Settings & Master Data Module
- [ ] Admin & Auth Module (Complete)

### ✅ PHASE 2: CORE ENTITIES
- [x] Location Module (Complete - Updated with new layout & components)
- [x] Departments Module (Complete - Updated with new layout & components)

### ✅ PHASE 3: STAFF & HR
- [x] Staff CRUD (Complete - with new layout & components)
- [x] Attendance Module (Complete)
- [x] Salaries Module (Complete)

### ✅ PHASE 4: CLIENTS
- [x] Clients CRUD (Complete - with new layout & components)
- [x] Client Contacts Module (Complete)
- [x] Client Documents Module (Complete)

### ✅ PHASE 5: ORDERS
- [x] Orders CRUD (Complete - with new layout & components)
- [x] Order Styles Module (Complete)
- [x] Order Sizes Module (Complete)
- [x] Order Colors Module (Complete - with color preview)
- [x] Order Inquiries Module (Complete)
- [x] Sample Orders Module (Complete)
- [x] Order Status Logs Module (Complete)

### ✅ PHASE 6: PRODUCTION
- [x] Production Entries Module (Complete - with new layout & components)
- [x] Production Targets Module (Complete)
- [x] Rejection Logs Module (Complete)

### ✅ PHASE 7: INVENTORY
- [x] Inventory Categories Module (Complete - with new layout & components)
- [x] Inventory Items Module (Complete)
- [x] Stock Transactions Module (Complete - with automatic stock updates)

### ❌ PHASE 8: PAYMENTS
- [ ] Payments Module

### ❌ PHASE 9: REPORTS
- [ ] Reports Module

---

## 🗂️ FILE STRUCTURE TO CREATE

```
garments/
├── database/
│   └── migrations/
│       ├── 001_create_settings_tables.php
│       ├── 002_create_auth_tables.php
│       ├── 003_create_staff_tables.php
│       ├── 004_create_clients_tables.php
│       ├── 005_create_orders_tables.php
│       ├── 006_create_production_tables.php
│       ├── 007_create_inventory_tables.php
│       └── 008_create_payment_tables.php
├── app/
│   └── Models/
│       ├── User.php
│       ├── Role.php
│       ├── Designation.php
│       ├── Shift.php
│       ├── SalaryType.php
│       ├── Unit.php
│       ├── OrderStatus.php
│       ├── PaymentMode.php
│       ├── Staff.php
│       ├── Attendance.php
│       ├── Salary.php
│       ├── Client.php
│       ├── ClientContact.php
│       ├── ClientDocument.php
│       ├── Order.php
│       ├── OrderStyle.php
│       ├── OrderSize.php
│       ├── OrderColor.php
│       ├── OrderInquiry.php
│       ├── SampleOrder.php
│       ├── OrderStatusLog.php
│       ├── ProductionEntry.php
│       ├── ProductionTarget.php
│       ├── RejectionLog.php
│       ├── InventoryCategory.php
│       ├── InventoryItem.php
│       ├── StockTransaction.php
│       ├── Invoice.php
│       ├── Payment.php
│       └── Expense.php
└── admin/
    ├── settings/
    ├── auth/
    ├── staff/
    ├── clients/
    ├── orders/
    ├── production/
    ├── inventory/
    ├── payments/
    └── reports/
```

---

## 🎯 NEXT STEPS

1. **Start with Phase 1**: Create Settings & Master Data tables and CRUD
2. **Complete Auth**: Add Users & Roles management
3. **Fix Staff**: Complete Staff CRUD (fix Index, add Edit/Update/Delete)
4. **Build Clients**: Full CRUD with Contacts & Documents
5. **Complete Orders**: Add all sub-modules
6. **Build Production**: Entry, Targets, Rejections
7. **Build Inventory**: Categories, Items, Stock In/Out
8. **Build Payments**: Simple CRUD for all payment features
9. **Build Reports**: 4 mandatory reports

---

**Overall Backend Completion: ~18%**
