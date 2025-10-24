<?php

namespace Lazgram\LaravelSrCommand\Console\Commands;

use Illuminate\Console\GeneratorCommand;

class ServiceMakeCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'make:service';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Service';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return $this->resolveStubPath('/service.stub');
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
        return "{$rootNamespace}\Services";
    }
}
