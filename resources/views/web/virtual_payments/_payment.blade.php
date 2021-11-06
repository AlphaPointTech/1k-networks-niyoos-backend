<div class="flex gutter-sm item">
  <div class="col-1-12">
    {{$loop->index+1}}
  </div>
  <div class="col-2-12">
    {{$payment['id']}}
  </div>
  <div class="col-2-12">
    {{$payment['vpa']}}
  </div>
  <div class="col-2-12">
    Rs {{number_format($payment['amount'] / 100.0 , 2)}}
  </div>
  <div class="col-2-12">
    {{$payment['status']}}
  </div>
  <div class="col-1-12">
    {{$payment['notes']['store_id']}}
  </div>
  <div class="col-2-12 text-right">
    <?php
        $dt = new DateTime();
        $dateTime = $dt->setTimestamp( $payment['created_at'] )->setTimezone('Asia/Kolkata')->format("Y-m-d H:m :s");
    ?>
    {{$dateTime}}
  </div>
</div>
