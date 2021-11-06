<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\LoyaltyPoint;
use App\Models\StoreIncentive;
use App\Services\CoinMaster\Dtos\PointDto;
use App\Services\CoinMaster\PointsService;

class DeductRetailerCoins extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'coins:deduct';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to deduct retailer points based on incentive plan';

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
        $incentives = StoreIncentive::with('store')->where('coins_deducted', 0)->get();

        foreach($incentives as $incentive) {
            $store = $incentive->store;
            $referralCode = $store->referral_code;
            $customer = Customer::where('referral_code', $referralCode)->first();
            if(!empty($customer)) {
                $pointDto = new PointDto();
                $pointDto->customerId = $customer->id;
                $pointDto->category = LoyaltyPoint::CATEGORY_MANUAL;
                $pointDto->source = $incentive;
                $pointDto->points = $incentive->downloads * 200;
                $pointService = new PointsService();
                $pointService->debit($pointDto, false);

                // $incentive->coins_deducted = 1;
                $incentive->save();
                $this->info("deducting points for store $store->id: $store->name");
            }
        }

    }
}
