<?php

declare(strict_types=1);

use Wispr\Database\Connection;
use Wispr\Database\Table;

return [
    'up' => static function (Connection $db): void {
        $db->schema()->create('posts', static function (Table $table): void {
            $table->id();
            // The public identifier is a UUID: URLs and API clients keep a
            // stable handle even if ids are resequenced later.
            $table->uuid('public_id');
            $table->string('title');
            $table->string('slug');
            $table->text('body');
            // Nullable on purpose: a post without a publication time is a
            // draft, and the repository only lists rows that have one.
            $table->timestamp('published_at')->nullable();

            $table->unique('public_id');
            $table->unique('slug');
        });
    },
    'down' => static function (Connection $db): void {
        $db->schema()->dropIfExists('posts');
    },
];
