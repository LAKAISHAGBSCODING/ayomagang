<?php

namespace App\Services;

use Illuminate\Database\Migrations\Migrator;

class PembaruanService
{
    public function __construct(private Migrator $migrator) {}

    /**
     * Migration yang filenya sudah ada, tetapi belum dijalankan di database.
     *
     * @return array<int, string>
     */
    public function migrasiTertunda(): array
    {
        $file = array_keys($this->migrator->getMigrationFiles(database_path('migrations')));

        return array_values(array_diff($file, $this->migrator->getRepository()->getRan()));
    }
}
