-- Insert Class Types
INSERT INTO class_types (name, code, created_at, updated_at) VALUES
('Creche', 'C', NOW(), NOW()),
('Pre Nursery', 'PN', NOW(), NOW()),
('Nursery', 'N', NOW(), NOW()),
('Primary', 'P', NOW(), NOW()),
('Junior Secondary', 'J', NOW(), NOW()),
('Senior Secondary', 'S', NOW(), NOW());

-- Insert Classes (adjust class_type_id based on your database)
-- Assuming IDs: Creche=1, PreNursery=2, Nursery=3, Primary=4, Junior=5, Senior=6
INSERT INTO my_classes (name, class_type_id, created_at, updated_at) VALUES
('Nursery 1', 3, NOW(), NOW()),
('Nursery 2', 3, NOW(), NOW()),
('Nursery 3', 3, NOW(), NOW()),
('Primary 1', 4, NOW(), NOW()),
('Primary 2', 4, NOW(), NOW()),
('Primary 3', 4, NOW(), NOW()),
('JSS 1', 5, NOW(), NOW()),
('JSS 2', 5, NOW(), NOW()),
('JSS 3', 5, NOW(), NOW()),
('SSS 1', 6, NOW(), NOW()),
('SSS 2', 6, NOW(), NOW()),
('SSS 3', 6, NOW(), NOW());
