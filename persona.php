<?php
session_start();

class Persona {
    // Atributos
    private $nombre;
    private $apellido;
    private $fechaNacimiento;
    private $edad;
    private $email;
    private $telefono;
    private $genero;

    public function __construct($nombre, $apellido, $fechaNacimiento, $email, $telefono, $genero) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->genero = $genero;
        $this->calcularEdad();
    }

    // Método para calcular la edad
    public function calcularEdad() {
        try {
            $fechaNac = new DateTime($this->fechaNacimiento);
            $hoy = new DateTime();
            $diferencia = $fechaNac->diff($hoy);
            $this->edad = $diferencia->y;
        } catch (Exception $e) {
            $this->edad = null;
        }
    }

    // Getters
    public function getNombre() { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
    public function getNombreCompleto() { return trim($this->nombre . " " . $this->apellido); }
    public function getFechaNacimiento() { return $this->fechaNacimiento; }
    public function getEdad() { return $this->edad; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getGenero() { return $this->genero; }

    public function getGeneroTexto() {
        switch($this->genero) {
            case 'masculino': return 'Masculino';
            case 'femenino': return 'Femenino';
            default: return 'Otro';
        }
    }

    // Métodos de actividades
    public function comer() { return ["actividad" => "comiendo", "persona" => $this->getNombreCompleto()]; }
    public function caminar() { return ["actividad" => "caminando", "persona" => $this->getNombreCompleto()]; }
    public function hablar() { return ["actividad" => "hablando", "persona" => $this->getNombreCompleto()]; }
    public function dormir() { return ["actividad" => "durmiendo", "persona" => $this->getNombreCompleto()]; }
    public function estudiar() { return ["actividad" => "estudiando", "persona" => $this->getNombreCompleto()]; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $genero = $_POST['genero'] ?? '';

    $persona = new Persona($nombre, $apellido, $fecha, $email, $telefono, $genero);
    $_SESSION['persona'] = serialize($persona);

    echo"Persona creada correctamente.";
}else {
    echo "no se pudo crear a la persona.";
}
?>
