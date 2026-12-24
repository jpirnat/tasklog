<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\TasksRejectedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class TasksRejectedView
{
    public function __construct(
        private TasksRejectedModel $model,
    ) {}

    /**
     * Get data for the rejected tasks page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'tasks' => $this->model->tasks,
        ]]);
    }
}
