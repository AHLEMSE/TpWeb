USE project_holder;
 

ALTER TABLE users
    ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER password_hash;
 

CREATE TABLE proposals (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    program     VARCHAR(20)  NOT NULL,
    call_name   VARCHAR(20)  NOT NULL,
    description TEXT         NOT NULL,
    partners    TEXT         NOT NULL,
    support     TEXT         NOT NULL,
    status      ENUM('draft','submitted','approved','rejected') NOT NULL DEFAULT 'draft',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
 

CREATE TABLE proposal_members (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    proposal_id INT UNSIGNED NOT NULL,
    institution VARCHAR(150) NOT NULL,
    member_name VARCHAR(100) NOT NULL,
    grade       VARCHAR(20)  NOT NULL,
    role        VARCHAR(20)  NOT NULL,
    FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
);

CREATE TABLE proposal_files (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    proposal_id   INT UNSIGNED NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name   VARCHAR(100) NOT NULL,
    FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
);