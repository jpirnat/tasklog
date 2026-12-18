<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\DailyModel;

final readonly class DailyController
{
    public function __construct(
        private DailyModel $model,
    ) {}

    /**
     * Set data for the daily page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
