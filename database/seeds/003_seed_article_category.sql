INSERT INTO article_category (article_id, category_id)
VALUES
    (1, 1), (1, 5),
    (2, 5), (2, 3),
    (3, 1), (3, 4),
    (4, 5), (4, 2),
    (5, 2), (5, 3),
    (6, 1), (6, 2),
    (7, 2), (7, 5),
    (8, 1), (8, 5),
    (9, 3), (9, 2),
    (10, 5), (10, 1),
    (11, 5), (11, 2),
    (12, 1), (12, 3),
    (13, 3), (13, 5),
    (14, 5), (14, 3),
    (15, 4), (15, 1), (15, 2)
ON DUPLICATE KEY UPDATE
    updated_at = CURRENT_TIMESTAMP;
