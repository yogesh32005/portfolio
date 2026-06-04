<?php

namespace App\Models\Admin;

class AdminMessagesModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getMessages();
    }

    public function markRead(int $messageId): void
    {
        $this->repository()->markMessageAsRead($messageId);
    }

    public function delete(int $messageId): void
    {
        $this->repository()->deleteMessage($messageId);
    }
}
