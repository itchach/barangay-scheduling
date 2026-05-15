    -- =============================================
    -- BARANGAY HUB — Sample Seed Data
    -- Run AFTER creating the schema
    -- =============================================

    USE barangay_scheduling_db;

    -- =============================================
    -- USERS (password for all = "password123")
    -- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
    -- =============================================
    INSERT INTO users (first_name, last_name, email, password, phone, address, role) VALUES
    ('Admin',   'BarangayHub', 'admin@barangay.gov.ph',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09171234567', 'Barangay Hall, Barangay 001', 'admin'),
    ('Maria',   'Santos',      'maria.santos@gmail.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09182345678', 'Blk 1 Lot 2, Sampaguita St.', 'resident'),
    ('Juan',    'Dela Cruz',   'juan.delacruz@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09193456789', 'Blk 3 Lot 4, Rosal St.',     'resident'),
    ('Ana',     'Reyes',       'ana.reyes@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09204567890', 'Blk 5 Lot 6, Dahlia Ave.',   'resident'),
    ('Staff',   'Member',      'staff@barangay.gov.ph',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09215678901', 'Barangay Hall, Barangay 001','staff');

    -- =============================================
    -- FACILITIES
    -- =============================================
    INSERT INTO facilities (facility_name, description, capacity, availability_start, availability_end, status) VALUES
    ('Basketball Court',
    'A full-size outdoor basketball court with night lighting. Perfect for sports events, tournaments, and community games.',
    200, '06:00:00', '21:00:00', 'available'),

    ('Multi-Purpose Hall',
    'A large indoor hall equipped with a stage, PA system, and stackable chairs. Ideal for community meetings, graduations, and cultural events.',
    300, '07:00:00', '22:00:00', 'available'),

    ('Covered Court',
    'A covered multi-sport court suitable for volleyball, badminton, and small community gatherings.',
    150, '07:00:00', '20:00:00', 'available'),

    ('Conference Room A',
    'A professional meeting room equipped with a projector, whiteboard, and air conditioning. Seats up to 20 people.',
    20, '08:00:00', '17:00:00', 'available'),

    ('Conference Room B',
    'A smaller meeting room with videoconferencing capabilities. Perfect for small-group discussions.',
    10, '08:00:00', '17:00:00', 'available'),

    ('Community Garden',
    'An open green space for community gardening workshops, eco-fairs, and outdoor events.',
    50, '07:00:00', '18:00:00', 'available'),

    ('Barangay Plaza Stage',
    'An outdoor covered stage at the barangay plaza. Great for concerts, programs, and cultural shows.',
    500, '08:00:00', '22:00:00', 'available');

    -- =============================================
    -- FACILITY RULES
    -- =============================================
    INSERT INTO facility_rules (facility_id, rule_text) VALUES
    (1, 'No smoking anywhere within the court premises.'),
    (1, 'Proper sports attire required — no slippers allowed on court.'),
    (1, 'Sound system use is limited to approved events only.'),
    (1, 'All garbage must be disposed properly after the event.'),
    (2, 'Maximum capacity of 300 persons must be strictly observed.'),
    (2, 'No alcohol or gambling inside the hall.'),
    (2, 'Event organizers are responsible for setup and cleanup.'),
    (2, 'PA system must be returned to barangay staff after use.'),
    (3, 'Clean up after every use — court must be left in good condition.'),
    (3, 'Equipment borrowing must be arranged with barangay staff.'),
    (4, 'Projector and equipment must be handled with care.'),
    (4, 'No food or beverages inside the room.'),
    (5, 'Strictly no more than 10 participants.'),
    (5, 'Room must be left clean and arranged after use.');

    -- =============================================
    -- RESERVATIONS
    -- =============================================
    INSERT INTO reservations (user_id, facility_id, event_name, reservation_date, start_time, end_time, participants, purpose, status) VALUES
    (2, 1, 'Barangay Basketball Tournament', DATE_ADD(CURDATE(), INTERVAL 5 DAY),  '08:00:00', '17:00:00', 100, 'Annual inter-purok basketball tournament.', 'approved'),
    (3, 2, 'Graduation Ceremony',             DATE_ADD(CURDATE(), INTERVAL 10 DAY), '09:00:00', '13:00:00', 250, 'Elementary school graduation ceremony.',     'pending'),
    (4, 3, 'Volleyball Practice',             DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '15:00:00', '17:00:00', 30,  'Weekly volleyball practice session.',         'approved'),
    (2, 4, 'HOA Planning Meeting',            DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '10:00:00', '12:00:00', 15,  'Homeowners association quarterly planning.',  'pending'),
    (3, 2, 'Community Health Seminar',        DATE_SUB(CURDATE(), INTERVAL 7 DAY),  '08:00:00', '12:00:00', 200, 'Free health seminar with Barangay Health Center.', 'completed'),
    (4, 5, 'BrEd Tutoring Session',           DATE_SUB(CURDATE(), INTERVAL 3 DAY),  '14:00:00', '16:00:00', 8,   'Tutoring session for senior high students.', 'completed'),
    (2, 7, 'Fiesta Street Dance Rehearsal',   DATE_ADD(CURDATE(), INTERVAL 15 DAY), '17:00:00', '20:00:00', 80,  'Rehearsal for upcoming barangay fiesta.',     'pending');

    -- =============================================
    -- APPROVALS
    -- =============================================
    INSERT INTO approvals (reservation_id, approved_by, decision, remarks) VALUES
    (1, 1, 'approved', 'Approved — please coordinate with the barangay caretaker for court setup.'),
    (3, 1, 'approved', 'Approved — ensure proper cleanup after practice.');

    -- =============================================
    -- NOTIFICATIONS
    -- =============================================
    INSERT INTO notifications (user_id, message, is_read) VALUES
    (2, '✅ Your reservation "Barangay Basketball Tournament" has been APPROVED! Please coordinate with the caretaker.',          0),
    (4, '✅ Your reservation "Volleyball Practice" has been APPROVED! Enjoy your session.',                                       0),
    (3, '⏳ Your reservation "Graduation Ceremony" has been submitted and is pending approval.',                                   1),
    (2, '⏳ Your reservation "HOA Planning Meeting" has been submitted and is pending approval.',                                  1),
    (4, '⏳ Your reservation "BrEd Tutoring Session" has been submitted and is pending approval.',                                 1);

    -- =============================================
    -- AUDIT LOGS
    -- =============================================
    INSERT INTO audit_logs (user_id, action) VALUES
    (1, 'System initialized — seed data loaded'),
    (1, 'Created facility: Basketball Court'),
    (1, 'Created facility: Multi-Purpose Hall'),
    (1, 'Created facility: Covered Court'),
    (1, 'Reservation ID 1 approved'),
    (1, 'Reservation ID 3 approved');
