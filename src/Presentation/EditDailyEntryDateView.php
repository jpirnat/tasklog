<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditDailyEntryDateModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditDailyEntryDateView
{
    public function __construct(
        private EditDailyEntryDateModel $model,
    ) {}

    /**
     * Edit a daily entry's date.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'entryEdited' => $this->model->entryEdited,
        ]]);
    }
}
