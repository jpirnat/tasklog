ALTER TABLE `tasks`
CHANGE `notes` `notes_md` TEXT NOT NULL;


ALTER TABLE `sprints`
CHANGE `notes_before` `notes_before_md` TEXT NOT NULL,
CHANGE `notes_after` `notes_after_md` TEXT NOT NULL;


ALTER TABLE `sprint_tasks`
CHANGE `notes_before` `notes_before_md` TEXT NOT NULL,
CHANGE `notes_after` `notes_after_md` TEXT NOT NULL;
