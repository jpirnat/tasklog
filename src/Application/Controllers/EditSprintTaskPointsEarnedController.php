<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskPointsEarnedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskPointsEarnedController
{
    public function __construct(
        private EditSprintTaskPointsEarnedModel $model,
    ) {}

    /**
     * Edit a sprint task's earned points.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $pointsEarned = (int) ($data['pointsEarned'] ?? 0);

        $this->model->setData(
            $sprintTaskId,
            $pointsEarned,
        );
    }
}
