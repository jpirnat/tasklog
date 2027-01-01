<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddProjectModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddProjectView
{
    public function __construct(
        private AddProjectModel $model,
    ) {}

    /**
     * Add a project.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'projectAdded' => $this->model->projectAdded,
        ]]);
    }
}
