<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Controllers;

use Jp\Tasklog\Application\CookieNames;
use Jp\Tasklog\Application\Models\LogoutModel;
use Psr\Http\Message\ServerRequestInterface;

final readonly class LogoutController
{
    public function __construct(
        private LogoutModel $model,
    ) {}

    public function setData(ServerRequestInterface $request): void
    {
        $selector = (string) ($request->getCookieParams()[CookieNames::LOGIN_SELECTOR] ?? '');
        $token = (string) ($request->getCookieParams()[CookieNames::LOGIN_TOKEN] ?? '');

        $this->model->setData($selector, $token);
    }
}
