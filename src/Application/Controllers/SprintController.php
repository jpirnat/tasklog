<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\SprintModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class SprintController
{
    public function __construct(
        private SprintModel $model,
    ) {}

    /**
     * Set data for the sprint page.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $sprintId = (int) ($request->getAttribute('id') ?? 0);

        $this->model->setData($sprintId);
    }
}
