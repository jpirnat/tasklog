<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintTaskCategoryModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintTaskCategoryController
{
    public function __construct(
        private EditSprintTaskCategoryModel $model,
    ) {}

    /**
     * Edit a sprint task's category.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintTaskId = (int) ($request->getAttribute('id') ?? 0);
        $category = (string) ($data['category'] ?? '');

        $this->model->setData(
            $sprintTaskId,
            $category,
        );
    }
}
