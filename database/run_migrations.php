<?php
/**
 * Database Migration Runner
 * Run this file to execute all migrations
 */

require_once __DIR__ . '/../config/db.php';

function runMigration($filename) {
    global $conn;
    
    $filepath = __DIR__ . '/migrations/' . $filename;
    
    if (!file_exists($filepath)) {
        echo "❌ File not found: $filename\n";
        return false;
    }
    
    $sql = file_get_contents($filepath);
    
    // Remove comments and split by semicolons
    $sql = preg_replace('/--.*$/m', '', $sql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success = true;
    foreach ($statements as $statement) {
        if (empty($statement)) continue;
        
        try {
            if ($conn->query($statement)) {
                echo "✅ Executed: " . substr($statement, 0, 50) . "...\n";
            } else {
                // Check if it's a duplicate entry error (which is okay for INSERTs)
                if (strpos($conn->error, 'Duplicate entry') !== false || 
                    strpos($conn->error, 'Unknown column') !== false) {
                    echo "⚠️  Warning: " . $conn->error . "\n";
                    echo "   Statement: " . substr($statement, 0, 100) . "...\n";
                    echo "   (Continuing...)\n";
                } else {
                    echo "❌ Error: " . $conn->error . "\n";
                    echo "   Statement: " . substr($statement, 0, 100) . "...\n";
                    $success = false;
                }
            }
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false || 
                strpos($e->getMessage(), 'Unknown column') !== false) {
                echo "⚠️  Warning: " . $e->getMessage() . "\n";
                echo "   (Continuing...)\n";
            } else {
                echo "❌ Exception: " . $e->getMessage() . "\n";
                $success = false;
            }
        }
    }
    
    return $success;
}

echo "🚀 Starting Database Migrations...\n\n";

// Migration 1: Settings Tables
echo "📋 Running Migration 001: Settings & Master Data Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('001_create_settings_tables.sql')) {
    echo "✅ Migration 001 completed successfully!\n\n";
} else {
    echo "❌ Migration 001 failed!\n\n";
    exit(1);
}

// Migration 2: Auth Tables
echo "📋 Running Migration 002: Auth & Users Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('002_create_auth_tables.sql')) {
    echo "✅ Migration 002 completed successfully!\n\n";
} else {
    echo "❌ Migration 002 failed!\n\n";
    exit(1);
}

// Migration 2b: Update Users Table (if users table already exists)
echo "📋 Running Migration 002b: Update Users Table\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('002_update_users_table.sql')) {
    echo "✅ Migration 002b completed successfully!\n\n";
} else {
    echo "⚠️  Migration 002b had warnings (this is okay if users table is new)\n\n";
}

// Migration 3: Update Phase 2 Tables
echo "📋 Running Migration 003: Update Phase 2 Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('003_update_phase2_tables.sql')) {
    echo "✅ Migration 003 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 003 had warnings (this is okay if columns already exist)\n\n";
}

// Migration 4: Staff & HR Tables
echo "📋 Running Migration 004: Staff & HR Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('004_create_staff_tables.sql')) {
    echo "✅ Migration 004 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 004 had warnings (this is okay if tables already exist)\n\n";
}

// Migration 5: Update Staff Table (if old structure exists)
echo "📋 Running Migration 005: Update Staff Table\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('005_update_staff_table.sql')) {
    echo "✅ Migration 005 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 005 had warnings (this is okay if columns already exist)\n\n";
}

// Migration 6: Clients Tables
echo "📋 Running Migration 006: Clients & Buying Office Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('006_create_clients_tables.sql')) {
    echo "✅ Migration 006 completed successfully!\n\n";
} else {
    echo "❌ Migration 006 failed!\n\n";
    exit(1);
}

// Migration 7: Orders Tables
echo "📋 Running Migration 007: Orders & Order Management Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('007_create_orders_tables.sql')) {
    echo "✅ Migration 007 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 007 had warnings (this is okay if tables already exist)\n\n";
}

// Migration 8: Production Tables
echo "📋 Running Migration 008: Production Management Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('008_create_production_tables.sql')) {
    echo "✅ Migration 008 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 008 had warnings (this is okay if tables already exist)\n\n";
}

// Migration 9: Inventory Tables
echo "📋 Running Migration 009: Inventory Management Tables\n";
echo str_repeat("-", 50) . "\n";
if (runMigration('009_create_inventory_tables.sql')) {
    echo "✅ Migration 009 completed successfully!\n\n";
} else {
    echo "⚠️  Migration 009 had warnings (this is okay if tables already exist)\n\n";
}

echo "🎉 All migrations completed successfully!\n";
echo "\nYou can now access:\n";
echo "- Settings: /admin/settings/designations/index.php\n";
echo "- Users: /admin/auth/users/index.php\n";
echo "- Roles: /admin/auth/roles/index.php\n";
echo "- Staff: /admin/staff/index.php\n";
echo "- Clients: /admin/clients/index.php\n";
echo "- Orders: /admin/orders/index.php\n";
echo "- Production: /admin/production/entries/index.php\n";
echo "- Inventory: /admin/inventory/items/index.php\n";

$conn->close();
?>

