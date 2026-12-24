<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditTaskDescriptionModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditTaskDescriptionView
{
    public function __construct(
        private EditTaskDescriptionModel $model,
    ) {}

    /**
     * Edit a task's description.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskEdited' => $this->model->taskEdited,
        ]]);
    }
}
