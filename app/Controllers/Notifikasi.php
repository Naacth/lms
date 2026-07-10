<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class Notifikasi extends BaseController
{
    protected $notifModel;

    public function __construct()
    {
        $this->notifModel = new NotifikasiModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['unread_count' => 0, 'notifications' => []]);
        }

        $unreadCount = $this->notifModel->countUnread($userId);
        $notifications = $this->notifModel->getByUser($userId, 10);

        return $this->response->setJSON([
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    public function baca($id)
    {
        $userId = session()->get('user_id');
        $notif  = $this->notifModel->find($id);

        if ($notif && (int)$notif['user_id'] === (int)$userId) {
            $this->notifModel->update($id, ['is_read' => 1]);
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function bacaSemua()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            $this->notifModel->where('user_id', $userId)->where('is_read', 0)->set(['is_read' => 1])->update();
        }

        return $this->response->setJSON(['status' => 'success']);
    }
}
