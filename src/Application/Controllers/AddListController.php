<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddListModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddListController
{
    public function __construct(
        private AddListModel $model,
    ) {}

    /**
     * Add a list.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $projectId = (int) ($data['projectId'] ?? 0);
        $name = (string) ($data['name'] ?? '');
        $category = (string) ($data['category'] ?? '');

        $this->model->setData(
            $projectId,
            $name,
            $category,
        );
    }
}
