<?php

declare(strict_types=1);

use Wispr\Database\Connection;

/**
 * Three posts, in their own migration so the schema stays a schema.
 *
 * Idempotent: rerunning it against a populated table does nothing, which is
 * what makes `db:migrate` safe to call at every development boot.
 */
return [
    'up' => static function (Connection $db): void {
        if ($db->table('posts')->count() > 0) {
            return;
        }

        $db->table('posts')->insertMany([
            [
                'public_id' => '6f1a2b3c-4d5e-4f60-8a71-9b2c3d4e5f60',
                'title' => 'A small kernel, on purpose',
                'slug' => 'a-small-kernel-on-purpose',
                'body' => 'Wispr keeps the request path readable: a front controller, a map, and a handler. Everything else is a package you choose.',
                'published_at' => '2026-11-20T09:00:00+00:00',
            ],
            [
                'public_id' => '7a2b3c4d-5e6f-4071-9b82-0c3d4e5f6a71',
                'title' => 'The map is the contract',
                'slug' => 'the-map-is-the-contract',
                'body' => 'app.map.php is generated, committed and reviewed. It says which routes exist and what each handler receives, without a scan at request time.',
                'published_at' => '2026-12-01T10:30:00+00:00',
            ],
            [
                'public_id' => '8b3c4d5e-6f70-4182-ac93-1d4e5f6a7b82',
                'title' => 'Migrations are files, not classes',
                'slug' => 'migrations-are-files-not-classes',
                'body' => 'A migration returns two closures. Its order is its filename, so there is no naming convention to disagree with the directory listing.',
                'published_at' => '2026-12-06T14:00:00+00:00',
            ],
        ]);
    },
    'down' => static function (Connection $db): void {
        $db->table('posts')->delete();
    },
];
