<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\BoardModel;

final readonly class BoardController
{
    public function __construct(
        private BoardModel $model,
    ) {}

    /**
     * Set data for the board page.
     */
    public function setData(): void
    {
        $this->model->setData();
    }
}
