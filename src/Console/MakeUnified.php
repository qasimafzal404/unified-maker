<?php

namespace Qasim404\UnifiedMaker\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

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
        {--f|force : Overwrite existing files}
        {--dto-path= : Custom path for DTO}
        {--service-path= : Custom path for Service}
        {--repository-path= : Custom path for Repository}
        {--interface-path= : Custom path for Interface}
        {--trait-path= : Custom path for Trait}
    ';

    protected $description = 'Generate multiple Laravel files at once with dynamic namespaces';

    /**
     * Configuration for generated types
     */
    protected $types = [
        'service'    => ['suffix' => 'Service',    'dir' => 'Services',     'stub' => 'service.stub'],
        'dto'        => ['suffix' => 'DTO',        'dir' => 'DTO',          'stub' => 'dto.stub'],
        'repository' => ['suffix' => 'Repository', 'dir' => 'Repositories', 'stub' => 'repository.stub'],
        'interface'  => ['suffix' => 'Interface',  'dir' => 'Interfaces',   'stub' => 'interface.stub'],
        'trait'      => ['suffix' => 'Trait',      'dir' => 'Traits',       'stub' => 'trait.stub'],
    ];

    public function handle()
    {
        $name = $this->argument('name');
        $force = $this->option('force');

        // Handle Laravel Built-in commands
        if ($this->option('controller')) {
            $this->call('make:controller', [
                'name' => "{$name}Controller",
                '--force' => $force
            ]);
        }

        if ($this->option('model')) {
            $this->call('make:model', [
                'name' => $name,
                '--force' => $force
            ]);
        }

        if ($this->option('migration')) {
            $this->call('make:migration', [
                'name' => "create_" . Str::snake(Str::pluralStudly($name)) . "_table"
            ]);
        }

        if ($this->option('request')) {
            $this->call('make:request', [
                'name' => "{$name}Request",
                '--force' => $force
            ]);
        }

        // Handle Custom Stub-based types
        foreach ($this->types as $option => $config) {
            if ($this->option($option)) {
                $defaultPath = "{$config['dir']}/{$name}{$config['suffix']}.php";
                $path = $this->option("{$option}-path") ?: $defaultPath;
                $path = $this->normalizePath($path, "{$name}{$config['suffix']}.php");
                
                $this->createFromStub($path, $config['stub'], $name, $config['suffix']);
            }
        }

        $this->info("✔ All selected files created!");

        return Command::SUCCESS;
    }

    protected function normalizePath($path, $defaultFilename)
    {
        if (!str_ends_with($path, '.php')) {
            $path = rtrim($path, '/\\');
            $path .= '/' . $defaultFilename;
        }
        return str_replace('\\', '/', $path);
    }

    protected function createFromStub($relativePath, $stubName, $name, $suffix)
    {
        $fullPath = app_path($relativePath);

        if (File::exists($fullPath) && !$this->option('force')) {
            $this->error("File already exists: {$relativePath} (Use --force to overwrite)");
            return;
        }

        // Ensure directory exists
        File::ensureDirectoryExists(dirname($fullPath));

        // Get Stub Content
        $stubPath = __DIR__ . "/../Stubs/" . $stubName;
        if (!File::exists($stubPath)) {
            $this->error("Stub not found: {$stubName}");
            return;
        }
        
        $stubContent = File::get($stubPath);

        // Calculate Namespace and Class
        $className = basename($fullPath, '.php');
        $namespace = $this->calculateNamespace($relativePath);

        // Replace placeholders
        $content = str_replace(
            ['{{ namespace }}', '{{ class }}', '{{ name }}'],
            [$namespace, $className, $name],
            $stubContent
        );

        File::put($fullPath, $content);

        $this->info("Created: " . $relativePath);
    }

    protected function calculateNamespace($relativePath)
    {
        // Remove filename
        $dir = dirname($relativePath);
        
        if ($dir === '.') {
            return 'App';
        }

        // Convert path to namespace (e.g., Core/Logic -> App\Core\Logic)
        $namespacePath = str_replace('/', '\\', $dir);
        
        return 'App\\' . $namespacePath;
    }
}
