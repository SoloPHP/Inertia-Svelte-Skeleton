<?php

declare(strict_types=1);

namespace App\Task;

use DateTimeImmutable;
use Solo\Repository\MappedRepository;
use Solo\Repository\Mapping;
use Solo\Repository\Type;

/**
 * The `tasks` table. MappedRepository gives the reads and writes; the subclass
 * names the mapping, so the container can inject a typed TaskRepository, and
 * adds what every write of a task needs: its timestamps.
 *
 * @extends MappedRepository<Task>
 */
final readonly class TaskRepository extends MappedRepository
{
    /** @return Mapping<Task> */
    public static function mapping(): Mapping
    {
        return new Mapping(
            table: 'tasks',
            columns: [
                'id' => Type::Integer,
                'title' => Type::String,
                'done' => Type::Boolean,
                'created_at' => Type::DateTime,
                'updated_at' => Type::DateTime,
            ],
            hydrate: self::hydrate(...),
        );
    }

    /** @param array<string, mixed> $row A row the column types above have already converted to PHP values */
    private static function hydrate(array $row): Task
    {
        /**
         * @var array{
         *     id: int,
         *     title: string,
         *     done: bool,
         *     created_at: DateTimeImmutable,
         *     updated_at: DateTimeImmutable,
         * } $row
         */
        return new Task(
            id: $row['id'],
            title: $row['title'],
            done: $row['done'],
            createdAt: $row['created_at'],
            updatedAt: $row['updated_at'],
        );
    }

    /** @param array<string, mixed> $fields */
    public function create(array $fields): Task
    {
        $now = new DateTimeImmutable();

        return $this->insertAndFetch($fields + ['created_at' => $now, 'updated_at' => $now]);
    }

    /** @param array<string, mixed> $changes Only the fields to change */
    public function change(Task $task, array $changes): Task
    {
        if ($changes === []) {
            return $task;
        }

        return $this->updateAndFetch($task->id, $changes + ['updated_at' => new DateTimeImmutable()]);
    }
}
