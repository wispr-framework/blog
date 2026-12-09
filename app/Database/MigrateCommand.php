<?php

declare(strict_types=1);

namespace App\Database;

use Wispr\Console\Args;
use Wispr\Console\Command;
use Wispr\Console\Output;
use Wispr\Database\Migrator;
use Wispr\Map\ConsoleCommand;

/**
 * The package ships a migrator, not a command: running migrations is an
 * application decision, and each app names the verb it wants.
 */
final class MigrateCommand implements Command
{
    public function __construct(private readonly Migrator $migrator)
    {
    }

    #[ConsoleCommand(name: 'db:migrate', description: 'Apply the pending migrations')]
    public function run(Args $args, Output $output): int
    {
        $pending = $this->migrator->pending();

        if ($pending === []) {
            $output->note('nothing to migrate');

            return 0;
        }

        foreach ($this->migrator->migrate() as $name) {
            $output->line("applied {$name}");
        }

        return 0;
    }
}
