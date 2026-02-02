<?php
require_once 'Channel/YouTubeChannel.php';
require_once 'Observer/Subscriber.php';
require_once 'Factory/NotificationFactory.php';

// Create channel
$channel = new YouTubeChannel("TechWithFred");

// Create notification factories
$emailFactory = new NotificationFactory("email");
$smsFactory   = new NotificationFactory("sms");

// Create subscribers
$alice = new Subscriber("Alice", $emailFactory->createNotification());
$bob   = new Subscriber("Bob", $smsFactory->createNotification());

// Subscribe users
$channel->subscribe($alice);
$channel->subscribe($bob);

// Upload a video
$channel->uploadVideo("Observer & Abstract Factory in PHP");
