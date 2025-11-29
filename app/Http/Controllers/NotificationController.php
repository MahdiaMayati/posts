<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // الحصول على الإشعارات غير المقروءة
        $unreadNotifications = $user->unreadNotifications;
        //  الحصول على جميع الإشعارات (للعرض في القائمة الرئيسية)
        // يمكننا استخدام $user->notifications لعرض الكل
        $notifications = $user->notifications()->paginate(10); // تحديد 10 إشعارات في كل صفحة

        return view('notifications.index', [
            'unreadNotifications' => $unreadNotifications,
            'notifications' => $notifications,
        ]);
    }

    /**
     * وضع علامة "مقروءة" على إشعار معين أو جميع الإشعارات غير المقروءة.
     */
    public function markAsRead(Request $request)
    {
        $user = Auth::user();

        if ($request->has('id')) {
            // وضع علامة مقروءة على إشعار محدد
            $notification = $user->notifications()->where('id', $request->id)->first();
            if ($notification) {
                $notification->markAsRead();
            }
            return redirect()->back()->with('success', __('messages.saved_successfully')); // استخدام رسالة الترجمة
        }

        // وضع علامة مقروءة على جميع الإشعارات غير المقروءة
        $user->unreadNotifications->markAsRead();
        
        return redirect()->back()->with('success', __('messages.saved_successfully'));
    }
}


