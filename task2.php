<?php
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "<strong>Чек:</strong><br>";
        foreach ($this->items as $item) {
            $item->printInfo();
        }
        $total = $this->getTotal();
        echo "Количество товаров: " . $this->getCount() . "<br>";
        echo "Сумма: {$total} руб.<br>";

        if ($total > 10000) {
            $discount = $total * 0.05;
            $finalTotal = $total - $discount;
            echo "Скидка 5%: -{$discount} руб.<br>";
            echo "Итого со скидкой: {$finalTotal} руб.<br>";
        }
    }
}

$cart = new Cart();
$cart->addProduct(new Product("Клавиатура", 3500));
$cart->addProduct(new Product("Мышь", 1800));
$cart->addProduct(new Product("Монитор", 12000));
$cart->addProduct(new Product("Коврик", 700));

$cart->printReceipt();
echo "<br>Всего создано корзин: " . Cart::$totalCarts;
?>
