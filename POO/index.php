<?php

class Person { // Clase
    public $name; // Atributo
    public $age; // Atributo

    public function sayHello() { // Método
        echo "Hello, my name is " . $this->name . " and I am " . $this->age . " years old.";
    }
}

$person = new Person(); // Instancia de la clase
$person->name = "Juan"; // Asignación de un valor al atributo
$person->age = 20; // Asignación de un valor al atributo

$person->sayHello(); // Llamada al método


?>

<br>
<br>

<?php


class Car { // Clase
    public $brand; // Atributo
    public $model; // Atributo
    public $year; // Atributo

    public function __construct($brand, $model, $year) { // Constructor
        $this->brand = $brand; // Asignación de un valor al atributo
        $this->model = $model; // Asignación de un valor al atributo
        $this->year = $year; // Asignación de un valor al atributo
    }

    public function getInfo() { // Método
        return "The car is a " . $this->brand . " " . $this->model . " from " . $this->year;
    }

    public function __destruct() { // Destructor
        echo "The car is being destroyed";
    }
    
}

$car = new Car("Toyota", "Corolla", 2020);

echo $car->getInfo();

?>

<br>
<br>

<?php

 // Herencia en php

 class Animal {
    public $name;
    public $color;
    
    public function __construct($name, $color) {
        $this->name = $name;
        $this->color = $color;
    }
    
    
 }

 class Dog extends Animal {
    public function bark() {
        echo "Woof! My name is " . $this->name . " and my color is " . $this->color;
    }
 }

 $dog = new Dog("Buddy", "Brown");

 $dog->bark();
 
?>

<br>
<br>

<?php

// Polimorfismo en php

class Animals {
    public function makeSound() {
        echo "The animal makes a sound <br>";
    }
}

class Dogs extends Animals {
    public function makeSound() {
        echo "Woof! <br>";
    }
}

class Cat extends Animals {
    public function makeSound() {
        echo "Meow! <br>";
    }
}

$animal = new Animals();
$dog = new Dogs();
$cat = new Cat();

$animal->makeSound();
$dog->makeSound();
$cat->makeSound();

?>

<br>
<br>

<?php

// Encapsulamiento en php


class Persons {
    private $name;
    private $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function getName() {
        return $this->name . " is a person<br>";
    }
    
    public function getAge() {
        return $this->age;
    }
}

$person = new Persons("John", 20);

echo $person->getName();
echo $person->getAge();

?>

<br>
<br>

<?php

// abstract class en php

abstract class phone {
    public abstract function call();
    public abstract function sms();
}

class Iphone extends phone {
    public function call() {
        echo "Calling... <br>";
    }
    public function sms() {
        echo "Sending SMS... <br>";
    }
}

$iphone = new Iphone();
$iphone->call();
$iphone->sms();
?>  

<br>
<br>

<?php

// interfaces en php

interface books {
    public function read();
    public function write();
}

class MyBooks implements books {
    public function read() {
        echo "Reading... <br>";
    }
    public function write() {
        echo "Writing... <br>";
    }
}

$myBook = new MyBooks();
$myBook->read();
$myBook->write(); 

?>

<br>
<br>

<?php


