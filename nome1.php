<?php

// Создаём анонимный класс для представления животного
$animal = new class("Lion") {
    // Свойство для хранения вида животного
    private $species;

    // Конструктор для инициализации свойства $species
    public function __construct($species) {
        $this->species = $species;
    }

    // Метод makeSound, который выводит звук животного
    public function makeSound() {
        echo "The {$this->species} makes a roar!\n";
    }
};

// Вызываем метод makeSound у созданного объекта
$animal->makeSound(); 

// Пример с другим животным
$anotherAnimal = new class("Cat") {
    private $species;

    public function __construct($species) {
        $this->species = $species;
    }

    public function makeSound() {
        echo "The {$this->species} makes a meow!\n";
    }
};

$anotherAnimal->makeSound(); // Выведет: The Cat makes a meow!

?>