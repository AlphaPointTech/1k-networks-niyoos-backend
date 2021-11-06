<?php


namespace App\Services\Games\LuckyDraw;


use App\Helpers\RandomStringGenerator;
use App\Models\Coupon;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Services\CouponService;
use App\Services\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LuckyDrawService extends Service
{
    public function generateTicketNumber()
    {
        $previousTicketNumbers = LuckyDrawParticipant::get()->pluck('ticket_number')->toArray();
        while (true) {
            $ticketNumber = RandomStringGenerator::generate(6, "LD", "T");
            if (!in_array($ticketNumber, $previousTicketNumbers))
                break;
        }
        return $ticketNumber;
    }

    public function enrollCustomerInRunningLuckyDraw()
    {
        $runningLuckyDraw = $this->getRunningLuckyDraw();
        if ($runningLuckyDraw == null)
            return null;

        $customer = Auth::guard('customer')->user();

        $luckyDrawParticipant = new LuckyDrawParticipant();
        $luckyDrawParticipant->luckyDraw()->associate($runningLuckyDraw);
        $luckyDrawParticipant->customer()->associate($customer->id);
        $luckyDrawParticipant->ticket_number = $this->generateTicketNumber();
        $luckyDrawParticipant->save();

        return $luckyDrawParticipant;
    }

    public function getRunningLuckyDraw()
    {
        return LuckyDraw::active()
            ->where('start_date', '<=', Carbon::now('Asia/Kolkata')->utc()->toDateTimeString())
            ->where('end_date', '>=', Carbon::now('Asia/Kolkata')->utc()->toDateTimeString())
            ->first();
    }

    public function getLastAnnouncedLuckDrawResultOfCustomer()
    {
        if (LuckyDrawWinner::all()->count() === 0)
            return null;

        $customer = Auth::guard('customer')->user();
        $lastAnnouncedLuckyDraw = LuckyDraw::where('announcement_date', '!=', null)->orderBy('announcement_date', 'desc')->first();
        if ($lastAnnouncedLuckyDraw == null)
            return null;

        $lastAnnouncedLuckyDrawParticipation = LuckyDrawParticipant::where('lucky_draw_id', $lastAnnouncedLuckyDraw->id)->where('customer_id', $customer->id)->first();
        $lastAnnouncedLuckyDrawResult = LuckyDrawWinner::where('lucky_draw_id', $lastAnnouncedLuckyDraw->id)
            ->where('customer_id', $customer->id)->with('coupon')->first();

        $data = array();
        $data['result'] = $lastAnnouncedLuckyDrawResult;
        $data['last_announced_lucky_draw_participation'] = $lastAnnouncedLuckyDrawParticipation;
        if ($lastAnnouncedLuckyDrawParticipation == null) {
            $data['status'] = LuckyDrawWinner::STATUS_NOT_PARTICIPATED;
        } else {
            $data['status'] = ($lastAnnouncedLuckyDrawResult == null) ? LuckyDrawWinner::STATUS_LOST : LuckyDrawWinner::STATUS_WON;
        }
        return $data;
    }

    public function generateLastLuckyDrawWinners($luckyDrawResultToBeAnnounced)
    {
        $lastLuckyDraw = $luckyDrawResultToBeAnnounced;
        if ($lastLuckyDraw == null)
            return;
        $lastWeekLuckyDrawParticipation = LuckyDrawParticipant::where('lucky_draw_id', $lastLuckyDraw->id)->groupBy('customer_id')->selectRaw('customer_id, count(*) as total')->pluck('total', 'customer_id')->toArray();
        for ($i = 0; $i < 3; $i++) {
            if (empty($lastWeekLuckyDrawParticipation))
                break;
            $customerId = $this->getRandomWeightedElement($lastWeekLuckyDrawParticipation); //winner
            $this->assignCouponToLuckyDrawWinner($lastLuckyDraw->id, $customerId);
            unset($lastWeekLuckyDrawParticipation[$customerId]);
        }
        $lastLuckyDraw->update(['announcement_date' => Carbon::now(), 'status' => 0]);
    }

    public function assignCouponToLuckyDrawWinner($luckyDrawId, $customerId)
    {
        $assignedRuleIds = LuckyDrawWinner::where('customer_id', $customerId)->with('coupon')->get()->pluck('coupon.rule_id')->toArray();
        $assignedRuleIds = array_count_values(array_filter($assignedRuleIds, static function ($var) {
            return $var !== null;
        }));
        $frequencies = array_sum($assignedRuleIds);
        $weightedRuleIds = array();
        foreach (config('app.LUCKY_DRAW_PRIZE_POOL') as $ruleId) {
            if (array_key_exists($ruleId, $assignedRuleIds)) {
                $weightedRuleIds[$ruleId] = $frequencies - $assignedRuleIds[$ruleId];
            } else {
                $weightedRuleIds[$ruleId] = $frequencies;
            }
            $weightedRuleIds[$ruleId]++;
        }
        $ruleToBeAssign = $this->getRandomWeightedElement($weightedRuleIds);

        DB::transaction(function () use ($ruleToBeAssign, $luckyDrawId, $customerId) {
            $service = new CouponService();
            $previousCouponCodes = Coupon::get()->pluck('code')->toArray();
            while (true) {
                $couponCode = RandomStringGenerator::generate(8, "L");
                if (!in_array($couponCode, $previousCouponCodes))
                    break;
            }
            $coupon = $service->create($ruleToBeAssign, $couponCode, $customerId, true, Carbon::now(config('app.timezone_local')), Carbon::now(config('app.timezone_local'))->addDay(3));
            $luckyDrawWinner = new LuckyDrawWinner();
            $luckyDrawWinner->coupon()->associate($coupon);
            $luckyDrawWinner->luckyDraw()->associate($luckyDrawId);
            $luckyDrawWinner->customer_id = $customerId;
            $luckyDrawWinner->ticket_number = LuckyDrawParticipant::where('lucky_draw_id', $luckyDrawId)->where('customer_id', $customerId)->get()->random()->ticket_number;
            $luckyDrawWinner->save();
        });
    }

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
}
