<?php

namespace Lazgram\LaravelSrCommand\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class RepositoryMakeCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'make:repository';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new repository class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Repository';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return $this->resolveStubPath('/repository.stub');
    }

    /**
     * Resolve the fully-qualified path to the stub.
     * @param  string  $stub
     * @return string
     */
    protected function resolveStubPath($stub)
    {
        if (file_exists($customPath = base_path('stubs/' . basename($stub)))) {
            return $customPath;
        }

        return __DIR__ . '/../../../stubs' . $stub;
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return "{$rootNamespace}\Repositories";
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        parent::handle();

        $this->call('make:repository-interface', [
            'name' => $this->argument('name') . 'Interface',
        ]);
    }
}
