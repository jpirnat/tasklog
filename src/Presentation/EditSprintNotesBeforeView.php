<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintNotesBeforeModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintNotesBeforeView
{
    public function __construct(
        private EditSprintNotesBeforeModel $model,
    ) {}

    /**
     * Edit a sprint's (before) notes.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintEdited' => $this->model->sprintEdited,
        ]]);
    }
}
