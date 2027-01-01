<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Lists;

interface ListRepositoryInterface
{
    /**
     * Get a list by its id.
     *
     * @throws ListNotFoundException if no list exists with this id.
     */
    public function getById(ListId $listId): TaskList;

    /**
     * Get lists for the board page.
     *
     * @return TaskList[] Indexed by id. Ordered by project id, then position in project.
     */
    public function getForBoard(): array;

    /**
     * Get all lists.
     *
     * @return TaskList[] Indexed by id. Ordered by project id, then position in project.
     */
    public function getAll(): array;

    /**
     * Save a list.
     */
    public function save(TaskList $list): void;
}
