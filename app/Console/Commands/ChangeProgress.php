<?php

namespace App\Console\Commands;

use App\Events\ChangeProgressValue;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Broadcast;

class ChangeProgress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change:progress {--progress=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $progress = $this->option('progress');

        Broadcast(new ChangeProgressValue($progress));
    }
}
