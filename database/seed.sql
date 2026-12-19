-- Sample data for testing. Import after table.sql.
USE ift_restaurant;

-- Two sample reservations so there is data to show in the report and screenshots.
INSERT INTO reservations
  (full_name, phone, email, reservation_date, reservation_time, party_size, special_request)
VALUES
  ('Tolu Adeyemi', '08031234567', 'tolu.adeyemi@example.com', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '19:30:00', 4, 'Window table if possible'),
  ('Chidi Okeke', '+2348098765432', NULL, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '13:00:00', 2, NULL);
