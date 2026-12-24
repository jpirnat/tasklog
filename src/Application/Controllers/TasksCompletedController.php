<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\TasksCompletedModel;

final readonly class TasksCompletedController
{
    public function __construct(
        private TasksCompletedModel $model,
    ) {}

    /**
     * Set data for the completed tasks page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
