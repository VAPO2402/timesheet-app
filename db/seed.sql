-- db/seed.sql
INSERT INTO users (name, email, password, role) VALUES 
('Alice', 'alice@example.com', '$2y$10$K.5z8wZfQJqB0wZfQJqB0eZfQJqB0wZfQJqB0wZfQJqB0', 'employee'),
('Bob', 'bob@example.com', '$2y$10$K.5z8wZfQJqB0wZfQJqB0eZfQJqB0wZfQJqB0wZfQJqB0', 'employee'),
('Maya', 'maya@example.com', '$2y$10$K.5z8wZfQJqB0wZfQJqB0eZfQJqB0wZfQJqB0wZfQJqB0', 'manager');

INSERT INTO projects (name, client_name, start_date, end_date) VALUES 
('Apollo', 'Client A', '2025-01-01', NULL),
('Nimbus', 'Client B', '2025-06-01', NULL);

INSERT INTO activities (project_id, name, is_billable) VALUES 
(1, 'Requirement Gathering', TRUE),
(1, 'Development', TRUE),
(1, 'QA', TRUE),
(2, 'Requirement Gathering', TRUE),
(2, 'Development', TRUE),
(2, 'QA', TRUE);

INSERT INTO time_entries (user_id, project_id, activity_id, entry_date, hours, notes, status) VALUES 
(1, 1, 1, '2025-08-11', 4.0, 'Gathered reqs', 'draft'),
(1, 1, 2, '2025-08-12', 8.0, 'Coded features', 'draft'),
(1, 2, 4, '2025-08-13', 6.5, 'Gathered for Nimbus', 'draft');

INSERT INTO timesheets (user_id, week_start_date) VALUES (1, '2025-08-11');