<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintTaskPointsEarnedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintTaskPointsEarnedView
{
    public function __construct(
        private EditSprintTaskPointsEarnedModel $model,
    ) {}

    /**
     * Edit a sprint task's earned points.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintTaskEdited' => $this->model->sprintTaskEdited,
        ]]);
    }
}
