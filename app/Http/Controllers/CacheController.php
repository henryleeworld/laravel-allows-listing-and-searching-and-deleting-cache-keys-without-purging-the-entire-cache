<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class CacheController extends Controller 
{
    public function put() 
    {
        Cache::forget('mecha:kira_yamato');
        Cache::put('mecha:kira_yamato', __('mighty strike freedom gundam'), now()->addMinutes(10));
        Cache::forget('mecha:athrun_zala');
        Cache::put('mecha:athrun_zala', __('infinite justice gundam type ii'), now()->addMinutes(10));
        Cache::forget('mecha:shinn_asuka');
        Cache::put('mecha:shinn_asuka', __('destiny gundam spec ii'), now()->addMinutes(10));
    }
}
