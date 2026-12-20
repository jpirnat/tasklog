<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\TasksModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class TasksView
{
    public function __construct(
        private TasksModel $model,
    ) {}

    /**
     * Get data for the tasks page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'tasks' => $this->model->tasks,
            'sprints' => $this->model->sprints,
        ]]);
    }
}
