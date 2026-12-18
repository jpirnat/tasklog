<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddDailyEntryModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddDailyEntryController
{
    public function __construct(
        private AddDailyEntryModel $model,
    ) {}

    /**
     * Add a daily entry.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $date = (string) ($data['date'] ?? '');
        $project = (string) ($data['project'] ?? '');
        $category = (string) ($data['category'] ?? '');
        $description = (string) ($data['description'] ?? '');

        $this->model->setData(
            $date,
            $project,
            $category,
            $description,
        );
    }
}
