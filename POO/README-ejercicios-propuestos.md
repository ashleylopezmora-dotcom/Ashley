# Ejercicios Propuestos en PHP 🚀

Esta colección contiene ejercicios adicionales de programación en PHP, organizados por niveles de dificultad. Los ejercicios están diseñados para complementar el aprendizaje y ofrecer nuevos desafíos.

## 📚 Estructura del Proyecto

```
.
├── README-ejercicios-propuestos.md
├── ejercicios/                    # Implementaciones de los ejercicios
│   ├── facil/                    # Ejercicios de nivel fácil
│   ├── intermedio/               # Ejercicios de nivel intermedio
│   ├── dificil/                  # Ejercicios de nivel difícil
│   └── super-dificil/           # Ejercicios de nivel super difícil
└── ejemplos/                     # Ejemplos de implementación
```

## 🎯 Niveles de Dificultad

### Nivel Fácil (3 ejercicios)
1. **Contador de Vocales**
   ```php
   function contarVocales($texto) {
       return preg_match_all('/[aeiou]/i', $texto);
   }
   ```
   - Entrada: String de texto
   - Salida: Número de vocales
   - Ejemplo: "Hola Mundo" → 4 vocales

2. **Suma de Dígitos**
   ```php
   function sumaDigitos($numero) {
       while(strlen($numero) > 1) {
           $numero = array_sum(str_split($numero));
       }
       return $numero;
   }
   ```
   - Entrada: Número entero
   - Salida: Suma reducida a un dígito
   - Ejemplo: 789 → 24 → 6

3. **Invertir Palabras**
   ```php
   function invertirPalabras($frase) {
       return implode(' ', array_reverse(explode(' ', $frase)));
   }
   ```
   - Entrada: String con palabras
   - Salida: Palabras en orden inverso
   - Ejemplo: "Hola Mundo PHP" → "PHP Mundo Hola"

### Nivel Intermedio (3 ejercicios)
1. **Validador de Contraseñas**
   - Requisitos:
     * Mínimo 8 caracteres
     * Al menos una mayúscula
     * Al menos una minúscula
     * Al menos un número
     * Al menos un carácter especial
   - Ejemplo de uso:
     ```php
     validarPassword("Abc123!@#") → true
     validarPassword("abc123") → false
     ```

2. **Calculadora de Expresiones**
   - Operaciones soportadas: +, -, *, /
   - Manejo de paréntesis
   - Precedencia de operadores
   - Ejemplo:
     ```php
     calcular("3 + (4 * 2) - 1") → 10
     calcular("10 / 2 + 3") → 8
     ```

3. **Generador de Patrones**
   - Tipos de patrones:
     * Triángulo
     * Rombo
     * Pirámide
   - Ejemplo de triángulo:
     ```
     *
     **
     ***
     ****
     ```

### Nivel Difícil (2 ejercicios)
1. **Compresión de Texto RLE**
   ```php
   function comprimirRLE($texto) {
       return preg_replace_callback(
           '/(.)\\1*/',
           function($matches) {
               return strlen($matches[0]) . $matches[1];
           },
           $texto
       );
   }
   ```
   - Entrada: String de texto
   - Salida: Texto comprimido
   - Ejemplo: "AABBBCCCC" → "2A3B4C"

2. **Juego de la Vida**
   - Reglas de Conway:
     * Supervivencia: 2 o 3 vecinos
     * Nacimiento: exactamente 3 vecinos
     * Muerte: < 2 o > 3 vecinos
   - Visualización en HTML:
     ```php
     class JuegoDeLaVida {
         private $grid = [];
         private $size;
         
         public function __construct($size) {
             $this->size = $size;
             $this->inicializar();
         }
         
         public function siguienteGeneracion() {
             // Implementación de las reglas
         }
     }
     ```

### Nivel Super Difícil (1 ejercicio)
1. **Parser JSON**
   - Características:
     * Parsing de objetos y arrays
     * Soporte para tipos básicos
     * Manejo de anidación
   - Ejemplo de uso:
     ```php
     $parser = new JSONParser();
     $resultado = $parser->parse('{"nombre": "Juan", "edad": 30}');
     // Resultado: array("nombre" => "Juan", "edad" => 30)
     ```

## 📝 Guía de Implementación

### 1. Análisis del Problema
- Identificar entradas y salidas
- Definir casos de prueba
- Establecer restricciones

### 2. Diseño de la Solución
- Pseudocódigo inicial
- Estructuras de datos necesarias
- Plan de implementación

### 3. Implementación
- Código limpio y documentado
- Manejo de errores
- Optimización cuando sea necesario

### 4. Pruebas
- Casos base
- Casos límite
- Validación de errores

## 🛠️ Herramientas Recomendadas

- IDE: Visual Studio Code, PHPStorm
- Extensiones PHP:
  * PHP Debug
  * PHP Intelephense
  * PHP CS Fixer
- Herramientas de Testing:
  * PHPUnit
  * Xdebug

## 📚 Recursos Adicionales

- [PHP Manual](https://www.php.net/manual/es/)
- [PHP The Right Way](https://phptherightway.com/)
- [PHP Standards Recommendations (PSR)](https://www.php-fig.org/psr/)

## ✅ Criterios de Evaluación

1. **Funcionalidad (40%)**
   - Cumplimiento de requisitos
   - Manejo de casos edge
   - Precisión de resultados

2. **Código (30%)**
   - Claridad y legibilidad
   - Buenas prácticas
   - Documentación

3. **Eficiencia (20%)**
   - Uso de memoria
   - Tiempo de ejecución
   - Optimización

4. **Extras (10%)**
   - Características adicionales
   - Mejoras de UI/UX
   - Innovación

## 📝 Registro de Cambios

### Versión 1.0.0 (2024-01-20)
- Implementación inicial de ejercicios propuestos
- Documentación básica
- Ejemplos de código

### Versión 1.1.0 (Planificada)
- Agregar más ejercicios
- Implementar tests automatizados
- Mejorar documentación

## 🤝 Contribución

Las contribuciones son bienvenidas. Para contribuir:

1. Fork el proyecto
2. Crea una rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE.md](LICENSE.md) para más detalles.

---
⌨️ con ❤️ por [Jose Sequera](https://github.com/DevCappa) 😊 