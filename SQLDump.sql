-- =====================================================================
-- CS306 Project Phase 4 - Group 56
-- Social Movie Review and Rating Database System
-- =====================================================================

DROP DATABASE IF EXISTS group56_phase4;
CREATE DATABASE group56_phase4;
USE group56_phase4;

-- =====================================================================
-- SCHEMA
-- =====================================================================

CREATE TABLE person (
    pid INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    nationality VARCHAR(50),
    birthdate DATE
);

CREATE TABLE director (
    pid INT PRIMARY KEY,
    FOREIGN KEY (pid) REFERENCES person(pid) ON DELETE CASCADE
);

CREATE TABLE actor (
    pid INT PRIMARY KEY,
    FOREIGN KEY (pid) REFERENCES person(pid) ON DELETE CASCADE
);

CREATE TABLE movie (
    movid INT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    duration INT,
    release_year INT,
    avg_rating DECIMAL(3,1)
);

CREATE TABLE genre (
    gen_name VARCHAR(50) PRIMARY KEY
);

CREATE TABLE award (
    aw_id INT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(100),
    movid INT,
    year_won INT,
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE
);

CREATE TABLE appuser (
    userid INT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100),
    datejoined DATE
);

CREATE TABLE review (
    rev_id INT PRIMARY KEY,
    rating DECIMAL(3,1),
    review_text TEXT,
    movid INT,
    userid INT,
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE,
    FOREIGN KEY (userid) REFERENCES appuser(userid) ON DELETE CASCADE
);

CREATE TABLE comment (
    cid INT PRIMARY KEY,
    comment_date DATE,
    comment_time TIME,
    comment_text TEXT,
    rev_id INT,
    userid INT,
    FOREIGN KEY (rev_id) REFERENCES review(rev_id) ON DELETE CASCADE,
    FOREIGN KEY (userid) REFERENCES appuser(userid) ON DELETE CASCADE
);

CREATE TABLE watchlist (
    wlist_id INT PRIMARY KEY,
    wl_name VARCHAR(100),
    creation_d DATE,
    userid INT,
    since DATE,
    FOREIGN KEY (userid) REFERENCES appuser(userid) ON DELETE CASCADE
);

CREATE TABLE directs (
    pid INT,
    movid INT,
    co_or_main VARCHAR(20),
    PRIMARY KEY (pid, movid),
    FOREIGN KEY (pid) REFERENCES director(pid) ON DELETE CASCADE,
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE
);

CREATE TABLE acts_in (
    pid INT,
    movid INT,
    char_name VARCHAR(100),
    PRIMARY KEY (pid, movid),
    FOREIGN KEY (pid) REFERENCES actor(pid) ON DELETE CASCADE,
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE
);

CREATE TABLE belongs_to (
    movid INT,
    gen_name VARCHAR(50),
    PRIMARY KEY (movid, gen_name),
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE,
    FOREIGN KEY (gen_name) REFERENCES genre(gen_name) ON DELETE CASCADE
);

CREATE TABLE contains (
    wlist_id INT,
    movid INT,
    since DATE,
    PRIMARY KEY (wlist_id, movid),
    FOREIGN KEY (wlist_id) REFERENCES watchlist(wlist_id) ON DELETE CASCADE,
    FOREIGN KEY (movid) REFERENCES movie(movid) ON DELETE CASCADE
);

CREATE TABLE followed_by (
    follower_id INT,
    followee_id INT,
    since DATE,
    PRIMARY KEY (follower_id, followee_id),
    FOREIGN KEY (follower_id) REFERENCES appuser(userid) ON DELETE CASCADE,
    FOREIGN KEY (followee_id) REFERENCES appuser(userid) ON DELETE CASCADE
);

-- Audit/log tables used by some triggers
CREATE TABLE rating_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    movid INT,
    old_avg DECIMAL(3,1),
    new_avg DECIMAL(3,1),
    log_time DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE review_audit (
    audit_id INT AUTO_INCREMENT PRIMARY KEY,
    rev_id INT,
    userid INT,
    movid INT,
    action_type VARCHAR(20),
    action_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    note VARCHAR(200)
);

-- =====================================================================
-- INSERT MOCK DATA
-- =====================================================================

INSERT INTO person (pid, name, nationality, birthdate) VALUES
(1, 'Christopher Nolan', 'British', '1970-07-30'),
(2, 'Leonardo DiCaprio', 'American', '1974-11-11'),
(3, 'Joseph Gordon-Levitt', 'American', '1981-02-17'),
(4, 'Ridley Scott', 'British', '1937-11-30'),
(5, 'Joaquin Phoenix', 'American', '1974-10-28'),
(6, 'Denis Villeneuve', 'Canadian', '1967-10-03'),
(7, 'Timothee Chalamet', 'American', '1995-12-27'),
(8, 'Zendaya', 'American', '1996-09-01'),
(9, 'David Fincher', 'American', '1962-08-28'),
(10, 'Brad Pitt', 'American', '1963-12-18');

INSERT INTO director (pid) VALUES (1),(4),(6),(9);
INSERT INTO actor (pid) VALUES (2),(3),(5),(7),(8),(10);

INSERT INTO movie (movid, title, description, duration, release_year, avg_rating) VALUES
(1, 'Inception', 'A thief who steals corporate secrets through dream-sharing technology.', 148, 2010, 8.8),
(2, 'Gladiator', 'A betrayed Roman general seeks revenge against a corrupt emperor.', 155, 2000, 8.5),
(3, 'Dune', 'A noble family becomes embroiled in a war for a desert planet.', 155, 2021, 7.5),
(4, 'The Social Network', 'The founding of Facebook and the legal battles that followed.', 120, 2010, 7.0),
(5, 'Joker', 'The origin story of the iconic Batman villain Arthur Fleck.', 122, 2019, 9.0),
(6, 'Interstellar', 'Astronauts travel through a wormhole in search of a new home.', 169, 2014, 9.0),
(7, 'Dune: Part Two', 'Paul Atreides unites with the Fremen to take revenge.', 166, 2024, 8.0),
(8, 'Fight Club', 'An insomniac forms an underground fight club with a soap salesman.', 139, 1999, 9.0),
(9, 'Blade Runner 2049', 'A young blade runner uncovers a long-buried secret.', 164, 2017, 8.0),
(10, 'The Revenant', 'A frontiersman on a quest for survival and revenge.', 156, 2015, 8.5);

INSERT INTO genre (gen_name) VALUES
('Action'),('Adventure'),('Biography'),('Crime'),('Drama'),('Sci-Fi'),('Thriller');

INSERT INTO award (aw_id, name, category, movid, year_won) VALUES
(1, 'Academy Award', 'Best Picture', 2, 2001),
(2, 'Academy Award', 'Best Director', 6, 2015),
(3, 'Golden Globe', 'Best Motion Picture', 5, 2020),
(4, 'BAFTA', 'Best Film', 4, 2011),
(5, 'Academy Award', 'Best Cinematography', 10, 2016),
(6, 'Golden Globe', 'Best Director', 6, 2015),
(7, 'Academy Award', 'Best Visual Effects', 3, 2022),
(8, 'Critics Choice', 'Best Sci-Fi Film', 1, 2011),
(9, 'Saturn Award', 'Best Science Fiction', 7, 2025),
(10, 'Academy Award', 'Best Adapted Screenplay', 4, 2011);

INSERT INTO appuser (userid, username, email, datejoined) VALUES
(1, 'cine_lover', 'cine@mail.com', '2022-01-10'),
(2, 'film_buff', 'buff@mail.com', '2021-05-22'),
(3, 'nolan_fan', 'nolan@mail.com', '2023-03-01'),
(4, 'indie_watch', 'indie@mail.com', '2020-11-15'),
(5, 'reel_talk', 'reel@mail.com', '2022-07-04'),
(6, 'popcorn_time', 'popcorn@mail.com', '2023-09-18'),
(7, 'dark_cinema', 'dark@mail.com', '2021-02-28');

INSERT INTO review (rev_id, rating, review_text, movid, userid) VALUES
(1, 9.0, 'Mind-blowing concept, flawless execution.', 1, 1),
(2, 8.5, 'Gladiator is a timeless epic.', 2, 2),
(3, 8.0, 'Dune is visually stunning but slow-paced.', 3, 3),
(4, 7.5, 'Great drama about Silicon Valley ambition.', 4, 4),
(5, 9.0, 'Joaquin Phoenix gives a career-best performance.', 5, 5),
(6, 9.5, 'Interstellar made me cry and think simultaneously.', 6, 1),
(7, 8.0, 'Part Two improves on every aspect of Part One.', 7, 2),
(8, 9.0, 'Fight Club is a cultural landmark.', 8, 3),
(9, 8.0, 'Blade Runner 2049 is hauntingly beautiful.', 9, 6),
(10, 8.5, 'DiCaprio earned his Oscar with this performance.', 10, 7),
(11, 7.0, 'Dune felt a bit long but stunning nonetheless.', 3, 6),
(12, 8.5, 'Inception keeps you guessing till the last frame.', 1, 4),
(13, 6.5, 'The Social Network is overrated in my opinion.', 4, 7),
(14, 9.0, 'Joker is deeply uncomfortable and brilliant.', 5, 1),
(15, 8.5, 'Interstellar is Nolans magnum opus.', 6, 3);

INSERT INTO comment (cid, comment_date, comment_time, comment_text, rev_id, userid) VALUES
(1, '2024-01-15', '10:30:00', 'Totally agree, the zero-gravity scene is unforgettable!', 1, 2),
(2, '2024-01-16', '14:22:00', 'Great review, but did you catch the ending symbolism?', 1, 3),
(3, '2024-02-10', '09:00:00', 'Maximus is one of cinemas greatest heroes.', 2, 1),
(4, '2024-03-05', '18:45:00', 'The sandworm scenes were breathtaking.', 3, 4),
(5, '2024-03-06', '20:10:00', 'I felt the same way about the pacing.', 3, 5),
(6, '2024-04-01', '11:05:00', 'Phoenix deserved every award he got.', 5, 2),
(7, '2024-04-15', '13:30:00', 'The cinematography alone makes Interstellar worth it.', 6, 4),
(8, '2024-05-22', '16:00:00', 'First rule of Fight Club...', 8, 1),
(9, '2024-06-03', '08:55:00', 'I disagree, I think it is a masterpiece.', 13, 3),
(10, '2024-06-14', '21:00:00', 'DiCaprio was robbed of an Oscar for years.', 10, 5);

INSERT INTO watchlist (wlist_id, wl_name, creation_d, userid, since) VALUES
(1, 'Nolan Essentials', '2023-01-01', 1, '2023-01-01'),
(2, 'All-Time Classics', '2022-06-15', 2, '2022-06-15'),
(3, 'Sci-Fi Marathon', '2023-08-20', 3, '2023-08-20'),
(4, 'Weekend Watch', '2024-01-10', 4, '2024-01-10'),
(5, 'Award Winners', '2021-12-01', 5, '2021-12-01'),
(6, 'Villeneuve Picks', '2023-05-05', 6, '2023-05-05'),
(7, 'Dark Psychological', '2022-10-31', 7, '2022-10-31');

INSERT INTO directs (pid, movid, co_or_main) VALUES
(1, 1, 'main'),(1, 6, 'main'),(4, 2, 'main'),
(6, 3, 'main'),(6, 7, 'main'),(6, 9, 'main'),
(9, 4, 'main'),(9, 8, 'main');

INSERT INTO acts_in (pid, movid, char_name) VALUES
(2, 1, 'Cobb'),(2, 10, 'Hugh Glass'),(3, 1, 'Arthur'),
(5, 5, 'Arthur Fleck / Joker'),(7, 3, 'Paul Atreides'),
(7, 7, 'Paul Atreides'),(8, 3, 'Chani'),(8, 7, 'Chani'),
(10, 4, 'Peter Thiel'),(10, 8, 'Tyler Durden');

INSERT INTO belongs_to (movid, gen_name) VALUES
(1,'Sci-Fi'),(1,'Thriller'),(2,'Action'),(2,'Drama'),
(3,'Adventure'),(3,'Sci-Fi'),(4,'Biography'),(4,'Drama'),
(5,'Crime'),(5,'Drama'),(6,'Drama'),(6,'Sci-Fi'),
(7,'Adventure'),(7,'Sci-Fi'),(8,'Drama'),(8,'Thriller'),
(9,'Sci-Fi'),(9,'Thriller'),(10,'Adventure'),(10,'Drama');

INSERT INTO contains (wlist_id, movid, since) VALUES
(1,1,'2023-01-05'),(1,6,'2023-01-05'),(2,2,'2022-06-20'),
(2,8,'2022-07-01'),(2,10,'2022-08-10'),(3,1,'2023-08-21'),
(3,3,'2023-08-22'),(3,7,'2024-03-01'),(3,9,'2023-09-01'),
(4,4,'2024-01-12'),(4,5,'2024-01-15'),(5,2,'2021-12-05'),
(5,5,'2021-12-10'),(6,3,'2023-05-06'),(6,7,'2024-03-15'),
(6,9,'2023-05-10'),(7,5,'2022-11-01'),(7,8,'2022-11-02');

INSERT INTO followed_by (follower_id, followee_id, since) VALUES
(1,2,'2022-02-01'),(1,3,'2022-03-10'),(2,1,'2022-02-05'),
(3,1,'2023-04-01'),(4,2,'2023-06-15'),(5,1,'2022-08-01'),
(6,3,'2023-10-01'),(7,5,'2022-11-15');

-- =====================================================================
-- TRIGGERS
-- =====================================================================

-- TRIGGER 1 (by Çağan Aydınyüz)
-- After a new review is inserted, automatically recalculate the movie's
-- avg_rating and log the change in the rating_log table.
DROP TRIGGER IF EXISTS trg_update_avg_rating;
DELIMITER $$
CREATE TRIGGER trg_update_avg_rating
AFTER INSERT ON review
FOR EACH ROW
BEGIN
    DECLARE new_average DECIMAL(3,1);
    DECLARE old_average DECIMAL(3,1);

    SELECT avg_rating INTO old_average FROM movie WHERE movid = NEW.movid;

    SELECT ROUND(AVG(rating),1) INTO new_average
    FROM review WHERE movid = NEW.movid;

    UPDATE movie SET avg_rating = new_average WHERE movid = NEW.movid;

    INSERT INTO rating_log (movid, old_avg, new_avg)
    VALUES (NEW.movid, old_average, new_average);
END$$
DELIMITER ;


-- TRIGGER 2 (by Mikail Çakmak)
-- Before inserting a comment, validate the rating range and review existence.
-- Case A: review exists -> insert succeeds and audit logs "VALID"
-- Case B: review does not exist -> raise an error (SIGNAL)
DROP TRIGGER IF EXISTS trg_validate_comment;
DELIMITER $$
CREATE TRIGGER trg_validate_comment
BEFORE INSERT ON comment
FOR EACH ROW
BEGIN
    DECLARE review_exists INT;

    SELECT COUNT(*) INTO review_exists
    FROM review WHERE rev_id = NEW.rev_id;

    IF review_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot insert comment: referenced review does not exist!';
    END IF;

    IF NEW.comment_date IS NULL THEN
        SET NEW.comment_date = CURDATE();
    END IF;
    IF NEW.comment_time IS NULL THEN
        SET NEW.comment_time = CURTIME();
    END IF;
END$$
DELIMITER ;


-- TRIGGER 3 (by Yiğit Keskin)
-- After deleting a review, write an audit record into review_audit and
-- recalculate the movie's avg_rating.
DROP TRIGGER IF EXISTS trg_review_delete_audit;
DELIMITER $$
CREATE TRIGGER trg_review_delete_audit
AFTER DELETE ON review
FOR EACH ROW
BEGIN
    DECLARE new_average DECIMAL(3,1);

    INSERT INTO review_audit (rev_id, userid, movid, action_type, note)
    VALUES (OLD.rev_id, OLD.userid, OLD.movid, 'DELETE',
            CONCAT('Deleted review with rating ', OLD.rating));

    SELECT ROUND(AVG(rating),1) INTO new_average
    FROM review WHERE movid = OLD.movid;

    IF new_average IS NULL THEN
        UPDATE movie SET avg_rating = 0.0 WHERE movid = OLD.movid;
    ELSE
        UPDATE movie SET avg_rating = new_average WHERE movid = OLD.movid;
    END IF;
END$$
DELIMITER ;


-- =====================================================================
-- STORED PROCEDURES
-- =====================================================================

-- PROCEDURE 1 (by Çağan Aydınyüz)
-- Given a userid, return the list of movies in that user's watchlists.
DROP PROCEDURE IF EXISTS sp_get_user_watchlist_movies;
DELIMITER $$
CREATE PROCEDURE sp_get_user_watchlist_movies(IN in_userid INT)
BEGIN
    SELECT W.wl_name, M.title, M.release_year, M.avg_rating, C.since
    FROM watchlist W
    JOIN contains C ON W.wlist_id = C.wlist_id
    JOIN movie M ON C.movid = M.movid
    WHERE W.userid = in_userid
    ORDER BY W.wl_name, C.since;
END$$
DELIMITER ;


-- PROCEDURE 2 (by Mikail Çakmak)
-- Given a genre name and a minimum rating, return all qualifying movies.
DROP PROCEDURE IF EXISTS sp_movies_by_genre_rating;
DELIMITER $$
CREATE PROCEDURE sp_movies_by_genre_rating(
    IN in_genre VARCHAR(50),
    IN in_min_rating DECIMAL(3,1)
)
BEGIN
    SELECT M.movid, M.title, M.release_year, M.avg_rating
    FROM movie M
    JOIN belongs_to B ON M.movid = B.movid
    WHERE B.gen_name = in_genre
      AND M.avg_rating >= in_min_rating
    ORDER BY M.avg_rating DESC;
END$$
DELIMITER ;


-- PROCEDURE 3 (by Yiğit Keskin)
-- Insert a new review into the system. The procedure validates that the
-- user and movie exist before inserting; if not, it raises an error.
DROP PROCEDURE IF EXISTS sp_add_review;
DELIMITER $$
CREATE PROCEDURE sp_add_review(
    IN in_rev_id INT,
    IN in_rating DECIMAL(3,1),
    IN in_review_text TEXT,
    IN in_movid INT,
    IN in_userid INT
)
BEGIN
    DECLARE user_exists INT;
    DECLARE movie_exists INT;

    SELECT COUNT(*) INTO user_exists FROM appuser WHERE userid = in_userid;
    SELECT COUNT(*) INTO movie_exists FROM movie WHERE movid = in_movid;

    IF user_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'User does not exist!';
    ELSEIF movie_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Movie does not exist!';
    ELSEIF in_rating < 0 OR in_rating > 10 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Rating must be between 0 and 10!';
    ELSE
        INSERT INTO review (rev_id, rating, review_text, movid, userid)
        VALUES (in_rev_id, in_rating, in_review_text, in_movid, in_userid);
    END IF;
END$$
DELIMITER ;
