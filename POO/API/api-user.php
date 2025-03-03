<?php

// Realizar un Endpoint para obtener datos de un usuario con una clase
interface UserInterface {
    public function __construct(string $name, string $email, string $password);
    public function getUser();
}

class User implements UserInterface {
    public $name;
    public $email;
    public $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getUser() {
        return json_encode($this);
    }
    
}

$user = new User("John", "john@example.com", "123456");

echo $user->getUser();




?>