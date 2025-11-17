<?php

// Класс Shape с final методом area()
class Shape {
    // Запрещаем переопределение метода area() в дочерних классах
    final public function area() {
        return 0;
    }
}

class Circle {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    // другой метод для расчета площади круга
    public function calculateArea() {
        return pi() * ($this->radius * $this->radius);
    }

    // Метод, который использует final метод родительского класса 
    public function getAreaFromParent() {
        // Создаем временный объект Shape, чтобы вызвать его final метод area()
        $tempShape = new Shape();
        return $tempShape->area(); // Вернет 0
    }
}

// Пример использования
$circle = new Circle(5);
echo "Area calculated in Circle class: " . $circle->calculateArea() . "\n"; // Выведет площадь круга
echo "Area from final parent method: " . $circle->getAreaFromParent() . "\n"; // Выведет 0

?>