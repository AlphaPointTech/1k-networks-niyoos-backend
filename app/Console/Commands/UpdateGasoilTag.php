<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class UpdateGasoilTag extends Command
{
    const TAG_GASOIL = 1;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gasoil:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to update GASOIL tag from commission tags';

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
        $products = Product::whereHas('commissionTags', function($query){
            $query->where('commission_tags.id', self::TAG_GASOIL);
        })
        ->whereDoesntHave('tags', function($query){
            $query->where('tags.id', self::TAG_GASOIL);
        })->get();

        $this->info("Total ". $products->count() ." Found");

        foreach($products as $product)
        {
            $product->tags()->attach(self::TAG_GASOIL);
            $product->touch();
        }
    }
}
