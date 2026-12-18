<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditDailyEntryDateModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditDailyEntryDateController
{
    public function __construct(
        private EditDailyEntryDateModel $model,
    ) {}

    /**
     * Edit a daily entry's date.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $entryId = (int) ($request->getAttribute('id') ?? 0);
        $date = (string) ($data['date'] ?? '');

        $this->model->setData(
            $entryId,
            $date,
        );
    }
}
