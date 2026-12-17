<?php

declare(strict_types=1);

namespace App\Task;

use DateTimeImmutable;
use Solo\Repository\MappedRepository;
use Solo\Repository\Mapping;
use Solo\Repository\RecordNotFoundException;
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

    /** @return array{total: int, done: int} */
    public function stats(): array
    {
        /** @var array{total: int|numeric-string, done: int|numeric-string} $row */
        $row = $this->db->fetchOne(
            'SELECT COUNT(*) AS total, COUNT(CASE WHEN done THEN 1 END) AS done FROM tasks',
        );

        return ['total' => (int) $row['total'], 'done' => (int) $row['done']];
    }

    public function toggle(int $id): void
    {
        $this->db->transaction(function () use ($id): void {
            // Invert the current value in SQL so concurrent toggles cannot overwrite one another.
            $changed = $this->db->execute(
                'UPDATE tasks SET done = NOT done, updated_at = ? WHERE id = ?',
                [new DateTimeImmutable(), $id],
                [Type::DateTime, Type::Integer],
            );
            // As with change(), a row removed by an update trigger counts as missing.
            if ($changed === 0 || !$this->where(['id' => $id])->exists()) {
                throw new RecordNotFoundException('tasks', $id);
            }
        });
    }
}
