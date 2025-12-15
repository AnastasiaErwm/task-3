<?php

abstract class Animal
{
    private string $name;
    private int $age;
    private string $species;

    public function __construct(string $name, int $age, string $species)
    {
        $this->name = $name;
        $this->age = $age;
        $this->species = $species;
    }

    abstract public function makeSound(): string;

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function getSpecies(): string
    {
        return $this->species;
    }
}

class Dog extends Animal
{
    private string $breed;

    public function __construct(string $name, int $age, string $breed)
    {
        parent::__construct($name, $age, "Собака");
        $this->breed = $breed;
    }

    public function makeSound(): string
    {
        return "Гав-гав!";
    }

    public function getBreed(): string
    {
        return $this->breed;
    }
}

class Cat extends Animal
{
    private string $color;

    public function __construct(string $name, int $age, string $color)
    {
        parent::__construct($name, $age, "Кошка");
        $this->color = $color;
    }

    public function makeSound(): string
    {
        return "Мяу!";
    }

    public function getColor(): string
    {
        return $this->color;
    }
}

class Zoo
{
    private array $animals = [];

    public function addAnimal(Animal $animal): void
    {
        $this->animals[] = $animal;
    }

    public function listAnimals(): void
    {
        echo "Животные в зоопарке:\n";
        
        foreach ($this->animals as $index => $animal) {
            $num = $index + 1;
            echo "{$num}. Имя: {$animal->getName()}, "
               . "Вид: {$animal->getSpecies()}, "
               . "Возраст: {$animal->getAge()} лет\n";
        }
    }

    public function animalSounds(): void
    {
        echo "\nЗвуки животных:\n";
        echo "================\n";
        
        foreach ($this->animals as $animal) {
            echo $animal->getName() . ": " . $animal->makeSound() . "\n";
        }
    }
}

echo "=== Пример использования ===\n\n";

$dog1 = new Dog("Бобик", 3, "Овчарка");
$dog2 = new Dog("Рекс", 5, "Дворняжка");
$cat1 = new Cat("Мурка", 2, "Серый");
$cat2 = new Cat("Барсик", 4, "Рыжий");

$zoo = new Zoo();

$zoo->addAnimal($dog1);
$zoo->addAnimal($dog2);
$zoo->addAnimal($cat1);
$zoo->addAnimal($cat2);

$zoo->listAnimals();

$zoo->animalSounds();

echo "\n=== Демонстрация концепций из презентации ===\n\n";

echo "1. Использование \$this:\n";
echo "   Собака {$dog1->getName()} говорит: {$dog1->makeSound()}\n";

echo "\n2. Проверка instanceof:\n";
if ($dog1 instanceof Animal) {
    echo "   ✓ {$dog1->getName()} является Animal\n";
}
if ($dog1 instanceof Dog) {
    echo "   ✓ {$dog1->getName()} является Dog\n";
}
if ($cat1 instanceof Cat) {
    echo "   ✓ {$cat1->getName()} является Cat\n";
}

echo "\n3. Модификаторы доступа:\n";
echo "   Доступ к имени через геттер: " . $dog1->getName() . "\n";
echo "   Прямой доступ к private полю невозможен (ошибка)\n";

echo "\n4. Переопределение методов:\n";
echo "   Собака говорит: {$dog1->makeSound()}\n";
echo "   Кошка говорит: {$cat1->makeSound()}\n";

echo "\n5. Абстрактные методы:\n";
echo "   Animal имеет абстрактный метод makeSound()\n";
echo "   Dog и Cat реализуют этот метод\n";

echo "\n6. Использование parent::\n";
echo "   Dog и Cat вызывают parent::__construct()\n";

echo "\n7. Наследование:\n";
echo "   Dog и Cat наследуют от Animal\n";
echo "   Dog имеет дополнительное свойство: breed\n";
echo "   Cat имеет дополнительное свойство: color\n";