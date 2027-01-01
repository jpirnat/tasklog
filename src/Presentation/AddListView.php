<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Jp\Tasklog\Application\Models\AddListModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class AddListView
{
    public function __construct(
        private AddListModel $model,
    ) {}

    /**
     * Add a list.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'message' => $this->model->message,
            'listAdded' => $this->model->listAdded,
        ]]);
    }
}
