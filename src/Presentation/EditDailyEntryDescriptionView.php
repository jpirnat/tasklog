<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditDailyEntryDescriptionModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditDailyEntryDescriptionView
{
    public function __construct(
        private EditDailyEntryDescriptionModel $model,
    ) {}

    /**
     * Edit a daily entry's description.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'entryEdited' => $this->model->entryEdited,
        ]]);
    }
}
