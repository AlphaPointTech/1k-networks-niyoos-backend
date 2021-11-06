<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\CustomerDevice;
use Illuminate\Support\Facades\DB;

class CheckDeviceAbuse extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:device-abuse';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to check and deactivate accounts with multiple users on same device';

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
        $customerDeviceRows = CustomerDevice::notBlocklisted()
            ->select('device_id', DB::raw('count(customer_id) as customer_count'))
            ->havingRaw('customer_count > 3')
            ->groupBy('device_id')->get();

        foreach($customerDeviceRows as $deviceRow) {
            $deviceId = $deviceRow->device_id;
            $customerIds = CustomerDevice::select('customer_id')->where('device_id', $deviceId)->get()->pluck('customer_id')->toArray();
            $this->info("Deactiving all customers for device id $deviceId");
            $this->blockCustomerAndDevices($customerIds, $deviceId);
        }
    }

    private function blockCustomerAndDevices(array $customerIds, string $deviceId): void
    {
        Customer::whereIn('id', $customerIds)->update(['status' => 0]);
        CustomerDevice::where('device_id', $deviceId)->update(['blocklist' => 1]);
    }
}
