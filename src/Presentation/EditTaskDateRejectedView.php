<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditTaskDateRejectedModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditTaskDateRejectedView
{
    public function __construct(
        private EditTaskDateRejectedModel $model,
    ) {}

    /**
     * Edit a task's date rejected.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'taskEdited' => $this->model->taskEdited,
        ]]);
    }
}
