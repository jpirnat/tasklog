<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\DailyEntries;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\SprintTasks\SprintTask;
use Jp\Tasklog\Domain\Tasks\Task;
use Jp\Tasklog\Domain\Tasks\TaskId;
use function mb_substr;
use function mb_trim;

final class DailyEntry
{
    private(set) readonly DailyEntryId $id;
    public DateTimeImmutable $date;
    public ?SprintId $sprintId;
    public ?TaskId $taskId;

    public string $project {
        set(string $project) => mb_substr(mb_trim($project), 0, 255);
    }

    public string $category {
        set(string $category) => mb_substr(mb_trim($category), 0, 255);
    }

    public string $description {
        set(string $description) => mb_substr(mb_trim($description), 0, 255);
    }

    public function __construct(
        DailyEntryId $id,
        DateTimeImmutable $date,
        ?SprintId $sprintId,
        ?TaskId $taskId,
        string $project,
        string $category,
        string $description,
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->sprintId = $sprintId;
        $this->taskId = $taskId;
        $this->project = $project;
        $this->category = $category;
        $this->description = $description;
    }

    public static function createFromTask(DateTimeImmutable $date, Task $task): self
    {
        return new self(
            new DailyEntryId(),
            $date,
            null,
            $task->id,
            $task->project,
            $task->category,
            $task->description,
        );
    }

    public static function createFromSprintTask(DateTimeImmutable $date, SprintTask $sprintTask): self
    {
        return new self(
            new DailyEntryId(),
            $date,
            $sprintTask->sprintId,
            $sprintTask->taskId,
            $sprintTask->project,
            $sprintTask->category,
            $sprintTask->description,
        );
    }
}
