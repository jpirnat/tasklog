<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskDateRejectedModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskDateRejectedController
{
    public function __construct(
        private EditTaskDateRejectedModel $model,
    ) {}

    /**
     * Edit a task's date rejected.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $dateRejected = (string) ($data['dateRejected'] ?? '');

        $this->model->setData(
            $taskId,
            $dateRejected,
        );
    }
}
