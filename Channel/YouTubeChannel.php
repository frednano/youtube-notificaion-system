<?php
require_once __DIR__ . '/../Observer/Subject.php';
require_once __DIR__ . '/../Observer/Observer.php';

class YouTubeChannel implements Subject {
    private string $channelName;
    private array $subscribers = [];

    public function __construct(string $channelName) {
        $this->channelName = $channelName;
    }

    public function subscribe(Observer $observer): void {
        $this->subscribers[] = $observer;
    }

    public function unsubscribe(Observer $observer): void {
        $this->subscribers = array_filter(
            $this->subscribers,
            fn($sub) => $sub !== $observer
        );
    }

    public function notifyObservers(string $message): void {
        foreach ($this->subscribers as $subscriber) {
            $subscriber->update($message);
        }
    }

    public function uploadVideo(string $title): void {
        echo "📹 {$this->channelName} uploaded: $title\n";
        $this->notifyObservers("New video uploaded: $title");
    }
}
