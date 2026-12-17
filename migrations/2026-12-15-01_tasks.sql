CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `project` VARCHAR(255) NOT NULL,
    `category` VARCHAR(255) NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `points_estimated` TINYINT UNSIGNED NOT NULL,
    `notes` TEXT NOT NULL,
    `date_added` DATE NOT NULL,
    `date_completed` DATE NULL,
    `date_rejected` DATE NULL,

    `created_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `sprints` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `begin` DATE NOT NULL,
    `end` DATE NOT NULL,
    `notes_before` TEXT NOT NULL,
    `notes_after` TEXT NOT NULL,

    `created_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `sprint_tasks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `sprint_id` INT UNSIGNED NOT NULL,
    `task_id` INT UNSIGNED NOT NULL,
    `points_estimated` TINYINT UNSIGNED NOT NULL,
    `points_earned` TINYINT UNSIGNED NOT NULL,
    `is_extra` BOOL NOT NULL,
    `date_completed` DATE NULL,
    `notes_before` TEXT NOT NULL,
    `notes_after` TEXT NOT NULL,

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
        ON UPDATE CASCADE,
    UNIQUE INDEX (`sprint_id`, `task_id`)
) ENGINE = InnoDB;
