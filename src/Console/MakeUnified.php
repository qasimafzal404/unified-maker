<?php

namespace Qasim404\UnifiedMaker\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeUnified extends Command
{
    protected $signature = 'make:unified {name}
        {--c|controller}
        {--m|model}
        {--d|dto}
        {--s|service}
        {--r|repository}
        {--i|interface}
        {--g|migration}
        {--t|trait}
        {--R|request}
        {--dto-path= : Custom path for DTO}
        {--service-path= : Custom path for Service}
        {--repository-path= : Custom path for Repository}
        {--interface-path= : Custom path for Interface}
        {--trait-path= : Custom path for Trait}
    ';

    protected $description = 'Generate multiple Laravel files at once';

    public function handle()
    {
        $name = $this->argument('name');

        if ($this->option('controller'))
            $this->call('make:controller', ['name' => "{$name}Controller"]);

        if ($this->option('model'))
            $this->call('make:model', ['name' => $name]);

        if ($this->option('migration'))
            $this->call('make:migration', [
                'name' => "create_" . Str::snake(Str::pluralStudly($name)) . "_table"
            ]);

        if ($this->option('service')) {
            $path = $this->option('service-path') ?: "Services/{$name}Service.php";
            $path = $this->normalizePath($path, "{$name}Service.php");
            $this->createFromStub($path, 'service.stub', $name);
        }

        if ($this->option('dto')) {
            $path = $this->option('dto-path') ?: "DTO/{$name}DTO.php";
            $path = $this->normalizePath($path, "{$name}DTO.php");
            $this->createFromStub($path, 'dto.stub', $name);
        }

        if ($this->option('repository')) {
            $path = $this->option('repository-path') ?: "Repositories/{$name}Repository.php";
            $path = $this->normalizePath($path, "{$name}Repository.php");
            $this->createFromStub($path, 'repository.stub', $name);
        }

        if ($this->option('interface')) {
            $path = $this->option('interface-path') ?: "Interfaces/{$name}Interface.php";
            $path = $this->normalizePath($path, "{$name}Interface.php");
            $this->createFromStub($path, 'interface.stub', $name);
        }

        if ($this->option('trait')) {
            $path = $this->option('trait-path') ?: "Traits/{$name}Trait.php";
            $path = $this->normalizePath($path, "{$name}Trait.php");
            $this->createFromStub($path, 'trait.stub', $name);
        }

        if ($this->option('request'))
            $this->call('make:request', ['name' => "{$name}Request"]);

        $this->info("✔ All selected files created!");

        return Command::SUCCESS;
    }

    protected function normalizePath($path, $defaultFilename)
    {
        // If path doesn't end with .php, it's likely just a directory
        if (!str_ends_with($path, '.php')) {
            // Remove trailing slash if present
            $path = rtrim($path, '/\\');
            // Append the filename
            $path .= '/' . $defaultFilename;
        }
        return $path;
    }

    protected function createFromStub($path, $stubName, $name)
    {
        $fullPath = app_path($path);

        if (!file_exists(dirname($fullPath)))
            mkdir(dirname($fullPath), 0777, true);

        $stubContent = file_get_contents(__DIR__ . "/../Stubs/" . $stubName);
        $stubContent = str_replace('{{ name }}', $name, $stubContent);

        file_put_contents($fullPath, $stubContent);

        $this->info("Created: " . $path);
    }
}
