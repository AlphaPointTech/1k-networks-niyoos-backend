<?php

namespace App\Services;

use App\Services\Service;
use Carbon\Carbon;

use App\Models\Banner;


class BannerService extends Service
{
    public function getAllBanners()
    {
        $whereData              =   [
                                        ['valid_from','<=', Carbon::now()],
                                        ['valid_to','>=', Carbon::now()]
                                    ];

        $banners   =   Banner::where($whereData)->get();
        return $banners;
    }

}
