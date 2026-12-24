<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintNotesAfterModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintNotesAfterView
{
    public function __construct(
        private EditSprintNotesAfterModel $model,
    ) {}

    /**
     * Edit a sprint's (after) notes.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintEdited' => $this->model->sprintEdited,
        ]]);
    }
}
