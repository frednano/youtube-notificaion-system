# YouTube Notification System

A PHP-based notification system that demonstrates the **Observer Pattern** and **Factory Pattern** design patterns. The system allows YouTube channel subscribers to receive notifications via multiple channels (Email and SMS) when new videos are uploaded.

## 🎯 Project Overview

This project showcases two fundamental design patterns in software engineering:

- **Observer Pattern**: Implements a publish-subscribe mechanism where subscribers listen to channel events
- **Factory Pattern**: Abstracts the creation of notification objects based on type

### Real-World Use Case
When a YouTube channel uploads a new video, all subscribers are automatically notified through their preferred notification method (Email or SMS).

## 📁 Project Structure

```
youtube-notification-system/
├── index.php                          # Main entry point
├── Channel/
│   └── YouTubeChannel.php            # Subject implementing the Observer pattern
├── Notification/
│   ├── Notification.php              # Notification interface
│   ├── EmailNotification.php          # Concrete email notification
│   └── SMSNotification.php            # Concrete SMS notification
├── Observer/
│   ├── Observer.php                  # Observer interface
│   ├── Subject.php                   # Subject interface
│   └── Subscriber.php                # Concrete observer (subscriber)
├── Factory/
│   ├── AbstractNotificationFactory.php  # Abstract factory interface
│   └── NotificationFactory.php        # Concrete factory implementation
└── README.md                         # This file
```

## 🏗️ Design Patterns

### Observer Pattern

**Purpose**: Define a one-to-many dependency between objects so that when one object changes state, all its dependents are notified automatically.

**Components**:
- **Subject** (`Observer/Subject.php`): Interface defining subscription operations
- **YouTubeChannel**: Concrete subject that manages observers and notifies them
- **Observer** (`Observer/Observer.php`): Interface defining the update mechanism
- **Subscriber** (`Observer/Subscriber.php`): Concrete observer that receives notifications

### Factory Pattern

**Purpose**: Provide an interface for creating objects without specifying their exact classes.

**Components**:
- **AbstractNotificationFactory** (`Factory/AbstractNotificationFactory.php`): Factory interface
- **NotificationFactory** (`Factory/NotificationFactory.php`): Concrete factory that creates notification objects based on type

## 🔧 Core Classes

### YouTubeChannel
- Implements the Subject interface
- Manages a list of subscribers
- Notifies all subscribers when a video is uploaded
- Methods:
  - `subscribe(Observer $observer)`: Add a subscriber
  - `unsubscribe(Observer $observer)`: Remove a subscriber
  - `notifyObservers(string $message)`: Notify all subscribers
  - `uploadVideo(string $title)`: Upload a video and trigger notifications

### Subscriber
- Implements the Observer interface
- Stores a name and notification strategy
- Methods:
  - `update(string $message)`: Receive and process notification

### NotificationFactory
- Creates notification objects based on type
- Supports: `'email'`, `'sms'`
- Methods:
  - `createNotification()`: Returns a Notification instance

### Notification Types
- **EmailNotification**: Sends notifications via email
- **SMSNotification**: Sends notifications via SMS

## 📋 Requirements

- PHP 8.0 or higher (uses match expression and typed properties)

## 🚀 Usage

### Basic Example

```php
<?php
require_once 'Channel/YouTubeChannel.php';
require_once 'Observer/Subscriber.php';
require_once 'Factory/NotificationFactory.php';

// Create a YouTube channel
$channel = new YouTubeChannel("TechWithFred");

// Create notification factories
$emailFactory = new NotificationFactory("email");
$smsFactory   = new NotificationFactory("sms");

// Create subscribers with different notification preferences
$alice = new Subscriber("Alice", $emailFactory->createNotification());
$bob   = new Subscriber("Bob", $smsFactory->createNotification());

// Subscribe users to the channel
$channel->subscribe($alice);
$channel->subscribe($bob);

// Upload a video - all subscribers are notified
$channel->uploadVideo("Observer & Abstract Factory in PHP");
```

### Expected Output
```
📹 TechWithFred uploaded: Observer & Abstract Factory in PHP
📧 Email: Alice → New video uploaded: Observer & Abstract Factory in PHP
📱 SMS: Bob → New video uploaded: Observer & Abstract Factory in PHP
```

## 💡 How It Works

1. **Initialization**: Create a YouTube channel and notification factories
2. **Subscription**: Create subscribers with their preferred notification method (email/SMS)
3. **Event Trigger**: When a video is uploaded, the channel notifies all subscribers
4. **Notification Delivery**: Each subscriber receives the notification through their preferred channel

## 🎓 Learning Outcomes

This project demonstrates:
- How the Observer Pattern enables loose coupling between components
- How the Factory Pattern decouples object creation from usage
- Composition over inheritance using dependency injection
- PHP type hints and modern PHP features (8.0+)
- Interface segregation and SOLID principles

## 📚 Design Pattern Benefits

### Observer Pattern
✅ Loose coupling between subject and observers  
✅ Dynamic subscription/unsubscription at runtime  
✅ Multiple observers can respond to single event  

### Factory Pattern
✅ Centralized object creation logic  
✅ Easy to add new notification types  
✅ Client code remains unchanged when adding new types  

## 🔄 Extending the System

### Adding a New Notification Type

1. Create a new class implementing the `Notification` interface:

```php
<?php
require_once 'Notification.php';

class SlackNotification implements Notification {
    public function send(string $message): void {
        echo "💬 Slack: $message\n";
    }
}
```

2. Update `NotificationFactory` to support the new type:

```php
public function createNotification(): Notification {
    return match ($this->type) {
        'email' => new EmailNotification(),
        'sms' => new SMSNotification(),
        'slack' => new SlackNotification(),  // Add this line
        default => throw new Exception("Invalid notification type")
    };
}
```

## 📝 Files Description

| File | Purpose |
|------|---------|
| `index.php` | Demonstrates the complete notification system in action |
| `YouTubeChannel.php` | Main subject class implementing Subject interface |
| `Observer.php` | Observer interface defining update contract |
| `Subject.php` | Subject interface defining subscription contracts |
| `Subscriber.php` | Concrete observer receiving notifications |
| `Notification.php` | Interface for notification types |
| `EmailNotification.php` | Concrete email notification implementation |
| `SMSNotification.php` | Concrete SMS notification implementation |
| `AbstractNotificationFactory.php` | Abstract factory interface |
| `NotificationFactory.php` | Concrete factory implementing notification creation |

## 🤝 Contributing

Feel free to fork this project, submit issues, and create pull requests for any improvements.

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Author

Created as part of the Level 2 Platform For Development Tools course.

---

**Keywords**: Design Patterns, Observer Pattern, Factory Pattern, PHP, Object-Oriented Programming, Software Architecture
