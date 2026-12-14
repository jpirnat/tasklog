<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Middleware;

final readonly class MiddlewareGroups
{
    /**
     * The default middleware group to use for html routes that don't require
     * the user to be logged in.
     *
     * @var string[]
     */
    public const array HTML = [
        SessionMiddleware::class,
        HtmlErrorMiddleware::class,
    ];

    /**
     * The default middleware group to use for json routes that don't require
     * the user to be logged in.
     *
     * @var string[]
     */
    public const array JSON = [
        SessionMiddleware::class,
        JsonErrorMiddleware::class,
    ];

    /**
     * The default middleware group to use for html routes that do require the
     * user to be logged in.
     *
     * @var string[]
     */
    public const array REQUIRE_LOGIN_HTML = [
        SessionMiddleware::class,
        HtmlErrorMiddleware::class,
        LoginMiddleware::class,
        RequireLoginHtmlMiddleware::class,
    ];

    /**
     * The default middleware group to use for json routes that do require the
     * user to be logged in.
     *
     * @var string[]
     */
    public const array REQUIRE_LOGIN_JSON = [
        SessionMiddleware::class,
        JsonErrorMiddleware::class,
        LoginMiddleware::class,
        RequireLoginJsonMiddleware::class,
    ];

    /**
     * The /error page should use this empty group to minimize the risk of an
     * infinite redirect loop.
     *
     * @var string[]
     */
    public const array ERROR = [];
}
