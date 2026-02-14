-- Enhanced database schema for AniMovieDB

-- Studios table (new)
CREATE TABLE studios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    founded_year INT,
    country VARCHAR(100),
    description TEXT,
    logo_url VARCHAR(255)
);

-- Add studio_id to titles table
ALTER TABLE titles ADD COLUMN studio_id INT;
ALTER TABLE titles ADD FOREIGN KEY (studio_id) REFERENCES studios(id) ON DELETE SET NULL ON UPDATE CASCADE;

-- Add more fields to titles table
ALTER TABLE titles ADD COLUMN duration INT; -- in minutes
ALTER TABLE titles ADD COLUMN rating DECIMAL(2,1) DEFAULT 0.0;
ALTER TABLE titles ADD COLUMN poster_url VARCHAR(255);

-- Watchlist table (new)
CREATE TABLE watchlist (
    user_id INT,
    title_id INT,
    status ENUM('Planning', 'Watching', 'Completed', 'Dropped') DEFAULT 'Planning',
    progress INT DEFAULT 0, -- episodes watched
    rating DECIMAL(3,1),
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, title_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (title_id) REFERENCES titles(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- News/Articles table (new)
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    author_id INT,
    image_url VARCHAR(255),
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_published BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Insert sample studios
INSERT INTO studios (name, founded_year, country) VALUES
('Studio Ghibli', 1985, 'Japan'),
('Madhouse', 1972, 'Japan'),
('Bones', 1998, 'Japan'),
('Kyoto Animation', 1981, 'Japan'),
('Production I.G', 1987, 'Japan'),
('Toei Animation', 1948, 'Japan'),
('Pierrot', 1979, 'Japan');

-- Update some titles with studio information
UPDATE titles SET studio_id = 1 WHERE id IN (1, 2);
UPDATE titles SET studio_id = 2 WHERE id IN (3, 7, 15);
UPDATE titles SET studio_id = 3 WHERE id IN (6, 10, 19);
UPDATE titles SET studio_id = 4 WHERE id IN (11, 18);
UPDATE titles SET studio_id = 5 WHERE id IN (14, 21);
UPDATE titles SET studio_id = 6 WHERE id IN (4, 5, 9, 27);
UPDATE titles SET studio_id = 7 WHERE id IN (12, 16, 23);

-- Insert sample articles
INSERT INTO articles (title, content, author_id, is_published) VALUES
('Top 10 Anime of 2023', 'This year has been amazing for anime fans. Here are our top picks...', 1, TRUE),
('Interview with Hayao Miyazaki', 'We had the privilege to speak with the legendary creator...', 1, TRUE);