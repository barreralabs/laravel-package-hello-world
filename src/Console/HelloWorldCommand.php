<?php
namespace BarreraLabs\HelloWorld\Console;


use Illuminate\Console\Command;

class HelloWorldCommand extends Command
{
    protected $signature = 'hello:world';
    protected $description = 'Print Hello World';

    public function handle(): int
    {
        $this->info('Hello World 🚀');
        return self::SUCCESS;
    }
}