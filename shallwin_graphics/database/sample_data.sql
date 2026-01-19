-- Insert admin user (password: admin123)
INSERT INTO `admin` (`name`, `email`, `password`, `role`) VALUES ('Admin User', 'admin@shallwin.com', '$2y$10$RfKcWJAw7FhVB6TXpKpSr.h7dEXQvLcm3ZZSmJxlPYKhH7YvGkAOe', 'super_admin');

-- Insert sample services
INSERT INTO `services` (`name`, `description`, `image_url`, `base_price`, `price_unit`, `turnaround_days`, `is_active`) VALUES 
('Business Cards', 'Premium business card printing with custom design', '/static/images/services/business-cards.jpg', 500.00, 'per_unit', 3, 1),
('Brochures', 'Professional brochure design and printing', '/static/images/services/brochures.jpg', 1500.00, 'per_unit', 5, 1),
('Flyers', 'Eye-catching flyer design and printing', '/static/images/services/flyers.jpg', 800.00, 'per_unit', 3, 1),
('Posters', 'Large format poster printing', '/static/images/services/posters.jpg', 2000.00, 'per_unit', 4, 1),
('Labels', 'Custom label design and printing', '/static/images/services/labels.jpg', 300.00, 'per_unit', 2, 1),
('Packaging', 'Custom packaging solutions', '/static/images/services/packaging.jpg', 3000.00, 'per_unit', 7, 1);
