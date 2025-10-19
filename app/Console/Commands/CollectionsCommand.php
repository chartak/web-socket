<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class CollectionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run'; //'app:collections-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $numberCollection = collect([1, 2, 3, 4, 11, 6, 7, 8, 9, 10]);
        $anotherNumberCollection = collect([10, 20, 33, 30, 40, 50, 45]);

        $assocWorkerCollection = collect([
            [
                'name' => 'Boris',
                'age' => 20
            ],
            [
                'name' => 'Ivan',
                'age' => 25
            ],
            [
                'name' => 'Elena',
                'age' => 18
            ],
            [
                'name' => 'Boris',
                'age' => 88
            ],
        ]);

        $assocWorkerCollection2 = collect([
            [
                'Boris',
                 20
            ],
            [
                'Ivan',
                 25
            ],
            [
                'Elena',
                 18
            ],
        ]);

        $collection = collect([
            [10, 2, 3],
            [4, 50, 6],
            [7, 80, 90],
        ]);

        $nameCollection = collect(['Ivan', 'Boris', 'Kate']);
        $ageCollection = collect(['22', '19', '18']);

        $anotherNameCollection = collect(['Ann', 'John']);


        $aa = $numberCollection->median();

        dd($aa);
        
    }
}
