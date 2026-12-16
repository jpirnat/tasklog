<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskPointsEstimatedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskPointsEstimatedController
{
    public function __construct(
        private EditTaskPointsEstimatedModel $model,
    ) {}

    /**
     * Edit a task's estimated points.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $pointsEstimated = (int) ($data['pointsEstimated'] ?? 0);

        $this->model->setData(
            $taskId,
            $pointsEstimated,
        );
    }
}