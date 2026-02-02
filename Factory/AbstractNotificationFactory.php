<?php
interface AbstractNotificationFactory {
    public function createNotification(): Notification;
}
