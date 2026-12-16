<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\Models\EditSprintDatesModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class EditSprintDatesController
{
    public function __construct(
        private EditSprintDatesModel $model,
    ) {}

    /**
     * Edit a sprint's dates.
     */
    public function setData(ServerRequestInterface $request): void
    {
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        $sprintId = (int) ($request->getAttribute('id') ?? 0);
        $begin = (string) ($data['begin'] ?? '');
        $end = (string) ($data['end'] ?? '');

        $this->model->setData(
            $sprintId,
            $begin,
            $end,
        );
    }
}
