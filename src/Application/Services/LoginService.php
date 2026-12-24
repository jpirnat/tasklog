<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Services;

use DateTimeImmutable;
use Jp\Tasklog\Application\SessionVariables;
use Jp\Tasklog\Domain\Logins\IncorrectLoginTokenException;
use Jp\Tasklog\Domain\Logins\IncorrectPasswordException;
use Jp\Tasklog\Domain\Logins\InvalidEmailAddressException;
use Jp\Tasklog\Domain\Logins\InvalidLoginSelectorException;
use Jp\Tasklog\Domain\Logins\LoginPasswordAuthenticator;
use Jp\Tasklog\Domain\Logins\LoginTokenAuthenticator;
use Jp\Tasklog\Domain\LoginTokens\LoginToken;
use Jp\Tasklog\Domain\LoginTokens\LoginTokenGenerator;
use Jp\Tasklog\Domain\LoginTokens\LoginTokenRepositoryInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final readonly class LoginService
{
    public function __construct(
        private LoginPasswordAuthenticator $loginPasswordAuthenticator,
        private SessionInterface $session,
        private LoginTokenGenerator $loginTokenGenerator,
        private LoginTokenAuthenticator $loginTokenAuthenticator,
        private LoginTokenRepositoryInterface $loginTokenRepository,
    ) {}

    /**
     * Login a user via their email address and password.
     *
     * @throws InvalidEmailAddressException if $emailAddress is invalid.
     * @throws IncorrectPasswordException if $password is invalid.
     */
    public function loginViaPassword(
        string $emailAddress,
        string $password,
    ): LoginToken {
        $userId = $this->loginPasswordAuthenticator->authenticate(
            $emailAddress,
            $password,
        );

        // Log the user in.
        $this->session->migrate(true);
        $this->session->set(SessionVariables::USER_ID, $userId->value);

        // Create a login token for the user.
        return $this->loginTokenGenerator->generateFor($userId);
    }

    /**
     * Login a user via their login token.
     *
     * @throws InvalidLoginSelectorException if $selector is invalid.
     * @throws IncorrectLoginTokenException if $token is invalid.
     */
    public function loginViaToken(
        string $selector,
        string $token,
    ): LoginToken {
        $loginToken = $this->loginTokenAuthenticator->authenticate(
            $selector,
            $token,
        );

        // Log the user in.
        $this->session->migrate(true);
        $this->session->set(SessionVariables::USER_ID, $loginToken->userId->value);

        // Extend the login token's expiration date.
        $loginToken->expires = new DateTimeImmutable('+1 week');
        $this->loginTokenRepository->save($loginToken);

        return $loginToken;
    }
}
