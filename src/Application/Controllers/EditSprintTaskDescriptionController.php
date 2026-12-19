<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskDescriptionModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskDescriptionController
{
    public function __construct(
        private EditSprintTaskDescriptionModel $model,
    ) {}

    /**
     * Edit a sprint task's description.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $description = (string) ($data['description'] ?? '');

        $this->model->setData(
            $sprintTaskId,
            $description,
        );
    }
}
