<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->setYear($year);
        $this->pages = $pages;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $currentYear = (int)date("Y");
        if ($y < 1450 || $y > $currentYear) {
            $this->year = 0;
        } else {
            $this->year = $y;
        }
    }

    public function getInfo() {
        $yearText = ($this->year == 0) ? "год неизвестен" : $this->year . " г.";
        return "\"{$this->title}\", {$this->author}, {$yearText}, {$this->pages} стр.";
    }

    public function isThick() {
        return $this->pages > 500;
    }
}

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Преступление и наказание", "Ф. М. Достоевский", 1866, 608),
    new Book("Маленький принц", "А. де Сент-Экзюпери", 1943, 96),
];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}
?>
