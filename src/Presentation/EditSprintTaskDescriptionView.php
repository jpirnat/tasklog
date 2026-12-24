<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintTaskDescriptionModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintTaskDescriptionView
{
    public function __construct(
        private EditSprintTaskDescriptionModel $model,
    ) {}

    /**
     * Edit a sprint task's description.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskEdited' => $this->model->sprintTaskEdited,
        ]]);
    }
}
