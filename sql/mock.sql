-- ---------------------- MOCK DATA -----------------------
-- Runs after init.sql (alphabetical order) when the database volume is created.
-- Three verified accounts, all with the password: Camagru42!
-- Pictures live in src/public/uploads/mock/ (regenerate with `make mock`).
-- Comment notifications are off so nothing is mailed to the fake addresses.

INSERT INTO users (id, username, email, password_hash, is_verified, notify_on_comment, created_at) VALUES
(1, 'alice',   'alice@example.com',   '$2y$10$Y4aHWHUn1K1E1ER2LK7Ee.QoxT/abHBmjGGK/JDDLMpQ0aeaoItY6', 1, 0, NOW() - INTERVAL 10 DAY),
(2, 'bob',     'bob@example.com',     '$2y$10$Y4aHWHUn1K1E1ER2LK7Ee.QoxT/abHBmjGGK/JDDLMpQ0aeaoItY6', 1, 0, NOW() - INTERVAL 9 DAY),
(3, 'charlie', 'charlie@example.com', '$2y$10$Y4aHWHUn1K1E1ER2LK7Ee.QoxT/abHBmjGGK/JDDLMpQ0aeaoItY6', 1, 0, NOW() - INTERVAL 8 DAY);

INSERT INTO images (id, user_id, file_path, created_at) VALUES
(1, 1, '/uploads/mock/alice_1.png',   NOW() - INTERVAL 7 DAY),
(2, 2, '/uploads/mock/bob_1.png',     NOW() - INTERVAL 6 DAY),
(3, 3, '/uploads/mock/charlie_1.png', NOW() - INTERVAL 5 DAY),
(4, 1, '/uploads/mock/alice_2.png',   NOW() - INTERVAL 4 DAY),
(5, 2, '/uploads/mock/bob_2.png',     NOW() - INTERVAL 3 DAY),
(6, 3, '/uploads/mock/charlie_2.png', NOW() - INTERVAL 2 DAY);

INSERT INTO comments (user_id, image_id, content, created_at) VALUES
(2, 1, 'Christmas already? It is barely autumn 🎄',     NOW() - INTERVAL 7 DAY + INTERVAL 2 HOUR),
(3, 1, 'Love the colors on this one!',                  NOW() - INTERVAL 6 DAY + INTERVAL 5 HOUR),
(1, 1, 'Thanks! Took me three tries to get it right.',  NOW() - INTERVAL 6 DAY + INTERVAL 6 HOUR),
(1, 2, 'Everything is awesome 🧱',                       NOW() - INTERVAL 6 DAY + INTERVAL 3 HOUR),
(3, 2, 'Stepped on one of those this morning. Ouch.',   NOW() - INTERVAL 5 DAY + INTERVAL 1 HOUR),
(1, 3, 'What did you do this time?',                    NOW() - INTERVAL 5 DAY + INTERVAL 4 HOUR),
(2, 3, 'The reward better be worth it 💰',              NOW() - INTERVAL 4 DAY + INTERVAL 2 HOUR),
(3, 3, 'Ate the last croissant. No regrets.',           NOW() - INTERVAL 4 DAY + INTERVAL 3 HOUR),
(2, 4, 'Wanted for being too photogenic',               NOW() - INTERVAL 3 DAY + INTERVAL 8 HOUR),
(3, 5, 'Double overlay, bold move.',                    NOW() - INTERVAL 2 DAY + INTERVAL 6 HOUR),
(1, 5, 'Festive outlaw vibes, I like it',               NOW() - INTERVAL 2 DAY + INTERVAL 7 HOUR),
(1, 6, 'That night sky though ✨',                       NOW() - INTERVAL 1 DAY),
(2, 6, 'Lego in space, next level.',                    NOW() - INTERVAL 1 DAY + INTERVAL 1 HOUR);

INSERT INTO likes (user_id, image_id) VALUES
(2, 1), (3, 1),
(1, 2), (3, 2),
(1, 3), (2, 3),
(2, 4),
(1, 5), (3, 5),
(1, 6), (2, 6), (3, 6);
