<?php

namespace Kakarot\LaravelInitialSetup\Console;

use Illuminate\Console\Command;

class SetupCommand extends Command
{
    protected $signature = 'project:setup';
    protected $description = 'Setup project with localization, exception handling, and API versioning';

    public function handle(): int
    {
        // Step 1: Publish the package files
        $this->call('vendor:publish', ['--tag' => 'laravel-setup', '--force' => true]);

        // Step 2: Modify the app.php file
        return $this->modifyAppFile();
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
