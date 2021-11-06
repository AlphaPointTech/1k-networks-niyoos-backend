<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RazorPay extends Model
{
	const STATUS_INIT 			=	"init";
    const STATUS_INIT_RESP 		=	"int_response";
	const STATUS_INIT_ERR 		=	"init_error";
	
    const STATUS_CALLBACK 		=	"callback";
	
    const STATUS_VERIFY 		=	"verify";
    const STATUS_VERIFY_ERR 	=	"verify_error";
    const STATUS_VERIFY_RES 	=	"verify_response";
	
    protected $table = 'log_razorpay';
}
