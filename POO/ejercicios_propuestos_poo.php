<?php
/**
 * Ejercicios Propuestos de Programación Orientada a Objetos en PHP
 * 
 * Este archivo contiene 10 ejercicios prácticos para practicar POO en PHP.
 * Cada ejercicio incluye:
 * - Enunciado del problema
 * - Requisitos
 * - Estructura sugerida
 * - Ejemplos de uso
 */

/**
 * Ejercicio 1: Sistema de Gestión de Mascotas
 * 
 * Crear un sistema para gestionar mascotas en una veterinaria.
 * 
 * Requisitos:
 * - Clase Mascota con propiedades: id, nombre, tipo (perro, gato, etc.), edad, peso
 * - Clase Veterinaria que gestione múltiples mascotas
 * - Métodos para agregar, buscar y listar mascotas
 * - Método para calcular el peso promedio de las mascotas
 * 
 * Estructura sugerida:
 * class Mascota {
 *     private $id;
 *     private $nombre;
 *     private $tipo;
 *     private $edad;
 *     private $peso;
 * }
 * 
 * class Veterinaria {
 *     private $mascotas = [];
 * }
 */

/**
 * Ejercicio 2: Sistema de Gestión de Películas
 * 
 * Crear un sistema para gestionar películas en una videoteca.
 * 
 * Requisitos:
 * - Clase Pelicula con propiedades: id, título, director, año, género, duración
 * - Clase Videoteca que gestione el catálogo de películas
 * - Métodos para agregar, buscar por género y ordenar por año
 * - Método para calcular la duración promedio de las películas
 * 
 * Estructura sugerida:
 * class Pelicula {
 *     private $id;
 *     private $titulo;
 *     private $director;
 *     private $anio;
 *     private $genero;
 *     private $duracion;
 * }
 * 
 * class Videoteca {
 *     private $peliculas = [];
 * }
 */

/**
 * Ejercicio 3: Sistema de Gestión de Productos
 * 
 * Crear un sistema para gestionar productos en una tienda.
 * 
 * Requisitos:
 * - Clase Producto con propiedades: id, nombre, precio, stock, categoría
 * - Clase Tienda que gestione el inventario
 * - Métodos para agregar, actualizar stock y buscar por categoría
 * - Método para calcular el valor total del inventario
 * 
 * Estructura sugerida:
 * class Producto {
 *     private $id;
 *     private $nombre;
 *     private $precio;
 *     private $stock;
 *     private $categoria;
 * }
 * 
 * class Tienda {
 *     private $productos = [];
 * }
 */

/**
 * Ejercicio 4: Sistema de Gestión de Empleados
 * 
 * Crear un sistema para gestionar empleados en una empresa.
 * 
 * Requisitos:
 * - Clase Empleado con propiedades: id, nombre, cargo, salario, departamento
 * - Clase Empresa que gestione los empleados
 * - Métodos para agregar, buscar por departamento y actualizar salario
 * - Método para calcular el salario promedio por departamento
 * 
 * Estructura sugerida:
 * class Empleado {
 *     private $id;
 *     private $nombre;
 *     private $cargo;
 *     private $salario;
 *     private $departamento;
 * }
 * 
 * class Empresa {
 *     private $empleados = [];
 * }
 */

/**
 * Ejercicio 5: Sistema de Gestión de Libros
 * 
 * Crear un sistema para gestionar libros en una biblioteca.
 * 
 * Requisitos:
 * - Clase Libro con propiedades: id, título, autor, ISBN, estado (disponible/prestado)
 * - Clase Biblioteca que gestione el catálogo
 * - Métodos para agregar, prestar, devolver y buscar por autor
 * - Método para listar libros prestados
 * 
 * Estructura sugerida:
 * class Libro {
 *     private $id;
 *     private $titulo;
 *     private $autor;
 *     private $isbn;
 *     private $estado;
 * }
 * 
 * class Biblioteca {
 *     private $libros = [];
 * }
 */

/**
 * Ejercicio 6: Sistema de Gestión de Tareas
 * 
 * Crear un sistema para gestionar tareas pendientes.
 * 
 * Requisitos:
 * - Clase Tarea con propiedades: id, título, descripción, prioridad, estado
 * - Clase GestorTareas que gestione la lista de tareas
 * - Métodos para agregar, marcar como completada y ordenar por prioridad
 * - Método para filtrar tareas por estado
 * 
 * Estructura sugerida:
 * class Tarea {
 *     private $id;
 *     private $titulo;
 *     private $descripcion;
 *     private $prioridad;
 *     private $estado;
 * }
 * 
 * class GestorTareas {
 *     private $tareas = [];
 * }
 */

/**
 * Ejercicio 7: Sistema de Gestión de Contactos
 * 
 * Crear un sistema para gestionar contactos telefónicos.
 * 
 * Requisitos:
 * - Clase Contacto con propiedades: id, nombre, teléfono, email, dirección
 * - Clase Agenda que gestione los contactos
 * - Métodos para agregar, buscar por nombre y actualizar información
 * - Método para exportar contactos a formato CSV
 * 
 * Estructura sugerida:
 * class Contacto {
 *     private $id;
 *     private $nombre;
 *     private $telefono;
 *     private $email;
 *     private $direccion;
 * }
 * 
 * class Agenda {
 *     private $contactos = [];
 * }
 */

/**
 * Ejercicio 8: Sistema de Gestión de Eventos
 * 
 * Crear un sistema para gestionar eventos y sus asistentes.
 * 
 * Requisitos:
 * - Clase Evento con propiedades: id, título, fecha, ubicación, capacidad
 * - Clase GestorEventos que gestione los eventos
 * - Métodos para agregar, registrar asistente y verificar disponibilidad
 * - Método para listar eventos por fecha
 * 
 * Estructura sugerida:
 * class Evento {
 *     private $id;
 *     private $titulo;
 *     private $fecha;
 *     private $ubicacion;
 *     private $capacidad;
 *     private $asistentes = [];
 * }
 * 
 * class GestorEventos {
 *     private $eventos = [];
 * }
 */

/**
 * Ejercicio 9: Sistema de Gestión de Notas
 * 
 * Crear un sistema para gestionar notas y etiquetas.
 * 
 * Requisitos:
 * - Clase Nota con propiedades: id, título, contenido, fecha, etiquetas
 * - Clase GestorNotas que gestione las notas
 * - Métodos para agregar, buscar por etiqueta y actualizar contenido
 * - Método para ordenar notas por fecha
 * 
 * Estructura sugerida:
 * class Nota {
 *     private $id;
 *     private $titulo;
 *     private $contenido;
 *     private $fecha;
 *     private $etiquetas = [];
 * }
 * 
 * class GestorNotas {
 *     private $notas = [];
 * }
 */

/**
 * Ejercicio 10: Sistema de Gestión de Reservas
 * 
 * Crear un sistema para gestionar reservas en un restaurante.
 * 
 * Requisitos:
 * - Clase Reserva con propiedades: id, cliente, fecha, hora, número de personas
 * - Clase Restaurante que gestione las reservas
 * - Métodos para agregar, cancelar y verificar disponibilidad
 * - Método para generar reporte de reservas por fecha
 * 
 * Estructura sugerida:
 * class Reserva {
 *     private $id;
 *     private $cliente;
 *     private $fecha;
 *     private $hora;
 *     private $numPersonas;
 *     private $estado;
 * }
 * 
 * class Restaurante {
 *     private $reservas = [];
 * }
 */

/**
 * Notas importantes para todos los ejercicios:
 * 
 * 1. Implementar constructores con validación de datos
 * 2. Usar tipos estrictos (int, string, float, array)
 * 3. Implementar manejo de errores con try-catch
 * 4. Documentar los métodos con PHPDoc
 * 5. Implementar métodos getters y setters
 * 6. Usar encapsulamiento (private, protected)
 * 7. Implementar métodos de búsqueda y filtrado
 * 8. Agregar validaciones de datos
 * 9. Implementar métodos de ordenamiento
 * 10. Agregar ejemplos de uso
 */
?> 