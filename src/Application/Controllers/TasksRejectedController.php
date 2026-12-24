<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\TasksRejectedModel;

final readonly class TasksRejectedController
{
    public function __construct(
        private TasksRejectedModel $model,
    ) {}

    /**
     * Set data for the rejected tasks page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
