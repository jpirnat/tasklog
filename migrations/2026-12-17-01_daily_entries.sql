CREATE TABLE IF NOT EXISTS `daily_entries` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `date` DATE NOT NULL,
    `sprint_id` INT UNSIGNED NULL,
    `task_id` INT UNSIGNED NULL,
    `project` VARCHAR(255) NOT NULL,
    `category` VARCHAR(255) NOT NULL,
    `description` VARCHAR(255) NOT NULL,

    `created_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    FOREIGN KEY (`sprint_id`) REFERENCES `sprints` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;
