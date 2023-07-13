<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Client\OfferResource;
use App\Models\AdminOffer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function left_offers(){
        $offers = AdminOffer::where('side', 1)->where('status', 1)->get();

        return OfferResource::collection($offers);
    }

    public function middle_offers(){
        $offers = AdminOffer::where('side', 2)->where('status', 1)->get();

        return OfferResource::collection($offers);
    }

    public function right_offers(){
        $offers = AdminOffer::where('side', 3)->where('status', 1)->get();

        return OfferResource::collection($offers);
    }
}
