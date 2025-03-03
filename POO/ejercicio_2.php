<?php

// Clase padre para representar un libro
class Book {
    protected $title;
    protected $author;
    protected $description;
    protected $price;
    protected $stock;

    public function __construct(string $title, string $author, string $description, float $price, int $stock) {
        $this->title = $title;
        $this->author = $author;
        $this->description = $description;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function getBookInfo(): array {
        return [
            'title' => $this->title,
            'author' => $this->author,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock
        ];
    }
}

// Clase hija para gestionar el inventario de libros
class BookInventory extends Book {
    private $books = [];

    public function addBook(Book $book): void {
        $this->books[] = $book;
    }

    public function listBooks(): array {
        return $this->books;
    }

    public function searchByTitle(string $title): ?Book {
        foreach ($this->books as $book) {
            if (strtolower($book->title) === strtolower($title)) {
                return $book;
            }
        }
        return null;
    }

    public function updateStock(string $title, int $newStock): bool {
        foreach ($this->books as $book) {
            if (strtolower($book->title) === strtolower($title)) {
                $book->stock = $newStock;
                return true;
            }
        }
        return false;
    }
}

// Ejemplo de uso
try {
    // Crear instancia del inventario
    $inventory = new BookInventory("", "", "", 0, 0);

    // Crear algunos libros
    $book1 = new Book(
        "El Principito",
        "Antoine de Saint-Exupéry",
        "Un cuento poético que trata temas como el amor y la amistad",
        29.99,
        10
    );

    $book2 = new Book(
        "1984",
        "George Orwell",
        "Una distopía que explora el totalitarismo",
        34.99,
        15
    );

    // Agregar libros al inventario
    $inventory->addBook($book1);
    $inventory->addBook($book2);

    // Listar todos los libros
    echo "<h2>Inventario de Libros:</h2>";
    foreach ($inventory->listBooks() as $book) {
        $info = $book->getBookInfo();
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
        echo "<h3>{$info['title']}</h3>";
        echo "<p>Autor: {$info['author']}</p>";
        echo "<p>Descripción: {$info['description']}</p>";
        echo "<p>Precio: \${$info['price']}</p>";
        echo "<p>Stock: {$info['stock']}</p>";
        echo "</div>";
    }

    // Ejemplo de búsqueda
    $searchResult = $inventory->searchByTitle("El Principito");
    if ($searchResult) {
        echo "<h2>Resultado de búsqueda:</h2>";
        $info = $searchResult->getBookInfo();
        echo "<p>Libro encontrado: {$info['title']} por {$info['author']}</p>";
    }

    // Ejemplo de actualización de stock
    if ($inventory->updateStock("El Principito", 5)) {
        echo "<p>Stock actualizado exitosamente</p>";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>


