<?php


namespace App\Services;


use Illuminate\Support\Facades\Queue;

class SqsService
{
    /**
     * @param $data
     * @param $entity
     * @param $method
     */
    public function dispatchJobWithData($data, $entity, $method) {
        $reqBody = json_encode($this->getRequestBody($data, $entity, $method));
        Queue::connection('sqs')->pushRaw($reqBody, config('queue.pos_to_niyotail'));
    }

    /**
     * @param $data
     * @param $entity
     * @param $method
     * @return array
     */
    private function getRequestBody($data, $entity, $method) {
        return [
            "src" => "pos",
            "destination" => "niyotail",
            "entity" => $entity,
            "method" => $method,
            "payload" => $data,
            "batchsize" => null,
            "metadata" => []
        ];
    }
}
