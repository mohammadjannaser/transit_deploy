<?php



namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;



class DatabaseBackUp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'database:backup';



    /**
     * The console command description.
     *
     * @var string
     */

    protected $description = 'Command description';



    /**
     * Create a new command instance.
     *
     * @return void
     */

    public function __construct()
    {
        parent::__construct();
    }



    /**
     * Execute the console command.
     *
     * @return int
     */

    public function handle()
    {
        if (!file_exists(storage_path('app/public/backup'))) {
            mkdir(storage_path('app/public/backup'), 0755, true);
        }

        foreach (glob(storage_path() . '/app/public/backup/*') as $filename) {
            $path = storage_path() . '/app/public/backup/' . basename($filename);
            @unlink($path);
        }

        $db_pass = env('DB_PASSWORD');
        $filename = "backup-" . Carbon::now()->format('Y-m-d') . ".sql";

        $dumpPath = env('DUMP_PATH'); // Ensure this points to the correct executable
        if ($db_pass !== '') {
            $command = "\"$dumpPath\" --user=" . env('DB_USERNAME') . " --password='$db_pass' --host=" . env('DB_HOST') . " " . env('DB_DATABASE') . " > \"" . storage_path() . "/app/public/backup/" . $filename . "\" 2>&1";
        } else {
            $command = "\"$dumpPath\" --user=" . env('DB_USERNAME') . " --host=" . env('DB_HOST') . " " . env('DB_DATABASE') . " > \"" . storage_path() . "/app/public/backup/" . $filename . "\" 2>&1";
        }

        $this->info("Executing command: $command");

        $returnVar = NULL;
        $output = NULL;
        exec($command, $output, $returnVar);

        $this->info("Command output: " . implode("\n", $output));
        $this->info("Return var: " . $returnVar);
    }

}