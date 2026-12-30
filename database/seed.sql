-- Souq: seed data
-- Demo accounts (passwords are bcrypt hashes, never plain text):
--   customer@souq.test / Customer1234!
--   admin@souq.test    / Admin1234!

INSERT INTO users (name, email, password_hash, role) VALUES
('Demo Customer', 'customer@souq.test', '$2y$12$1Uo2BekjkLmvg7A6Tu2BqOLS5kMzYVvHGrOpLF59XvmxOv0UMV0na', 'customer'),
('Store Admin', 'admin@souq.test', '$2y$12$phH69KVjoomkc67L72L85uxisXOniUAUYPdUjtH9E0If46D7PIhSW', 'admin');

INSERT INTO categories (name, slug) VALUES
('Audio', 'audio'),
('Desk', 'desk'),
('Lighting', 'lighting'),
('Bags', 'bags');

INSERT INTO products (category_id, name, description, price, stock) VALUES
(1, 'Studio Headphones', 'Closed-back over-ear headphones with a detachable cable, for long mixing sessions without leaking sound.', 1850.00, 8),
(1, 'Wireless Earbuds', 'Compact earbuds with a charging case that holds about twenty hours of playback.', 990.00, 14),
(1, 'Desk Speaker', 'A single powered speaker that sits behind a laptop and keeps calls clear.', 1250.00, 6),
(2, 'Mechanical Keyboard', 'Tenkeyless keyboard with tactile switches and a removable USB-C cable.', 2400.00, 5),
(2, 'Wrist Rest', 'Solid wood rest that keeps the wrists level in front of a keyboard.', 320.00, 20),
(2, 'Monitor Stand', 'Raises a screen to eye level and leaves room for a keyboard underneath.', 780.00, 9),
(3, 'Desk Lamp', 'Warm-to-cool lamp with a weighted base and a dimmer on the cable.', 640.00, 12),
(3, 'Clip Light', 'Small clip lamp for shelves and headboards, USB powered.', 260.00, 18),
(3, 'Floor Lamp', 'Tall reading lamp with a linen shade and a foot switch.', 1450.00, 3),
(4, 'Everyday Backpack', 'Twenty-litre pack with a padded laptop sleeve and a water-resistant base.', 1150.00, 7),
(4, 'Laptop Sleeve', 'Felt sleeve with a magnetic flap, fits thirteen and fourteen inch laptops.', 390.00, 16),
(4, 'Weekender Duffel', 'Canvas duffel with a separate shoe pocket, sized for two nights away.', 1690.00, 2);
