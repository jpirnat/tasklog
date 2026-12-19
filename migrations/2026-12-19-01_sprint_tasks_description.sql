ALTER TABLE `sprint_tasks`
ADD COLUMN `project` VARCHAR(255) NOT NULL AFTER `task_id`,
ADD COLUMN `category` VARCHAR(255) NOT NULL AFTER `project`,
ADD COLUMN `description` VARCHAR(255) NOT NULL AFTER `category`;


UPDATE
    `sprint_tasks` AS `st`
        INNER JOIN
    `tasks` AS `t`
        ON `st`.`task_id` = `t`.`id`
SET
    `st`.`project` = `t`.`project`,
    `st`.`category` = `t`.`category`,
    `st`.`description` = `t`.`description`
WHERE 1;
