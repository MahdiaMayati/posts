
<?php
function rama(){
    echo "hii";
}


use Illuminate\Support\Carbon;
use App\Models\User;
use Illuminate\Support\Str; // لاستخدام دالة Str::words

// 1. الدالة المساعدة لتحويل التاريخ إلى صيغة صديقة للإنسان
if (! function_exists('human_date')) {
    /**
     * يرجع التاريخ بصيغة "منذ X وقت" بالاعتماد على اللغة الحالية.
     *
     * @param \Illuminate\Support\Carbon|\DateTime|string|null $date
     * @return string
     */
    function human_date($date = null): string
    {
        if (!$date) {
            return '';
        }
        // التأكد من أن المدخل هو كائن Carbon
        $carbonDate = $date instanceof Carbon ? $date : Carbon::parse($date);
        
        // استخدام diffForHumans لدعم الترجمة التلقائية للغة الحالية
        return $carbonDate->diffForHumans();
    }
}

// 2. الدالة المساعدة لإرجاع اسم المستخدم الكامل
if (! function_exists('username')) {
    /**
     * يرجع الاسم الكامل للمستخدم.
     *
     * @param \App\Models\User $user
     * @return string
     */
    function username(User $user): string
    {
        // نفترض أن الاسم الكامل مخزن في عمود 'name'
        return $user->name;
    }
}

// 3. الدالة المساعدة لاختصار النص لعدد معين من الكلمات
if (! function_exists('limit_text')) {
    /**
     * اختصار المحتوى لعدد معين من الكلمات مع إضافة علامة "..." في النهاية.
     *
     * @param string $text
     * @param int $words
     * @return string
     */
    function limit_text(string $text, int $words = 10): string
    {
        // استخدام دالة words من Laravel Str
        return Str::words($text, $words,'...');}

        }


?>