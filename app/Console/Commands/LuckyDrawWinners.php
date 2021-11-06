<?php

namespace App\Console\Commands;

use App\Models\LuckyDraw;
use App\Services\Games\LuckyDraw\LuckyDrawService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class LuckyDrawWinners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lucky_draw:winners';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate luck draw winner';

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
        $service = new LuckyDrawService();
        $luckyDrawResultToBeAnnounced = LuckyDraw::active()->where('end_date', '<=', Carbon::now(config('app.timezone_local'))->timezone(config('app.timezone'))->toDateTimeString())->first();
        if ($luckyDrawResultToBeAnnounced != null)
            $service->generateLastLuckyDrawWinners($luckyDrawResultToBeAnnounced);
    }
}
