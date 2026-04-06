INSERT INTO categories (id, slug, name, description)
VALUES
    (1, 'technology', 'Technology', 'Software engineering, tools, and trends'),
    (2, 'business', 'Business', 'Product strategy and management insights'),
    (3, 'devops', 'DevOps', 'Infrastructure, automation, and reliability'),
    (4, 'frontend', 'Frontend', 'UI architecture and browser-side engineering'),
    (5, 'backend', 'Backend', 'Server-side design and data systems')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    description = VALUES(description),
    updated_at = CURRENT_TIMESTAMP;
