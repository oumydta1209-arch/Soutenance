<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Centre de notifications complet pour l'utilisateur connecté.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all');

        $query = $user->notifications();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(15);
        $unreadCount = $user->unreadNotifications->count();

        return view('notifications.index', compact('notifications', 'filter', 'unreadCount'));
    }

    /**
     * Marquer toutes les notifications comme lues.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Toutes vos notifications ont été marquées comme lues.');
    }

    /**
     * Marque une notification comme lue et redirige vers le contenu concerné.
     */
    public function readAndRedirect($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        $data = $notification->data ?? [];

        // Redirection contextuelle intelligente
        if (!empty($data['url'])) {
            return redirect($data['url']);
        }

        if (isset($data['type']) && $data['type'] === 'service_request') {
            return $user->isPme()
                ? redirect()->route('pme.requests')
                : redirect()->route('client.requests');
        }

        if (isset($data['type']) && $data['type'] === 'review') {
            return redirect()->route('pme.reviews');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->back();
    }

    /**
     * Supprimer une notification.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notification supprimée.');
    }
}

