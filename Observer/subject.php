<?php
interface Subject {
    public function subscribe(Observer $observer): void;
    public function unsubscribe(Observer $observer): void;
    public function notifyObservers(string $message): void;
}
