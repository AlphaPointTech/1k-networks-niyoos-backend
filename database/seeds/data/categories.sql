INSERT INTO `categories` (`id`, `name`) VALUES
('1', 'Non Food'),
('2', 'Food'),
('3', 'Health'),
('4', 'Sports'),
('5', 'Default')
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`), `name` = VALUES(`name`);
