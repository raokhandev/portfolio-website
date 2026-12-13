-- Database structure used by the site.

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS portfolio_db.blog_posts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    body       TEXT NOT NULL,
    created_at DATETIME NOT NULL
);

CREATE DATABASE IF NOT EXISTS login CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS login.users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    email    VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Add your own admin account after running this file. Do not commit real values.
-- INSERT INTO login.users (email, password) VALUES ('you@example.com', 'choose-a-password');
