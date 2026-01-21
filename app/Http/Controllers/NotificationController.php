<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\DescriptionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Список всех уведомлений (из основной таблицы)
     */
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->with(['thing', 'fromUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Просмотр конкретного уведомления
     */
    public function show(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }
        return view('notifications.show', compact('notification'));
    }

    /**
     * Отметка обычного уведомления (назначение вещи) как прочитанного
     */
    public function markAsRead(Request $request, Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Доступ запрещен'], 403);
            }
            abort(403);
        }

        $notification->markAsRead(); // Предполагается, что метод есть в модели или просто $notification->update(['read' => true])

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Уведомление отмечено как прочитанное'
            ]);
        }
        return back()->with('success', 'Уведомление отмечено как прочитанное');
    }

    /**
     * НОВЫЙ МЕТОД: Отметка уведомления об ОПИСАНИИ как прочитанного
     */
    public function markDescriptionAsRead($id)
    {
        $notification = DescriptionNotification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->update(['read' => true]);

        return back()->with('success', 'Уведомление об описании прочитано');
    }

    /**
     * Получение общего количества непрочитанных уведомлений из двух таблиц
     */
    public function getUnreadCount()
    {
        // Считаем из первой таблицы
        $countStandard = Notification::where('user_id', Auth::id())
            ->where('read', false)
            ->count();

        // Считаем из второй таблицы (описания)
        $countDescriptions = DescriptionNotification::where('user_id', Auth::id())
            ->where('read', false)
            ->count();

        return response()->json(['count' => $countStandard + $countDescriptions]);
    }
}