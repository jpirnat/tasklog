<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditDailyEntryDescriptionModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditDailyEntryDescriptionController
{
    public function __construct(
        private EditDailyEntryDescriptionModel $model,
    ) {}

    /**
     * Edit a daily entry's description.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $entryId = (int) ($request->getAttribute('id') ?? 0);
        $description = (string) ($data['description'] ?? '');

        $this->model->setData(
            $entryId,
            $description,
        );
    }
}
