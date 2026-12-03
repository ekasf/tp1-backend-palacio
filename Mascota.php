<?php
class Mascota
{
    private int $mascota_id;
    private string $nombre;
    private string $especie;
    private int $edad;
    private string $dueno_id;

    private static array $registro = [];

    public function __construct(string $nombre, string $especie, int $edad, string $dueno_id)
    {
        $this->mascota_id = self::generarId();
        $this->setNombre($nombre);
        $this->setEspecie($especie);
        $this->setEdad($edad);
        $this->setDueno_id($dueno_id);
        self::$registro[] = $this;
    }

    public static function generarId(): int
    {
        $max = 0;
        foreach (self::$registro as $m) {
            if ($m->getMascota_id() > $max) {
                $max = $m->getMascota_id();
            }
        }
        return $max + 1;
    }

    public function getMascota_id(): int { return $this->mascota_id; }
    public function getDueno_id(): int { return $this->dueno_id; }
    public function getEdad(): int { return $this->edad; }
    public function getNombre(): string { return $this->nombre; }
    public function getEspecie(): string { return $this->especie; }

    public function setMascota_id(int $mascota_id): void { $this->mascota_id = $mascota_id; }
    public function setDueno_id(string $dueno_id): void { $this->dueno_id = $dueno_id; }

    public function setNombre(string $nombre): void
    {
        if (trim($nombre) === '') {
            throw new Exception('El nombre de la mascota no puede estar vacío.');
        }
        $this->nombre = trim($nombre);
    }

    public function setEspecie(string $especie): void
    {
        if (!in_array($especie, ['Perro','Gato','Ave','Conejo','Tortuga','Hamster','Exotico'], true)) {
            throw new Exception('La especie no esta dentro de las opciones.');
        }
        $this->especie = $especie;
    }

    public function setEdad(int $edad): void
    {
        if ($edad < 0 || $edad > 30) {
            throw new Exception('La edad de la mascota debe de ser entre 0 y 30.');
        }
        $this->edad = $edad;
    }

    public function describir(): string
    {
        return "Mascota #{$this->mascota_id}: {$this->nombre} ({$this->especie}, {$this->edad} años) — Dueño #{$this->dueno_id}";
    }
}
?>