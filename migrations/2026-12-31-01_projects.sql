CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `identifier` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `position_on_board` INT UNSIGNED NOT NULL,
    `is_active` BOOL NOT NULL DEFAULT 1,

    `created_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`)
) ENGINE = InnoDB;


INSERT INTO `projects` (
    `id`,
    `identifier`,
    `name`,
    `position_on_board`,
    `is_active`
) VALUES (
    1,
    'uncategorized',
    'Uncategorized',
    1,
    1
);


CREATE TABLE IF NOT EXISTS `lists` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `project_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `category` VARCHAR(255) NOT NULL,
    `position_in_project` INT UNSIGNED NOT NULL,
    `is_active` BOOL NOT NULL DEFAULT 1,


    `created_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB;


INSERT INTO `lists` (
    `id`,
    `project_id`,
    `name`,
    `category`,
    `position_in_project`,
    `is_active`
) VALUES (
    1,
    1,
    'Uncategorized',
    '',
    1,
    1
);


ALTER TABLE `tasks`
ADD COLUMN `list_id` INT UNSIGNED NULL AFTER `id`,
ADD FOREIGN KEY (`list_id`) REFERENCES `lists` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
ADD COLUMN `position_in_list` INT UNSIGNED NOT NULL AFTER `list_id`;


UPDATE `tasks` SET
    `list_id` = 1,
    `position_in_list` = `id`
WHERE 1;


ALTER TABLE `tasks`
CHANGE COLUMN `list_id` `list_id` INT UNSIGNED NOT NULL;
