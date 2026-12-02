<?php
class Fraction {
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть 0, заменён на " . self::DEFAULT_DENOMINATOR . "<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
echo "Дробь 1: $f1 (десятичная: {$f1->decimal})<br>";

$f2 = new Fraction(10, 0);
echo "Дробь 2: $f2 (десятичная: {$f2->decimal})<br>";
?>
