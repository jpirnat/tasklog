<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\SprintsModel;

final readonly class SprintsController
{
    public function __construct(
        private SprintsModel $model,
    ) {}

    /**
     * Set data for the sprints page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
