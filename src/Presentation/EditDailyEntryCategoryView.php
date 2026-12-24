<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\EditDailyEntryCategoryModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class EditDailyEntryCategoryView
{
    public function __construct(
        private EditDailyEntryCategoryModel $model,
    ) {}

    /**
     * Edit a daily entry's category.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'entryEdited' => $this->model->entryEdited,
        ]]);
    }
}
