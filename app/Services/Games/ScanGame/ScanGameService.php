<?php


namespace App\Services\Games\ScanGame;


use App\Helpers\RandomStringGenerator;
use App\Http\Resources\Api\Customer\V1\LuckyDrawParticipantResource;
use App\Http\Resources\Api\Customer\V1\LuckyDrawResource;
use App\Http\Resources\Api\Customer\V1\ScanGameLevelResource;
use App\Http\Resources\Api\Customer\V1\ScanGameResource;
use App\Models\Coupon;
use App\Models\ScanGame;
use App\Models\ScanGamePrize;
use App\Models\ScanGameProduct;
use App\Models\Store;
use App\Services\CouponService;
use App\Services\Games\LuckyDraw\LuckyDrawService;
use App\Services\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScanGameService extends Service
{
    public function generateLevels()
    {
        $customer = Auth::guard('customer')->user();

        $allScanGames = ScanGame::where('customer_id', $customer->id)
            ->where('level', '!=', ScanGame::DEMO)
            ->orderBy('created_at', 'desc')
            ->get();

        $scanGamesToBePlayed = ScanGame::where('customer_id', $customer->id)
            ->where('level', '!=', ScanGame::DEMO)
            ->where('expiry_at', '>', Carbon::now('Asia/Kolkata')->startOfDay()->subSecond()->utc()->toDateTimeString())
            ->where('status', '!=', ScanGame::STATUS_FAILED)
            ->get();

        //set status failed and ended_at of all previous generated games if user hasn't played yet or still in_progress (i.e except all the games whose states = 'won'.
        ScanGame::where('customer_id', $customer->id)
            ->where('expiry_at', '<', Carbon::now('Asia/Kolkata')->startOfDay()->utc()->toDateTimeString())
            ->where('status', '!=', ScanGame::STATUS_WON)
            ->where('status', '!=', ScanGame::STATUS_FAILED)
            ->update(['status' => ScanGame::STATUS_FAILED]);

        if ($allScanGames->isEmpty()) {
            //User is playing for first time, generate all games
            $levelToBeActivated = 'l1';
            $levels = ScanGame::getConstantsWithIndices("LEVEL");
            $levelStatuses = array_fill(0, count($levels), ScanGame::STATUS_INACTIVE);
            $levelStatuses[array_search($levelToBeActivated, $levels)] = ScanGame::STATUS_ACTIVE;
            $levelWiseStatuses = array_combine($levels, $levelStatuses);
            foreach ($levelWiseStatuses as $level => $status) {
                $scanGame = new ScanGame();
                $scanGame->customer_id = $customer->id;
                $scanGame->level = $level;
                $scanGame->status = $status;
                $scanGame->allowed_scan_time = ScanGame::ALLOWED_TIME[$level];
                $scanGame->expiry_at = Carbon::now('Asia/Kolkata')->endOfDay()->utc();
                $scanGame->save();
            }
        } else {
            if ($scanGamesToBePlayed->isEmpty()) {
                //No games has been generated for today
                //generate weighted random 4 games of different levels based on success rate of all the user's won games
                $wins = ScanGame::where('customer_id', $customer->id)->where('status', ScanGame::STATUS_WON);
                $levelsWeightedWins = array();
                $levelsWeightedWins[ScanGame::LEVEL_1] = count($wins->where('level', ScanGame::LEVEL_1)->get()) + 1;
                $levelsWeightedWins[ScanGame::LEVEL_2] = count($wins->where('level', ScanGame::LEVEL_2)->get()) + 1;
                $levelsWeightedWins[ScanGame::LEVEL_3] = count($wins->where('level', ScanGame::LEVEL_3)->get()) + 1;
                $levelsWeightedWins[ScanGame::LEVEL_4] = count($wins->where('level', ScanGame::LEVEL_4)->get()) + 1;

                for ($i = 0; $i < 4; $i++) {
                    $scanGame = new ScanGame();
                    $scanGame->customer_id = $customer->id;
                    $generatedLevel = $this->getRandomWeightedElement($levelsWeightedWins);
                    $scanGame->level = $generatedLevel;
                    if ($i === 0)
                        $scanGame->status = ScanGame::STATUS_ACTIVE;
                    else
                        $scanGame->status = ScanGame::STATUS_INACTIVE;
                    $scanGame->allowed_scan_time = ScanGame::ALLOWED_TIME[$generatedLevel];
                    $scanGame->expiry_at = Carbon::now('Asia/Kolkata')->endOfDay()->utc();
                    $scanGame->save();
                }
            } else {
                //Games has been generated for today
                foreach ($scanGamesToBePlayed as $key => $item) {
                    //Check if any in_progress game is exceeded allowed scan time from started_at, mark them failed and generate a new with same level
                    if ($item->status === ScanGame::STATUS_IN_PROGRESS && !Carbon::now()->between(Carbon::parse($item->started_at), Carbon::parse($item->started_at)->addMinutes($item->allowed_scan_time))) {
                        $item->ended_at = Carbon::now();
                        $item->status = ScanGame::STATUS_FAILED;
                        $item->save();
                        $this->createNewScanGameForFailedGame($item->level);
                        break;
                    }
                }
            }
        }
    }

    public function fetchGames(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $scanGames = ScanGame::where('customer_id', $customer->id)
            ->where('level', '!=', ScanGame::DEMO)
            ->where('status', '!=', ScanGame::STATUS_FAILED)
            ->where('expiry_at', '=', Carbon::now('Asia/Kolkata')->endOfDay()->utc()->toDateTimeString())
            ->orderByRaw("FIELD(status , 'won', 'in_progress', 'active', 'inactive') ASC")
            ->orderBy('created_at', 'asc')
            ->get();

        $data = array();
        $data['scan_games'] = $scanGames;
        if (App::environment('production')) {
            $store = Store::with('storeParam')->consumer()
                ->withoutTestStores()
                ->orderByDistance($request->latitude, $request->longitude)
                ->having('distance', '<=', 0.05)
                ->first();
            $data['valid'] = $store != null;
            $data['store_id'] = ($store != null) ? $store->id : null;
        } else {
            $data['valid'] = true;
            $data['store_id'] = 1;
        }
        $luckyDrawService = new LuckyDrawService();
        $data['lucky_draw'] = $luckyDrawService->getRunningLuckyDraw();
        $data['last_lucky_draw_result'] = $luckyDrawService->getLastAnnouncedLuckDrawResultOfCustomer();

        return new ScanGameResource($data);
    }

    public function createNewScanGameForFailedGame($level)
    {
        $customer = Auth::guard('customer')->user();
        $scanGame = new ScanGame();
        $scanGame->customer_id = $customer->id;
        $scanGame->level = $level;
        $scanGame->status = ScanGame::STATUS_ACTIVE;
        $scanGame->allowed_scan_time = ScanGame::ALLOWED_TIME[$level];
        $scanGame->expiry_at = Carbon::now('Asia/Kolkata')->endOfDay()->utc();
        $scanGame->save();

        return $scanGame;
    }

    public function updateGameStatus($id, $status)
    {
        $scanGame = ScanGame::find($id);
        $scanGame->status = $status;
        $scanGame->save();
    }

    public function retry(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $this->updateGameStatus($request->id, ScanGame::STATUS_FAILED);
            return $this->createNewScanGameForFailedGame(ScanGame::find($request->id)->level);
        });
    }

    /**
     * @param array $weightedValues
     * @return string
     */
    /**
     * getRandomWeightedElement()
     * Utility function for getting random values with weighting.
     * Pass in an associative array, such as array('A'=>5, 'B'=>45, 'C'=>50)
     * An array like this means that "A" has a 5% chance of being selected, "B" 45%, and "C" 50%.
     * The return value is the array key, A, B, or C in this case.  Note that the values assigned
     * do not have to be percentages.  The values are simply relative to each other.  If one value
     * weight was 2, and the other weight of 1, the value with the weight of 2 has about a 66%
     * chance of being selected.  Also note that weights should be integers.
     *
     * @param array $weightedValues
     */
    function getRandomWeightedElement(array $weightedValues)
    {
        $rand = mt_rand(1, (int)array_sum($weightedValues));

        foreach ($weightedValues as $key => $value) {
            $rand -= $value;
            if ($rand <= 0) {
                return $key;
            }
        }
    }

    public function startGame($id, Request $request)
    {
        if ($request->has('retry') && $request->retry === 'true') {
            $newScanGame = $this->retry($request);
            $id = $newScanGame->id;
        }

        Log::info($id);

        if ($id === 'demo') {
            $response = $this->demo($request);
            $response->additional(['current_timestamp' => Carbon::now()->unix()]);
            return $response;
        }
        $scanGame = ScanGame::find($id);
        if (!in_array($scanGame->status, array(ScanGame::STATUS_ACTIVE, ScanGame::STATUS_IN_PROGRESS))) {
            $message = "Bad Request, game isn't in active / in_progress state";
            return response()->json(['message' => $message, 'error' => $message], 400);
        }
        if ($scanGame->status === ScanGame::STATUS_ACTIVE) {
            $this->level($id, $request);
            $scanGame->update(['started_at' => Carbon::now(), 'status' => ScanGame::STATUS_IN_PROGRESS]);
        }
        $response = new ScanGameLevelResource($scanGame);
        if (App::environment('production')) {
            $store = Store::with('storeParam')->consumer()->withoutTestStores()
                ->orderByDistance($request->latitude, $request->longitude)
                ->having('distance', '<=', 0.05)
                ->first();
            abort_if($store == null, 422, 'Kindly visit your nearest 1K Kirana bazaar to play this game');
            $storeId = $store->id;
        } else {
            $storeId = 1;
        }
        $response->additional(['current_timestamp' => Carbon::now()->unix(), 'store_id' => $storeId]);
        return $response;
    }

    public function endGame($id, Request $request)
    {
        $scanGame = ScanGame::find($id);
        if ($scanGame->status != ScanGame::STATUS_IN_PROGRESS) {
            $message = "Bad Request, game isn't in in_progress state";
            return response()->json(['message' => $message, 'error' => $message], 400);
        }
        $scanGame->update(['ended_at' => Carbon::now()]);
        if (!(Carbon::parse($scanGame->ended_at))->between(Carbon::parse($scanGame->started_at), Carbon::parse($scanGame->started_at)->addMinutes($scanGame->allowed_scan_time))) {
            $scanGame->update(['status' => ScanGame::STATUS_FAILED]);
            return new ScanGameLevelResource($scanGame);
        }

        $scanGame->update(['status' => ScanGame::STATUS_WON]);
        $customer = Auth::guard('customer')->user();
        $service = new LuckyDrawService();
        $scanGame->lucky_draw_participant = null;
        if ($scanGame->level != ScanGame::DEMO) {

            $this->assignCouponFromPoolOfRules($id);

            $gameToBeActivated = ScanGame::where('customer_id', $customer->id)
                ->where('status', '=', ScanGame::STATUS_INACTIVE)
                ->where('expiry_at', '=', Carbon::now('Asia/Kolkata')->endOfDay()->utc()->toDateTimeString())
                ->orderBy('created_at', 'asc')
                ->first();

            if ($gameToBeActivated != null) {
                $gameToBeActivated->update(['status' => ScanGame::STATUS_ACTIVE]);
            } else {
                //generate ticket
                $scanGame->lucky_draw_participant = $service->enrollCustomerInRunningLuckyDraw();
            }
        }

        $response = new ScanGameLevelResource($scanGame);
        $runningLuckyDraw = $service->getRunningLuckyDraw();
        $response->additional(['lucky_draw' => (object)[
            'prize' => ($runningLuckyDraw != null) ? new LuckyDrawResource($runningLuckyDraw) : null,
            'participation' => ($scanGame->lucky_draw_participant != null) ? new LuckyDrawParticipantResource($scanGame->lucky_draw_participant) : null
        ]]);
        return $response;
    }

    public function level($id, Request $request)
    {
        if (App::environment('production')) {
            $store = Store::with('storeParam')->consumer()->withoutTestStores()
                ->orderByDistance($request->latitude, $request->longitude)
                ->having('distance', '<=', 0.05)
                ->first();
            abort_if($store == null, 422, 'Kindly visit your nearest 1K Kirana bazaar to play this game');
            $storeId = $store->id;
        } else {
            $storeId = 1;
        }

        $scanGame = ScanGame::find($id);
        $productsCount = ScanGame::PRODUCTS_COUNT[$scanGame->level];

        $productsQuery = DB::select(
            DB::raw("SELECT ps.product_id,
                    IFNULL((SELECT SUM(i.quantity) FROM inventories i  WHERE i.store_id = $storeId AND i.product_id = ps.product_id GROUP BY ps.product_id, i.store_id), 0)  AS quantity,
                    p.*
                    FROM product_store ps
                    LEFT JOIN products p ON p.id = ps.product_id
                    WHERE p.image_url IS NOT NULL AND p.barcode IS NOT NULL AND ps.store_id = $storeId AND ps.status = 1 AND ps.preorder = 0
                    AND p.group_id IN (2494,6195,6196,6212,6214,1231,1289,1282,1257,9070,1227,894,3332,8257,903,4591,1422,803,1232,1234,7848,7860,6033,9106,7851,200,6241,3218,1539,1540,1546,1406,1407,1412,1118,1117,785,786,787,261,2777,2775,1891,2789,3877,3878,10247,4157,4172,4171,3328,3329,289,283,807,811,7658,907,392,4572,4598,4675,565,323,479,564,398,1466,3338,914,897,788,3871,4156,4187,4027,4150,9084,3882,4966,5129,5027,4360,10411)
                    AND (SELECT SUM(i.quantity) FROM inventories i  WHERE i.store_id = $storeId AND i.product_id = ps.product_id GROUP BY ps.product_id, i.store_id) > 9
                    ORDER BY RAND() LIMIT $productsCount")
        );

        foreach ($productsQuery as $product) {
            $scanGameProduct = new ScanGameProduct();
            $scanGameProduct->scanGame()->associate($scanGame);
            $scanGameProduct->product()->associate($product->id);
            $scanGameProduct->store_id = $storeId;
            $scanGameProduct->save();
        }
        return $scanGame;
    }

    public function demo(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $scanGame = new ScanGame();
        $scanGame->customer_id = $customer->id;
        $scanGame->level = ScanGame::DEMO;
        $scanGame->status = ScanGame::STATUS_IN_PROGRESS;
        $scanGame->allowed_scan_time = ScanGame::ALLOWED_TIME[ScanGame::DEMO];
        $scanGame->expiry_at = Carbon::now('Asia/Kolkata')->endOfDay()->utc();
        $scanGame->started_at = Carbon::now();
        $scanGame->save();

        return new ScanGameLevelResource($this->level($scanGame->id, $request));
    }

    public function assignCouponFromPoolOfRules($scanGameId)
    {
        $customer = Auth::guard('customer')->user();
        $assignedRuleIds = ScanGame::where(['status' => ScanGame::STATUS_WON, 'customer_id' => $customer->id])->where('level', '!=', ScanGame::DEMO)->with('scanGamePrize.coupon')->get()->pluck('scanGamePrize.coupon.rule_id')->toArray();
        $assignedRuleIds = array_count_values(array_filter($assignedRuleIds, static function ($var) {
            return $var !== null;
        }));
        $frequencies = array_sum($assignedRuleIds);
        $weightedRuleIds = array();
        foreach (config('app.SCAN_GAME_PRIZE_POOL') as $ruleId) {
            if (array_key_exists($ruleId, $assignedRuleIds)) {
                $weightedRuleIds[$ruleId] = $frequencies - $assignedRuleIds[$ruleId];
            } else {
                $weightedRuleIds[$ruleId] = $frequencies;
            }
            $weightedRuleIds[$ruleId]++;
        }
        $ruleToBeAssign = $this->getRandomWeightedElement($weightedRuleIds);

        DB::transaction(function () use ($scanGameId, $customer, $ruleToBeAssign) {
            $service = new CouponService();
            $previousCouponCodes = Coupon::get()->pluck('code')->toArray();
            while (true) {
                $couponCode = RandomStringGenerator::generate(8, "G");
                if (!in_array($couponCode, $previousCouponCodes))
                    break;
            }
            $coupon = $service->create($ruleToBeAssign, $couponCode, $customer->id, true, Carbon::now(config('app.timezone_local')), Carbon::now(config('app.timezone_local'))->addMinutes(15));
            $scanGamePrize = new ScanGamePrize();
            $scanGamePrize->scanGame()->associate($scanGameId);
            $scanGamePrize->coupon()->associate($coupon);
            $scanGamePrize->save();
        });
    }
}
