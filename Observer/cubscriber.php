<?php
require_once __DIR__ . '/Observer.php';
require_once __DIR__ . '/../Notification/Notification.php';

class Subscriber implements Observer {
    private string $name;
    private Notification $notification;

    public function __construct(string $name, Notification $notification) {
        $this->name = $name;
        $this->notification = $notification;
    }

    public function update(string $message): void {
        $this->notification->send("{$this->name} → $message");
    }
}
