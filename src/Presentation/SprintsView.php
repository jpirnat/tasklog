<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\SprintsModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class SprintsView
{
    public function __construct(
        private SprintsModel $model,
    ) {}

    /**
     * Get data for the sprints page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'sprints' => $this->model->sprints,
            'defaultBegin' => $this->model->defaultBegin,
            'defaultEnd' => $this->model->defaultEnd,
        ]]);
    }
}
