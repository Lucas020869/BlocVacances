TRUNCATE TABLE ARTICLES;
TRUNCATE TABLE USERS;

INSERT INTO USERS (name, mail, password) VALUES
('Alice Dupont', 'alice@example.com', 'password123'),
('Bob Martin', 'bob@example.com', 'azerty456'),
('Charlie Bernard', 'charlie@example.com', 'qwerty789'),
('Diane Leroy', 'diane@example.com', 'motdepasse'),
('Eric Dubois', 'eric@example.com', '123456');

INSERT INTO ARTICLES (title, published_at, picture, content, id) VALUES
('Introduction à SQL', '2025-09-04 10:00:00', 'sql_intro.png', 'Un article pour apprendre les bases de SQL.', 1),
('Les nouveautés de MySQL 8', '2025-09-03 15:30:00', 'mysql8.png', 'Présentation des fonctionnalités de MySQL 8.', 2),
('Guide sur les clés primaires et étrangères', '2025-09-02 09:15:00', 'keys.png', 'Explication détaillée sur les relations entre tables.', 3),
('Comment sécuriser ses mots de passe', '2025-09-01 18:45:00', 'security.png', 'Meilleures pratiques pour stocker et protéger les mots de passe.', 4),
('Optimiser ses requêtes SQL', '2025-08-30 12:00:00', 'optimize.png', 'Astuces pour améliorer les performances des requêtes.', 5);