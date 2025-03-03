<?php

interface UserInterface
{
    public function __construct(string $name, string $email, string $password);
    public function getUser();
}

class User implements UserInterface
{
    public $name;
    public $email;
    public $password;

    public function __construct($name, $email, $password)
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getUser()
    {
        return json_encode($this);
    }
}



// Crear un formulario para crear un usuario

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // Si el metodo es post
    if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {
        $name = $_POST['name']; // Recuperar el nombre del formulario
        $email = $_POST['email']; // Recuperar el email del formulario
        $password = $_POST['password']; // Recuperar la contraseña del formulario

        $user = new User($name, $email, $password); // Crear un nuevo usuario

        echo $user->getUser(); // Mostrar el usuario
    }
}




?>

<form action="http://localhost/backend-php/POO/ejercicio_1.php" method="post">
    <input type="text" name="name" placeholder="Nombre">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Crear Usuario</button>
</form>