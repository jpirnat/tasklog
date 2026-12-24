<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\TasksCompletedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class TasksCompletedView
{
    public function __construct(
        private TasksCompletedModel $model,
    ) {}

    /**
     * Get data for the completed tasks page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'tasks' => $this->model->tasks,
        ]]);
    }
}
