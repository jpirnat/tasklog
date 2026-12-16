<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditTaskCategoryModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditTaskCategoryController
{
    public function __construct(
        private EditTaskCategoryModel $model,
    ) {}

    /**
     * Edit a task's category.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $taskId = (int) ($request->getAttribute('id') ?? 0);
        $category = (string) ($data['category'] ?? '');

        $this->model->setData(
            $taskId,
            $category,
        );
    }
}