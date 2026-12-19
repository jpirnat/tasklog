<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskProjectModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskProjectController
{
    public function __construct(
        private EditSprintTaskProjectModel $model,
    ) {}

    /**
     * Edit a sprint task's project.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $project = (string) ($data['project'] ?? '');

        $this->model->setData(
            $sprintTaskId,
            $project,
        );
    }
}
