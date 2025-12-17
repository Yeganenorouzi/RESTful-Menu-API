CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    parent_id INT NULL,
    CONSTRAINT fk_parent FOREIGN KEY (parent_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

INSERT INTO menu_items (id, name, parent_id) VALUES
  (1, 'Books', NULL),
  (2, 'Novels', 1),
  (3, 'Scientific', 1),
  (4, 'Files', NULL),
  (5, 'Audio', 4)
ON DUPLICATE KEY UPDATE name = VALUES(name), parent_id = VALUES(parent_id);


