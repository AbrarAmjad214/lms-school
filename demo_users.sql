-- Insert Demo Users for Testing All User Types
-- Password: password123

INSERT INTO users (name, email, username, user_type, code, photo, password, created_at) VALUES
('Demo Teacher', 'teacher@demo.com', 'demoteacher', 'teacher', 'TEACHER01', '/global_assets/images/user.png', '$2y$10$E9LE8wvgqdVQvzDYsUCije8nxzjHWXYXPrynPUZ/h5rWmHvzvWayS', NOW()),
('Demo Student', 'student@demo.com', 'demostudent', 'student', 'STUDENT01', '/global_assets/images/user.png', '$2y$10$E9LE8wvgqdVQvzDYsUCije8nxzjHWXYXPrynPUZ/h5rWmHvzvWayS', NOW()),
('Demo Parent', 'parent@demo.com', 'demoparent', 'parent', 'PARENT001', '/global_assets/images/user.png', '$2y$10$E9LE8wvgqdVQvzDYsUCije8nxzjHWXYXPrynPUZ/h5rWmHvzvWayS', NOW()),
('Demo Accountant', 'accountant@demo.com', 'demoaccountant', 'accountant', 'ACCOUNT01', '/global_assets/images/user.png', '$2y$10$E9LE8wvgqdVQvzDYsUCije8nxzjHWXYXPrynPUZ/h5rWmHvzvWayS', NOW());
