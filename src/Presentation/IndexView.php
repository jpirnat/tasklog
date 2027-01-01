<?php
declare(strict_types=1);

namespace Jp\Tasklog\Presentation;

use Laminas\Diactoros\Response\HtmlResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class IndexView
{
    public function __construct(
        private RendererInterface $renderer,
    ) {}

    /**
     * Show the board page.
     */
    public function board(): ResponseInterface
    {
        $content = $this->renderer->render('html/board.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the daily page.
     */
    public function daily(): ResponseInterface
    {
        $content = $this->renderer->render('html/daily.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the error page.
     */
    public function error(): ResponseInterface
    {
        $content = $this->renderer->render('html/error.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the home page.
     */
    public function home(): ResponseInterface
    {
        $content = $this->renderer->render('html/home.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the login page.
     */
    public function login(): ResponseInterface
    {
        $content = $this->renderer->render('html/login.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the sprint page.
     */
    public function sprint(): ResponseInterface
    {
        $content = $this->renderer->render('html/sprint.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the sprints page.
     */
    public function sprints(): ResponseInterface
    {
        $content = $this->renderer->render('html/sprints.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the sprint tasks page.
     */
    public function sprintTasks(): ResponseInterface
    {
        $content = $this->renderer->render('html/sprint-tasks.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the tasks page.
     */
    public function tasks(): ResponseInterface
    {
        $content = $this->renderer->render('html/tasks.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the completed tasks page.
     */
    public function tasksCompleted(): ResponseInterface
    {
        $content = $this->renderer->render('html/tasks-completed.twig');

        return new HtmlResponse($content);
    }

    /**
     * Show the rejected tasks page.
     */
    public function tasksRejected(): ResponseInterface
    {
        $content = $this->renderer->render('html/tasks-rejected.twig');

        return new HtmlResponse($content);
    }
}
