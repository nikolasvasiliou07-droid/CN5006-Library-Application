-- CN5006 Coursework 1 / Part A
-- MySQL 8.0+ or a recent MariaDB release (InnoDB, utf8mb4).
-- Each row in books represents ONE physical copy of a book.

CREATE DATABASE IF NOT EXISTS municipal_library
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE municipal_library;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW IF EXISTS available_books;
DROP TRIGGER IF EXISTS reservations_before_insert;
DROP TRIGGER IF EXISTS reservations_before_update;
DROP TRIGGER IF EXISTS loans_before_insert;
DROP TRIGGER IF EXISTS loans_before_update;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
    role_id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    role_key VARCHAR(30) NOT NULL,
    role_name VARCHAR(60) NOT NULL,
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_roles_role_key (role_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    user_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role_id TINYINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_id (role_id),
    CONSTRAINT fk_users_roles FOREIGN KEY (role_id)
      REFERENCES roles(role_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
    book_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    copy_code VARCHAR(40) NOT NULL,
    isbn VARCHAR(20) NULL,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(120) NOT NULL,
    publisher VARCHAR(120) NULL,
    publication_year SMALLINT UNSIGNED NULL,
    category VARCHAR(80) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (book_id),
    UNIQUE KEY uq_books_copy_code (copy_code),
    KEY idx_books_title (title),
    KEY idx_books_author (author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservations (
    reservation_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    reserved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NULL,
    status ENUM('active','cancelled','fulfilled','expired') NOT NULL DEFAULT 'active',
    active_book_id BIGINT UNSIGNED GENERATED ALWAYS AS
      (CASE WHEN status = 'active' THEN book_id ELSE NULL END) STORED,
    PRIMARY KEY (reservation_id),
    UNIQUE KEY uq_reservations_one_active_copy (active_book_id),
    KEY idx_reservations_user (user_id),
    KEY idx_reservations_book (book_id),
    CONSTRAINT fk_reservations_user FOREIGN KEY (user_id)
      REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_book FOREIGN KEY (book_id)
      REFERENCES books(book_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE loans (
    loan_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    librarian_id BIGINT UNSIGNED NULL,
    loaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date DATE NOT NULL,
    returned_at DATETIME NULL,
    status ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
    active_book_id BIGINT UNSIGNED GENERATED ALWAYS AS
      (CASE WHEN status IN ('active','overdue') THEN book_id ELSE NULL END) STORED,
    PRIMARY KEY (loan_id),
    UNIQUE KEY uq_loans_one_active_copy (active_book_id),
    KEY idx_loans_user (user_id),
    KEY idx_loans_book (book_id),
    KEY idx_loans_librarian (librarian_id),
    CONSTRAINT fk_loans_member FOREIGN KEY (user_id)
      REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id)
      REFERENCES books(book_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_librarian FOREIGN KEY (librarian_id)
      REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (role_key, role_name) VALUES
('member', 'Μέλος'),
('librarian', 'Βιβλιοθηκονόμος');

-- Demonstration data only. Each row is a separate physical copy.
INSERT INTO books (copy_code, isbn, title, author, publisher, publication_year, category) VALUES
('CP-001', NULL, 'Ο μικρός πρίγκιπας', 'Antoine de Saint-Exupéry', NULL, 1943, 'Λογοτεχνία'),
('CP-002', NULL, 'Ο μικρός πρίγκιπας', 'Antoine de Saint-Exupéry', NULL, 1943, 'Λογοτεχνία'),
('CP-003', NULL, 'Ταξίδι στο κέντρο της Γης', 'Jules Verne', NULL, 1864, 'Περιπέτεια'),
('CP-004', NULL, 'Περηφάνια και προκατάληψη', 'Jane Austen', NULL, 1813, 'Κλασική λογοτεχνία'),
('CP-005', NULL, 'Μικρές κυρίες', 'Louisa May Alcott', NULL, 1868, 'Λογοτεχνία'),
('CP-006', NULL, 'Η Αλίκη στη Χώρα των Θαυμάτων', 'Lewis Carroll', NULL, 1865, 'Παιδικά'),
('CP-007', NULL, 'Εισαγωγή στην Πληροφορική', 'Συλλογικό έργο', NULL, 2022, 'Πληροφορική'),
('CP-008', NULL, 'Βασικές αρχές σχεδιασμού ιστοσελίδων', 'Συλλογικό έργο', NULL, 2023, 'Πληροφορική');

DELIMITER $$

-- An active reservation cannot be created for a copy that has an active/overdue loan.
CREATE TRIGGER reservations_before_insert
BEFORE INSERT ON reservations
FOR EACH ROW
BEGIN
    DECLARE active_loan_count INT DEFAULT 0;
    IF NEW.status = 'active' THEN
        SELECT COUNT(*) INTO active_loan_count
        FROM loans
        WHERE book_id = NEW.book_id AND status IN ('active','overdue');
        IF active_loan_count > 0 THEN
            SIGNAL SQLSTATE '45000'
              SET MESSAGE_TEXT = 'This copy already has an active loan.';
        END IF;
    END IF;
END$$

CREATE TRIGGER reservations_before_update
BEFORE UPDATE ON reservations
FOR EACH ROW
BEGIN
    DECLARE active_loan_count INT DEFAULT 0;
    IF NEW.status = 'active' THEN
        SELECT COUNT(*) INTO active_loan_count
        FROM loans
        WHERE book_id = NEW.book_id AND status IN ('active','overdue');
        IF active_loan_count > 0 THEN
            SIGNAL SQLSTATE '45000'
              SET MESSAGE_TEXT = 'This copy already has an active loan.';
        END IF;
    END IF;
END$$

-- A copy with an active reservation cannot be checked out as a new loan.
CREATE TRIGGER loans_before_insert
BEFORE INSERT ON loans
FOR EACH ROW
BEGIN
    DECLARE active_reservation_count INT DEFAULT 0;
    IF NEW.status IN ('active','overdue') THEN
        SELECT COUNT(*) INTO active_reservation_count
        FROM reservations
        WHERE book_id = NEW.book_id AND status = 'active';
        IF active_reservation_count > 0 THEN
            SIGNAL SQLSTATE '45000'
              SET MESSAGE_TEXT = 'This copy already has an active reservation.';
        END IF;
    END IF;
END$$

CREATE TRIGGER loans_before_update
BEFORE UPDATE ON loans
FOR EACH ROW
BEGIN
    DECLARE active_reservation_count INT DEFAULT 0;
    IF NEW.status IN ('active','overdue') THEN
        SELECT COUNT(*) INTO active_reservation_count
        FROM reservations
        WHERE book_id = NEW.book_id AND status = 'active';
        IF active_reservation_count > 0 THEN
            SIGNAL SQLSTATE '45000'
              SET MESSAGE_TEXT = 'This copy already has an active reservation.';
        END IF;
    END IF;
END$$

DELIMITER ;

-- A view for the catalogue functions that will be implemented in Part B.
CREATE VIEW available_books AS
SELECT b.*
FROM books AS b
WHERE NOT EXISTS (
    SELECT 1 FROM reservations AS r
    WHERE r.book_id = b.book_id AND r.status = 'active'
)
AND NOT EXISTS (
    SELECT 1 FROM loans AS l
    WHERE l.book_id = b.book_id AND l.status IN ('active','overdue')
);
