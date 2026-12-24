<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditDailyEntryProjectModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditDailyEntryProjectView
{
    public function __construct(
        private EditDailyEntryProjectModel $model,
    ) {}

    /**
     * Edit a daily entry's project.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'entryEdited' => $this->model->entryEdited,
        ]]);
    }
}
