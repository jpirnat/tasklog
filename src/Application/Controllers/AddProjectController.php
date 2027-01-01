<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\AddProjectModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class AddProjectController
{
    public function __construct(
        private AddProjectModel $model,
    ) {}

    /**
     * Add a project.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $identifier = (string) ($data['identifier'] ?? '');
        $name = (string) ($data['name'] ?? '');

        $this->model->setData(
            $identifier,
            $name,
        );
    }
}
