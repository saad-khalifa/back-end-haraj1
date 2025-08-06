<?php

namespace App\Policies;

use App\Models\Ad;
use App\Models\User;

class AdPolicy
{
    /**
     * تحديد ما إذا كان المستخدم يمكنه تعديل الإعلان.
     */
    public function update(User $user, Ad $ad)
    {
        return $user->id === $ad->user_id;
    }

    /**
     * تحديد ما إذا كان المستخدم يمكنه حذف الإعلان.
     */
    public function delete(User $user, Ad $ad)
    {
        return $user->id === $ad->user_id;
    }

    /**
     * مثال: السماح فقط للمستخدمين المسجلين (تستطيع إضافة شروط أخرى)
     */
    public function view(User $user, Ad $ad)
    {
        return true; // أو شرط حسب حاجتك
    }
}
