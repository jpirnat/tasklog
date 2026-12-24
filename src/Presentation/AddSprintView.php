<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddSprintModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddSprintView
{
    public function __construct(
        private AddSprintModel $model,
    ) {}

    /**
     * Add a sprint.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintAdded' => $this->model->sprintAdded,
        ]]);
    }
}
