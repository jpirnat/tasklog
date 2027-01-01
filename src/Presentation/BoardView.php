<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\BoardModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BoardView
{
    public function __construct(
        private BoardModel $model,
    ) {}

    /**
     * Get data for the board page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'projects' => $this->model->projects,
        ]]);
    }
}
