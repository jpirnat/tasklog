<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\SprintTasksModel;

final readonly class SprintTasksController
{
    public function __construct(
        private SprintTasksModel $model,
    ) {}

    /**
     * Set data for the sprint tasks page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
