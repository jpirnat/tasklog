<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddTaskModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddTaskView
{
    public function __construct(
        private AddTaskModel $model,
    ) {}

    /**
     * Add a task.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskAdded' => $this->model->taskAdded,
        ]]);
    }
}
