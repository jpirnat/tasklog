<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\SprintModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class SprintView
{
    public function __construct(
        private SprintModel $model,
    ) {}

    /**
     * Get data for the sprint page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,
            'sprint' => $this->model->sprint,
            'sprintTasks' => $this->model->sprintTasks,
        ]]);
    }
}
