<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditTaskDateCompletedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditTaskDateCompletedView
{
    public function __construct(
        private EditTaskDateCompletedModel $model,
    ) {}

    /**
     * Edit a task's date completed.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskEdited' => $this->model->taskEdited,
        ]]);
    }
}
