<?php
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return "[" . date("d.m.Y H:i:s") . "] " . $text;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    abstract public function send($message);

    public function log($message) {
        echo "Лог [" . $this->getChannel() . " -> {$this->recipient}]: " . $this->format($message) . "<br><br>";
    }
}

class EmailNotification extends Notification {
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Email";
    }
}

class SmsNotification extends Notification {
    public function send($message) {
        echo "SMS на номер {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "SMS";
    }
}

class PushNotification extends Notification {
    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Push";
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        if ($channel instanceof Notifiable) {
            $channel->send($message);
            $channel->log($message);
        }
    }
}

$channels = [
    new EmailNotification("student@mail.ru"),
    new SmsNotification("+79001234567"),
    new PushNotification("user_igor"),
];

notifyAll($channels, "Завтра переносится пара по информатике");

Notification::$uppercase = true;
echo "<strong>С включённым uppercase:</strong><br>";
notifyAll($channels, "Завтра переносится пара по информатике");
?>
