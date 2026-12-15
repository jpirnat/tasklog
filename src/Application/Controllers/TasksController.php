<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\TasksModel;

final readonly class TasksController
{
    public function __construct(
        private TasksModel $model,
    ) {}

    /**
     * Set data for the tasks page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
