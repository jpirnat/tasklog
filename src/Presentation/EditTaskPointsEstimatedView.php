<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditTaskPointsEstimatedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditTaskPointsEstimatedView
{
    public function __construct(
        private EditTaskPointsEstimatedModel $model,
    ) {}

    /**
     * Edit a task's estimated points.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskEdited' => $this->model->taskEdited,
        ]]);
    }
}
