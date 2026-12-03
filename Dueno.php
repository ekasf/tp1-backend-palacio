<?php
require_once 'Persona.php';

class Dueno extends Persona
{
    private int $dueno_id;
    private string $telefono;

    private static array $registro = [];

    public function __construct(string $nombre, string $apellido, string $email, string $telefono)
    {
        parent::__construct($nombre, $apellido, $email);
        $this->dueno_id = self::generarId();
        $this->setTelefono($telefono);
        self::$registro[] = $this;
    }

    public static function generarId(): int
    {
        $max = 0;
        foreach (self::$registro as $d) {
            if ($d->getDueno_id() > $max) {
                $max = $d->getDueno_id();
            }
        }
        return $max + 1;
    }

    public function getDueno_id(): int { return $this->dueno_id; }
    public function getTelefono(): string { return $this->telefono; }

    public function setDueno_id(int $dueno_id): void { $this->dueno_id = $dueno_id; }

    public function setTelefono(string $telefono): void
    {
        if (!preg_match('/^[0-9]+$/', $telefono)) {
            throw new Exception('Telefono solo puede contener numeros.');
        }
        $this->telefono = $telefono;
    }

    public function describir(): string
    {
        return "Dueño #{$this->dueno_id} {$this->nombre} {$this->apellido} Tel: {$this->telefono} {$this->email}";
    }
}
?>