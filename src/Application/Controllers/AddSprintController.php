<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddSprintModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddSprintController
{
    public function __construct(
        private AddSprintModel $model,
    ) {}

    /**
     * Add a sprint.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $begin = (string) ($data['begin'] ?? '');
        $end = (string) ($data['end'] ?? '');
        $notesBefore = (string) ($data['notesBefore'] ?? '');

        $this->model->setData(
            $begin,
            $end,
            $notesBefore,
        );
    }
}
