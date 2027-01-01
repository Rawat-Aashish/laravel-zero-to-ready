<?php

namespace Kakarot\LaravelInitialSetup\Console;

use Illuminate\Console\Command;

class SetupCommand extends Command
{
    protected $signature = 'project:setup
                            {--force : Overwrite files that already exist}';
    protected $description = 'Setup project with localization, exception handling, and API versioning';

    /**
     * Copies that versions before 3.0 published into app/. They kept the
     * package's namespace, so they were never loaded.
     */
    private const OLD_COPIES = [
        'Traits/ExceptionHandler.php',
        'Traits/RouteHandler.php',
        'Traits/ApiResponser.php',
        'Http/Middleware/HandleLocalization.php',
    ];

    public function handle(): int
    {
        $this->removeOldCopies();

        // Step 1: Publish the package files, keeping the ones that already exist
        $this->call('vendor:publish', ['--tag' => 'laravel-setup', '--force' => $this->option('force')]);

        // Step 2: Modify the app.php file
        return $this->modifyAppFile();
    }

    private function removeOldCopies(): void
    {
        foreach (self::OLD_COPIES as $file) {
            $path = app_path($file);

            if (is_file($path) && str_contains(file_get_contents($path), 'namespace Kakarot\LaravelInitialSetup\\')) {
                unlink($path);
                $this->line("Removed app/{$file}, an unused copy from an older version.");
            }
        }
    }

    private function modifyAppFile(): int
    {
        $appFile = base_path('bootstrap/app.php');

        if (! file_exists($appFile)) {
            $this->error('bootstrap/app.php not found!');

            return self::FAILURE;
        }

        $patcher = new AppFilePatcher;
        file_put_contents($appFile, $patcher->patch(file_get_contents($appFile)));

        if ($patcher->missing === []) {
            $this->info('Project setup completed! bootstrap/app.php has been updated.');

            return self::SUCCESS;
        }

        foreach ($patcher->missing as $step => $code) {
            $this->error("Couldn't find {$step} in bootstrap/app.php. Add this to it yourself:");
            $this->line($code);
        }

        return self::FAILURE;
    }
}
