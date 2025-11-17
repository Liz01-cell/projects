<?php

// Базовый класс Vehicle
class Vehicle {
    protected $make;   // Используем protected, чтобы дочерние классы могли получить доступ
    protected $model;

    public function __construct($make, $model) {
        $this->make = $make;
        $this->model = $model;
    }

    // Метод для вывода общей информации о транспортном средстве
    public function displayInfo() {
        echo "Vehicle: {$this->make} {$this->model}\n";
    }
}

// Класс Car, наследующий от Vehicle
class Car extends Vehicle {
    private $numberOfDoors;

    public function __construct($make, $model, $numberOfDoors) {
        // Вызываем конструктор родительского класса для инициализации $make и $model
        parent::__construct($make, $model);
        $this->numberOfDoors = $numberOfDoors;
    }

    // Переопределяем метод displayInfo
    public function displayInfo() {
        // Вызываем родительский метод для вывода общей информации
        parent::displayInfo();
        //информация о количестве дверей
        echo "Number of doors: {$this->numberOfDoors}\n";
    }
}

// Пример использования: создание автомобиля Lada Granta
$myCar = new Car("Lada", "Granta", 4);
$myCar->displayInfo();
?>