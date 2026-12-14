<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use Jp\Tasklog\Presentation\RendererInterface;
use Twig\Environment;

final readonly class TwigRenderer implements RendererInterface
{
    public function __construct(
        private Environment $twig,
    ) {}

    /**
     * Render the template with this data.
     */
    public function render(string $template, array $data = []): string
    {
        /** @noinspection PhpUnhandledExceptionInspection */
        return $this->twig->render($template, $data);
    }
}
