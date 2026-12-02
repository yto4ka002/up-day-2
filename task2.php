<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж {$this->name} (HP: {$this->hp}, уровень: {$this->level})";
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон: $dmg (осталось HP: {$this->hp})";
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Лечение на $amount HP (текущее HP: {$this->hp})";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Повышен уровень до {$this->level}";
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $target = $args[0] ?? "противник";
            $this->log[] = "Атака оружием $weapon ($target): урон $dmg";
        } else {
            echo "Такой способности нет<br>";
        }
    }

    public function printLog() {
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>";
        }
        echo "</ol>";
    }
}

$hero = new GameCharacter("Артур");
$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Орк");
$hero->attackWithMagic("Скелет");
$hero->takeDamage(35);
$hero->heal(15);
$hero->levelUp();

echo $hero . "<br>";
$hero->printLog();
?>
