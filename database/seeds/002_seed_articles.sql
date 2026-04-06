INSERT INTO articles (id, slug, title, description, content, image_path, published_at, views_count)
VALUES
    (1, 'php-81-best-practices', 'PHP 8.1 Best Practices', 'Core coding practices for modern PHP projects', 'Detailed guide on strict types, architecture boundaries, and maintainability.', '/images/php81.jpg', '2026-01-10 10:00:00', 230),
    (2, 'mysql-indexing-guide', 'MySQL Indexing Guide', 'How to design indexes for list pages', 'Practical indexing patterns for sorting and filtering large datasets.', '/images/mysql-index.jpg', '2026-01-11 10:00:00', 180),
    (3, 'smarty-template-patterns', 'Smarty Template Patterns', 'Reusable SSR template composition patterns', 'Block inheritance, escaping strategy, and template folder conventions.', '/images/smarty.jpg', '2026-01-12 10:00:00', 145),
    (4, 'repository-pattern-in-php', 'Repository Pattern in PHP', 'Read-model focused repositories', 'How to keep query logic out of controllers and centralize data access.', '/images/repository.jpg', '2026-01-13 10:00:00', 210),
    (5, 'seed-data-strategies', 'Seed Data Strategies', 'Deterministic fixture generation approaches', 'Building idempotent and realistic seed datasets for local development.', '/images/seed.jpg', '2026-01-14 10:00:00', 170),
    (6, 'pagination-at-scale', 'Pagination at Scale', 'Efficient pagination techniques', 'Offset pagination tradeoffs and alternatives for high-volume feeds.', '/images/pagination.jpg', '2026-01-15 10:00:00', 132),
    (7, 'sorting-by-popularity', 'Sorting by Popularity', 'Using counters and ranking in SQL', 'Implementing views-based sorting with proper indexing and caching.', '/images/popularity.jpg', '2026-01-16 10:00:00', 199),
    (8, 'clean-php-architecture', 'Clean PHP Architecture', 'Layered architecture for non-framework apps', 'Boundaries between bootstrap, service, repository, and presentation layers.', '/images/architecture.jpg', '2026-01-17 10:00:00', 251),
    (9, 'docker-for-php-dev', 'Docker for PHP Dev', 'Local environment reproducibility', 'Compose-based dev setup for PHP, web server, and MySQL services.', '/images/docker.jpg', '2026-01-18 10:00:00', 164),
    (10, 'sql-joins-explained', 'SQL Joins Explained', 'Understanding join cardinality', 'Inner, left, and derived joins for content systems with many-to-many data.', '/images/joins.jpg', '2026-01-19 10:00:00', 142),
    (11, 'content-modeling-for-blogs', 'Content Modeling for Blogs', 'Schema design for articles and categories', 'Choosing table shapes and constraints for publishing workflows.', '/images/content-model.jpg', '2026-01-20 10:00:00', 186),
    (12, 'php-cli-tools', 'PHP CLI Tools', 'Building reliable command-line scripts', 'Exit codes, transaction boundaries, and logging patterns for automation scripts.', '/images/cli.jpg', '2026-01-21 10:00:00', 128),
    (13, 'schema-migration-checklist', 'Schema Migration Checklist', 'Safe migration rollout sequence', 'Pre-checks, rollback plans, and idempotent SQL strategy.', '/images/migration.jpg', '2026-01-22 10:00:00', 117),
    (14, 'query-performance-basics', 'Query Performance Basics', 'Diagnosing slow database reads', 'Explain plans and benchmark loops for predictable query latency.', '/images/performance.jpg', '2026-01-23 10:00:00', 136),
    (15, 'building-blog-homepage', 'Building a Blog Homepage', 'How to aggregate category cards and latest posts', 'Query composition for grouped category blocks with recent article previews.', '/images/homepage.jpg', '2026-01-24 10:00:00', 173)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    content = VALUES(content),
    image_path = VALUES(image_path),
    published_at = VALUES(published_at),
    views_count = VALUES(views_count),
    updated_at = CURRENT_TIMESTAMP;
