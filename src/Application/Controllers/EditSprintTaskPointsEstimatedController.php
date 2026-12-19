<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskPointsEstimatedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskPointsEstimatedController
{
    public function __construct(
        private EditSprintTaskPointsEstimatedModel $model,
    ) {}

    /**
     * Edit a sprint task's estimated points.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $pointsEstimated = (int) ($data['pointsEstimated'] ?? 0);

        $this->model->setData(
            $sprintTaskId,
            $pointsEstimated,
        );
    }
}
