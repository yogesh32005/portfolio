<?php

namespace App\Controllers\Admin;

use App\Core\Flash;
use App\Core\Request;
use App\Models\Admin\AdminMessagesModel;

class MessagesController extends BaseAdminController
{
    protected string $permission = 'manage_messages';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/messages/index', [
            'messages' => (new AdminMessagesModel())->all(),
        ], 'messages');
    }

    public function action(Request $request): void
    {
        $action = (string) $request->input('action');
        $messageId = (int) $request->input('message_id', 0);
        $model = new AdminMessagesModel();

        if ($action === 'mark_read') {
            $model->markRead($messageId);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Message marked as read.']);
        } elseif ($action === 'delete') {
            $model->delete($messageId);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Message deleted successfully.']);
        } else {
            Flash::set('admin_flash', ['type' => 'error', 'message' => 'Invalid message action.']);
        }

        $this->redirect(app_url('admin-panel/messages'));
    }
}
