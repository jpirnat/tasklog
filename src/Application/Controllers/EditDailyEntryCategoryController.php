<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditDailyEntryCategoryModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditDailyEntryCategoryController
{
    public function __construct(
        private EditDailyEntryCategoryModel $model,
    ) {}

    /**
     * Edit a daily entry's category.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $entryId = (int) ($request->getAttribute('id') ?? 0);
        $category = (string) ($data['category'] ?? '');

        $this->model->setData(
            $entryId,
            $category,
        );
    }
}
