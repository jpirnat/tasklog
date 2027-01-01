<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddTaskModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddTaskController
{
    public function __construct(
        private AddTaskModel $model,
    ) {}

    /**
     * Add a task.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $listId = (int) ($data['listId'] ?? 0);
        $project = (string) ($data['project'] ?? '');
        $category = (string) ($data['category'] ?? '');
        $description = (string) ($data['description'] ?? '');
        $pointsEstimated = (int) ($data['pointsEstimated'] ?? 0);
        $notes = (string) ($data['notes'] ?? '');

        $this->model->setData(
            $listId,
            $project,
            $category,
            $description,
            $pointsEstimated,
            $notes,
        );
    }
}
