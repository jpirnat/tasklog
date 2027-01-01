<?php
/** @noinspection PhpFullyQualifiedNameUsageInspection */
declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function(ContainerConfigurator $configurator) {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->public()
        ->bind('string $environment', '%env(ENVIRONMENT)%')
    ;

    // Main database connection.
    $services->set(PDO::class)
        ->class(PDO::class)
        ->args([
            "mysql:host=%env(DB_HOST)%;port=%env(DB_PORT)%;dbname=%env(DB_NAME)%;charset=utf8mb4",
            '%env(DB_USER)%',
            '%env(DB_PASS)%',
            [
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ],
        ])
    ;

    // Import almost everything.
    $services->load('Jp\\Tasklog\\Application\\', '../src/Application');
    $services->load('Jp\\Tasklog\\Infrastructure\\', '../src/Infrastructure');
    $services->load('Jp\\Tasklog\\Presentation\\', '../src/Presentation');

    // Domain services.
    $services->set(\Jp\Tasklog\Domain\Logins\LoginPasswordAuthenticator::class);
    $services->set(\Jp\Tasklog\Domain\Logins\LoginTokenAuthenticator::class);
    $services->set(\Jp\Tasklog\Domain\LoginTokens\LoginTokenGenerator::class);

    // Templating
    $services->set(\Twig\Loader\FilesystemLoader::class)
        ->arg('$paths', [__DIR__ . '/../templates'])
    ;
    $services->alias(
        \Twig\Loader\LoaderInterface::class,
        \Twig\Loader\FilesystemLoader::class,
    );
    $services->set(\Twig\Environment::class)
        ->arg('$options', [
            'cache' => __DIR__ . '/../templates/cache',
            'auto_reload' => true,
        ])
    ;
    $services->alias(
        \Jp\Tasklog\Presentation\RendererInterface::class,
        \Jp\Tasklog\Infrastructure\TwigRenderer::class,
    );

    // Session
    $services->alias(
        \Symfony\Component\HttpFoundation\Session\Storage\SessionStorageInterface::class,
        \Symfony\Component\HttpFoundation\Session\Storage\NativeSessionStorage::class,
    );
    $services->set(\Symfony\Component\HttpFoundation\Session\Storage\NativeSessionStorage::class)
        ->arg('$options', [
            'cookie_lifetime' => 60 * 60, // 1 hour
        ])
    ;
    $services->set(\Symfony\Component\HttpFoundation\Session\Attribute\AttributeBag::class);
    $services->alias(
        \Symfony\Component\HttpFoundation\Session\Attribute\AttributeBagInterface::class,
        \Symfony\Component\HttpFoundation\Session\Attribute\AttributeBag::class,
    );

    $services->set(\Symfony\Component\HttpFoundation\Session\Flash\FlashBag::class);
    $services->alias(
        \Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface::class,
        \Symfony\Component\HttpFoundation\Session\Flash\FlashBag::class,
    );

    $services->set(\Symfony\Component\HttpFoundation\Session\Session::class);
    $services->alias(
        \Symfony\Component\HttpFoundation\Session\SessionInterface::class,
        \Symfony\Component\HttpFoundation\Session\Session::class,
    );

    // Interfaces
    $services->alias(
        \Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseDailyEntryRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Lists\ListRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseListRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\LoginTokens\LoginTokenRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseLoginTokenRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Users\PasswordHashRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabasePasswordHashRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Projects\ProjectRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseProjectRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseSprintRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseSprintTaskRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\SprintVelocities\SprintVelocityRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseSprintVelocityRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseTaskRepository::class
    );
    $services->alias(
        \Jp\Tasklog\Domain\Users\UserRepositoryInterface::class,
        \Jp\Tasklog\Infrastructure\DatabaseUserRepository::class
    );
};
