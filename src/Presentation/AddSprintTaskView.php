<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddSprintTaskModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddSprintTaskView
{
    public function __construct(
        private AddSprintTaskModel $model,
    ) {}

    /**
     * Add a sprint task.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskAdded' => $this->model->sprintTaskAdded,
        ]]);
    }
}
