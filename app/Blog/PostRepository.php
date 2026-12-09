<?php

declare(strict_types=1);

namespace App\Blog;

use Wispr\Database\Connection;

final class PostRepository
{
    public function __construct(private readonly Connection $db)
    {
    }

    /**
     * Published posts, newest first. The query builder has no IS NOT NULL
     * predicate in v0.1, so drafts are filtered where the column name is
     * known: here, not in the controller.
     *
     * @return list<array{id: int, publicId: string, title: string, slug: string, body: string, publishedAt: string}>
     */
    public function published(): array
    {
        $rows = $this->db->table('posts')
            ->orderBy('published_at', \SortDirection::Descending)
            ->get();

        $posts = [];

        foreach ($rows as $row) {
            if ($row['published_at'] === null) {
                continue;
            }

            $posts[] = self::row($row);
        }

        return $posts;
    }

    /** @return array{id: int, publicId: string, title: string, slug: string, body: string, publishedAt: string}|null */
    public function findBySlug(string $slug): ?array
    {
        $row = $this->db->table('posts')
            ->where('slug', $slug)
            ->first();

        // A draft has no public page: no publication time means not found,
        // the same answer as a slug that never existed.
        if ($row === null || $row['published_at'] === null) {
            return null;
        }

        return self::row($row);
    }

    /**
     * The row is the table, snake_case and strings; the rest of the app speaks
     * the domain shape. Nothing above this class knows what a column is called.
     *
     * @param array<string, mixed> $row
     * @return array{id: int, publicId: string, title: string, slug: string, body: string, publishedAt: string}
     */
    private static function row(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'publicId' => (string) $row['public_id'],
            'title' => (string) $row['title'],
            'slug' => (string) $row['slug'],
            'body' => (string) $row['body'],
            'publishedAt' => (string) $row['published_at'],
        ];
    }
}
