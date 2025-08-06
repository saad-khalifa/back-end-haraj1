<?php

namespace App\Observers;

use App\Models\Ad;
use App\Notifications\AdStatusChangedNotification;

class AdObserver
{
    public function updated(Ad $ad)
{
    if ($ad->isDirty('status')) {
        if ($ad->status === 'approved') {
            $ad->user->notify(new AdStatusChangedNotification([
                'title' => 'تم الموافقة على إعلانك',
                'content' => "تمت الموافقة على إعلانك بعنوان: " . $ad->title,
                'ad_id' => $ad->id,
                'ad_status' => 'approved',
            ]));
        } elseif ($ad->status === 'rejected') {
            $ad->user->notify(new AdStatusChangedNotification([
                'title' => 'تم رفض إعلانك',
                'content' => "تم رفض إعلانك بعنوان: " . $ad->title,
                'ad_id' => $ad->id,
                'ad_status' => 'rejected',
            ]));
        }
    }
}

}
