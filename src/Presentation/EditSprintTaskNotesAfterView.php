<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintTaskNotesAfterModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintTaskNotesAfterView
{
    public function __construct(
        private EditSprintTaskNotesAfterModel $model,
    ) {}

    /**
     * Edit a sprint task's (after) notes.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskEdited' => $this->model->sprintTaskEdited,
        ]]);
    }
}
