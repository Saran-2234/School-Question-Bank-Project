INSERT INTO schools (name, email, password, phone, address, status, plan_id, created_at, updated_at)
VALUES (
    'Test School',
    'testschool@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '+1234567890',
    '123 Test Street, Test City',
    'active',
    1,
    NOW(),
    NOW()
);
