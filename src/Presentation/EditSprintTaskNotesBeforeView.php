<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintTaskNotesBeforeModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintTaskNotesBeforeView
{
    public function __construct(
        private EditSprintTaskNotesBeforeModel $model,
    ) {}

    /**
     * Edit a sprint task's (before) notes.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskEdited' => $this->model->sprintTaskEdited,
        ]]);
    }
}
