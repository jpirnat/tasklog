<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditSprintDatesModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditSprintDatesView
{
    public function __construct(
        private EditSprintDatesModel $model,
    ) {}

    /**
     * Edit a sprint's dates.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'sprintEdited' => $this->model->sprintEdited,
        ]]);
    }
}
