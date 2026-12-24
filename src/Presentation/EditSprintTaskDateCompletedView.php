<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintTaskDateCompletedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintTaskDateCompletedView
{
    public function __construct(
        private EditSprintTaskDateCompletedModel $model,
    ) {}

    /**
     * Edit a sprint task's date completed.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskEdited' => $this->model->sprintTaskEdited,
        ]]);
    }
}
