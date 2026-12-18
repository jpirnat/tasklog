<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditDailyEntryProjectModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditDailyEntryProjectController
{
    public function __construct(
        private EditDailyEntryProjectModel $model,
    ) {}

    /**
     * Edit a daily entry's project.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $entryId = (int) ($request->getAttribute('id') ?? 0);
        $project = (string) ($data['project'] ?? '');

        $this->model->setData(
            $entryId,
            $project,
        );
    }
}
