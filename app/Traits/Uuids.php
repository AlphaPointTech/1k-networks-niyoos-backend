<?php
namespace App\Traits;

use Ramsey\Uuid\Uuid;

trait Uuids
{
    protected static function bootUuids()
    {
        //auto assign uuid on creating first time if uuid is missing
       static::creating(function ($model) {
           if(empty($model->getKey())){
               $model->setAttribute($model->getKeyName(), Uuid::uuid4());
           }
       });

       //TODO: while saving disallow uuid override
   }
}
