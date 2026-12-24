<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditTaskNotesModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditTaskNotesView
{
    public function __construct(
        private EditTaskNotesModel $model,
    ) {}

    /**
     * Edit a task's notes.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskEdited' => $this->model->taskEdited,
        ]]);
    }
}
