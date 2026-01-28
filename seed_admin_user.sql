-- Insert admin user into users table
-- Password: Admin@123
-- Login with email: admin@garments.com or name: Admin

INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`, `created_at`) 
VALUES (
    'Admin',
    'admin@garments.com',
    '$2y$10$r5YFbFlMfvT1eGOFd89dOecVZNsWT1K70suR2zWN1ElokfqZhyiGu',
    'admin',
    'active',
    NOW()
);

