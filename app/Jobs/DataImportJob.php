<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use App\Importers\Excel\ProductPriceImporter;
use App\Importers\Excel\InventoryImporter;
use App\Importers\Excel\ProductTagsImporter;
use App\Importers\Excel\RulesImporter;
use App\Models\Importer;

class DataImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $importerAction;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Importer $importerAction)
    {
        $this->importerAction = $importerAction;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $importer = null;
        switch ($this->importerAction->type) {
            case 'price':
                $importer = new ProductPriceImporter($this->importerAction);
                break;

            case 'inventory':
                $importer = new InventoryImporter($this->importerAction);
                break;

            case 'product_tags':
                $importer = new ProductTagsImporter($this->importerAction);
                break;

            case 'rules':
                $importer = new RulesImporter($this->importerAction);
                break;

            default:
                # code...
                break;
        }

        if (!empty($importer)) {
            $importer->start();
        }
    }
}
