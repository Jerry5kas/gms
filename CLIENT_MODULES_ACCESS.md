# 📞 Client Contacts & Documents - Access Guide

## How to Access Client Contacts Module

### Method 1: From Clients List Page (Recommended)
1. Go to **Clients** page: `http://localhost:8000/admin/clients/index.php`
2. In the **Action** column, click the **"Contacts"** button (blue button) for any client
3. This will take you to: `admin/clients/contacts/index.php?client_id=X`

### Method 2: Direct URL
- Replace `X` with the client ID: `http://localhost:8000/admin/clients/contacts/index.php?client_id=X`
- Example: `http://localhost:8000/admin/clients/contacts/index.php?client_id=1`

---

## How to Access Client Documents Module

### Method 1: From Clients List Page (Recommended)
1. Go to **Clients** page: `http://localhost:8000/admin/clients/index.php`
2. In the **Action** column, click the **"Documents"** button (green button) for any client
3. This will take you to: `admin/clients/documents/index.php?client_id=X`

### Method 2: Direct URL
- Replace `X` with the client ID: `http://localhost:8000/admin/clients/documents/index.php?client_id=X`
- Example: `http://localhost:8000/admin/clients/documents/index.php?client_id=1`

---

## Navigation Flow

```
Clients List (index.php)
    ↓
[Click "Contacts" button]
    ↓
Client Contacts List (contacts/index.php?client_id=X)
    ├── Add Contact
    ├── Edit Contact
    └── Delete Contact

Clients List (index.php)
    ↓
[Click "Documents" button]
    ↓
Client Documents List (documents/index.php?client_id=X)
    ├── Add Document
    ├── Edit Document
    └── Delete Document
```

---

## Features Available

### Client Contacts Module
- ✅ View all contacts for a specific client
- ✅ Add new contact person
- ✅ Edit contact details (name, designation, email, phone)
- ✅ Delete contact
- ✅ Back button to return to Clients list

### Client Documents Module
- ✅ View all documents for a specific client
- ✅ Add new document (GST Certificate, PAN Card, etc.)
- ✅ Edit document details
- ✅ Delete document
- ✅ Back button to return to Clients list

---

## Quick Access Tips

1. **From Sidebar**: Click "Clients" in the sidebar to go to the clients list
2. **Action Buttons**: Each client row has 4 action buttons:
   - **Edit** (gray) - Edit client details
   - **Contacts** (blue) - Manage client contacts
   - **Documents** (green) - Manage client documents
   - **Delete** (red) - Delete client

3. **Breadcrumb Navigation**: Both Contacts and Documents pages have a "← Back to Clients" button at the top

---

## Example Workflow

1. **Add a Client**: Go to Clients → Add Client
2. **Add Contacts**: Click "Contacts" button → Add Contact
3. **Add Documents**: Click "Documents" button → Add Document
4. **Manage**: Use Edit/Delete buttons as needed

---

**Note**: Both Contacts and Documents require a `client_id` parameter. Always access them through the Clients list page or ensure you have the correct client ID in the URL.

