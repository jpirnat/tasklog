<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\DailyModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class DailyView
{
    public function __construct(
        private DailyModel $model,
    ) {}

    /**
     * Get data for the daily page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'entries' => $this->model->entries,
        ]]);
    }
}
