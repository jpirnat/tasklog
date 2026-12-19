<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskExtraModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskExtraController
{
    public function __construct(
        private EditSprintTaskExtraModel $model,
    ) {}

    /**
     * Edit a sprint task's extra status.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $isExtra = (bool) ($data['isExtra'] ?? false);

        $this->model->setData(
            $sprintTaskId,
            $isExtra,
        );
    }
}
