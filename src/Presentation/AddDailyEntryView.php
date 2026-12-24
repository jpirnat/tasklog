<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddDailyEntryModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddDailyEntryView
{
    public function __construct(
        private AddDailyEntryModel $model,
    ) {}

    /**
     * Add a daily entry.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'entryAdded' => $this->model->entryAdded,
        ]]);
    }
}
