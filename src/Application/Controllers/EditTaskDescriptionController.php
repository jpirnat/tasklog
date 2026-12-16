<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskDescriptionModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskDescriptionController
{
    public function __construct(
        private EditTaskDescriptionModel $model,
    ) {}

    /**
     * Edit a task's description.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $description = (string) ($data['description'] ?? '');

        $this->model->setData(
            $taskId,
            $description,
        );
    }
}