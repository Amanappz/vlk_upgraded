<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExportUsersSeeder extends Command
{
    protected $signature = 'users:export-seeder
                            {--with-related : Also export district_school_users and schools}
                            {--output=database/seeders/ExportedUsersSeeder.php : Output file path}';

    protected $description = 'Export all users (and optional related tables) into a self-contained seeder file';

    public function handle(): int
    {
        $tables = ['users'];

        if ($this->option('with-related')) {
            foreach (['district_school_users', 'schools'] as $t) {
                if (Schema::hasTable($t)) {
                    $tables[] = $t;
                }
            }
        }

        $dump = [];
        foreach ($tables as $table) {
            $rows = DB::table($table)->get()->map(fn ($r) => (array) $r)->all();
            $dump[$table] = $rows;
            $this->info("Exported {$table}: " . count($rows) . ' rows');
        }

        $php = $this->buildSeederFile($dump);
        $path = base_path($this->option('output'));

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, $php);
        $this->info("Wrote seeder to: {$path}");
        $this->line('Run locally with: php artisan db:seed --class=ExportedUsersSeeder');

        return self::SUCCESS;
    }

    private function buildSeederFile(array $dump): string
    {
        $data = var_export($dump, true);

        return <<<PHP
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExportedUsersSeeder extends Seeder
{
    public function run(): void
    {
        \$dump = {$data};

        Schema::disableForeignKeyConstraints();

        foreach (\$dump as \$table => \$rows) {
            if (!Schema::hasTable(\$table) || empty(\$rows)) {
                continue;
            }

            DB::table(\$table)->truncate();

            foreach (array_chunk(\$rows, 500) as \$chunk) {
                DB::table(\$table)->insert(\$chunk);
            }
        }

        Schema::enableForeignKeyConstraints();
    }
}
PHP;
    }
}
