<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Middleware;

use DateTimeImmutable;
use DateTimeInterface;
use Dflydev\FigCookies\FigResponseCookies;
use Dflydev\FigCookies\SetCookie;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final readonly class SessionMiddleware
{
    public function __construct(
        private SessionInterface $session,
    ) {}

    /**
     * Start the session.
     */
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler,
    ): ResponseInterface {
        $this->session->start();

        $response = $handler->handle($request);

        $expires = new DateTimeImmutable('+1 hour')->format(DateTimeInterface::COOKIE);

        $setCookie = SetCookie::create($this->session->getName())
            ->withValue($this->session->getId())
            ->withPath('/')
            ->withExpires($expires)
            ->withSecure(false)
            ->withHttpOnly();
        return FigResponseCookies::set($response, $setCookie);
    }
}
