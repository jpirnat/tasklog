<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\SprintTasksModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class SprintTasksView
{
    public function __construct(
        private SprintTasksModel $model,
    ) {}

    /**
     * Get data for the sprint tasks page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'sprintTasks' => $this->model->sprintTasks,
            'sprints' => $this->model->sprints,
        ]]);
    }
}
