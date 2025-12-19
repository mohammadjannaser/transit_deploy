<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class GenerateApiResources extends Command
{
    protected $signature = 'make:api {name : The name of the resource}';
    protected $description = 'Generate migration, model, controller, resource, and request for a given name';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $name = $this->argument('name');
        Artisan::call("make:model {$name} -m");
        Artisan::call("make:controller {$name}Controller --api --model={$name}");
        Artisan::call("make:resource {$name}Resource");
        Artisan::call("make:request {$name}Request");
        $this->info("API resources for {$name} created successfully.");

    }
}