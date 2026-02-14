CREATE DATABASE IF NOT EXISTS animoviedb;
USE animoviedb;

-- Roles table
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role_id INT DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Creators table
CREATE TABLE creators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    biography TEXT,
    birth_date DATE,
    country VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Genres table
CREATE TABLE genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

-- Anime titles table
CREATE TABLE titles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    release_year INT,
    episodes INT,
    status ENUM('Ongoing', 'Completed', 'Announced') DEFAULT 'Announced',
    creator_id INT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creator_id) REFERENCES creators(id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Anime-Genre relationship table
CREATE TABLE title_genres (
    title_id INT,
    genre_id INT,
    PRIMARY KEY (title_id, genre_id),
    FOREIGN KEY (title_id) REFERENCES titles(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title_id INT,
    rating DECIMAL(3,1) CHECK (rating >= 0 AND rating <= 10),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (title_id) REFERENCES titles(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Comments table
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    review_id INT,
    user_id INT,
    comment_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Favorites table
CREATE TABLE favorites (
    user_id INT,
    title_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, title_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (title_id) REFERENCES titles(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Activity log table
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Insert sample roles
INSERT INTO roles (name) VALUES ('admin'), ('user');

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password, role_id) VALUES 
('admin', 'admin@animoviedb.com', '$2y$10$8KzcO.vZCqz3Y3rUmNHBo.ZrAcK2pS3kP8Q8Q8Q8Q8Q8Q8Q8Q8', 1);

-- Insert sample creators
INSERT INTO creators (name, biography, country) VALUES
('Hayao Miyazaki', 'Co-founder of Studio Ghibli', 'Japan'),
('Makoto Shinkai', 'Known for Your Name and Weathering with You', 'Japan');

-- Insert sample genres
INSERT INTO genres (name) VALUES ('Fantasy'), ('Romance'), ('Adventure'), ('Drama');

INSERT INTO titles (title, description, release_year, episodes, status, creator_id) VALUES
('Spirited Away', 'A young girl enters the spirit world to save her parents', 2001, 1, 'Completed', 1),
('Your Name', 'Two teenagers swap bodies and try to find each other', 2016, 1, 'Completed', 2),
('Attack on Titan', 'Humanity fights for survival against giant Titans.', 2013, 87, 'Completed', 2),
('Naruto', 'A young ninja seeks recognition and dreams of becoming Hokage.', 2002, 220, 'Completed', 1),
('Naruto Shippuden', 'Naruto returns to protect his village from new threats.', 2007, 500, 'Completed', 1),
('One Piece', 'Pirate Luffy searches for the ultimate treasure, One Piece.', 1999, 1000, 'Ongoing', 2),
('Death Note', 'A student discovers a notebook with deadly powers.', 2006, 37, 'Completed', 2),
('Fullmetal Alchemist: Brotherhood', 'Two brothers search for the Philosopher’s Stone.', 2009, 64, 'Completed', 1),
('Dragon Ball Z', 'Goku defends Earth from powerful foes.', 1989, 291, 'Completed', 2),
('Demon Slayer', 'A boy fights demons to save his sister.', 2019, 44, 'Ongoing', 1),
('My Hero Academia', 'A world where superpowers are the norm.', 2016, 138, 'Ongoing', 2),
('Bleach', 'A teenager becomes a Soul Reaper to protect the living.', 2004, 366, 'Completed', 1),
('Tokyo Ghoul', 'A college student becomes a half-ghoul.', 2014, 48, 'Completed', 2),
('Sword Art Online', 'Players trapped in a virtual reality MMORPG.', 2012, 96, 'Ongoing', 1),
('Hunter x Hunter', 'A boy becomes a Hunter to find his father.', 2011, 148, 'Completed', 2),
('Black Clover', 'A boy without magic strives to become Wizard King.', 2017, 170, 'Ongoing', 1),
('Mob Psycho 100', 'A psychic boy tries to live a normal life.', 2016, 37, 'Completed', 2),
('Haikyuu!!', 'A volleyball team aims for the top.', 2014, 85, 'Completed', 1),
('Jujutsu Kaisen', 'A student fights curses to save people.', 2020, 47, 'Ongoing', 2),
('Re:Zero', 'A boy is transported to a fantasy world.', 2016, 50, 'Ongoing', 1),
('Steins;Gate', 'A group discovers time travel.', 2011, 24, 'Completed', 2),
('Code Geass', 'A prince leads a rebellion with mind control powers.', 2006, 50, 'Completed', 1),
('Gintama', 'Odd jobs in an alien-infested Edo.', 2006, 367, 'Completed', 2),
('Fairy Tail', 'A wizard guild embarks on magical adventures.', 2009, 328, 'Completed', 1),
('Cowboy Bebop', 'Bounty hunters travel the galaxy.', 1998, 26, 'Completed', 2),
('Neon Genesis Evangelion', 'Teenagers pilot mechs to save humanity.', 1995, 26, 'Completed', 1),
('Pokémon', 'A boy travels to become a Pokémon Master.', 1997, 276, 'Ongoing', 2),
('Yu Yu Hakusho', 'A delinquent becomes a spirit detective.', 1992, 112, 'Completed', 1),
('D.Gray-man', 'Exorcists fight Akuma to save the world.', 2006, 103, 'Completed', 2),
('The Promised Neverland', 'Children plan an escape from a sinister orphanage.', 2019, 23, 'Completed', 1);

-- Link titles to genres
INSERT INTO title_genres (title_id, genre_id) VALUES (1, 1), (1, 3), (2, 2), (2, 4);