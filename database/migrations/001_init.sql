SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS plays (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_plays_user_id_created_at (user_id, created_at),
  CONSTRAINT fk_plays_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS characters (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  play_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL,
  total_lines INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_characters_play_name (play_id, name),
  KEY idx_characters_play_id (play_id),
  CONSTRAINT fk_characters_play
    FOREIGN KEY (play_id) REFERENCES plays(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lines (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  play_id BIGINT UNSIGNED NOT NULL,
  character_id BIGINT UNSIGNED NOT NULL,
  line_text MEDIUMTEXT NOT NULL,
  order_index INT UNSIGNED NOT NULL,
  act VARCHAR(30) NULL,
  scene VARCHAR(30) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_lines_play_order (play_id, order_index),
  KEY idx_lines_play_character_order (play_id, character_id, order_index),
  KEY idx_lines_play_order (play_id, order_index),
  CONSTRAINT fk_lines_play
    FOREIGN KEY (play_id) REFERENCES plays(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_lines_character
    FOREIGN KEY (character_id) REFERENCES characters(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
