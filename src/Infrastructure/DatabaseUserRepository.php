<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use Jp\Tasklog\Domain\Users\User;
use Jp\Tasklog\Domain\Users\UserId;
use Jp\Tasklog\Domain\Users\UserNotFoundException;
use Jp\Tasklog\Domain\Users\UserRepositoryInterface;
use PDO;

final readonly class DatabaseUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): User
    {
        return new User(
            new UserId($result['id']),
            $result['email_address'],
        );
    }

    /**
     * @inheritDoc
     */
    public function getById(UserId $userId): User
    {
        $stmt = $this->db->prepare(
            'SELECT
                `id`,
                `email_address`
            FROM `users`
            WHERE `id` = :user_id
            LIMIT 1'
        );
        $stmt->bindValue('user_id', $userId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new UserNotFoundException("No user exists with id $userId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * @inheritDoc
     */
    public function getByEmailAddress(string $emailAddress): User
    {
        $stmt = $this->db->prepare(
            'SELECT
                `id`,
                `email_address`
            FROM `users`
            WHERE `email_address` = :email_address
            LIMIT 1'
        );
        $stmt->bindValue('email_address', $emailAddress);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new UserNotFoundException("No user exists with email address $emailAddress.");
        }

        return $this->fromRecord($result);
    }
}
