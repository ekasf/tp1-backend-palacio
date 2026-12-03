<?php
class Persona
{
    protected string $nombre;
    protected string $apellido;
    protected string $email;

    public function __construct(string $nombre, string $apellido, string $email)
    {
        $this->setNombre($nombre);
        $this->setApellido($apellido);
        $this->setEmail($email);
    }
    public function getNombre(): string {return $this->nombre;}
    public function getApellido(): string {return $this->apellido;}
    public function getEmail(): string {return $this->email;}

    public function setNombre(string $nombre): void{
        if(trim($nombre) === ''){
            throw new Exception('Faltan datos a completar.');
        }
        $this->nombre = trim ($nombre);
    }
    public function setApellido(string $apellido): void{
        if(trim($apellido) === ''){
            throw new Exception('Faltan datos a completar.');
        }
        $this->apellido = trim ($apellido);
    }
    public function setEmail(string $email): void{
        if(trim($email) === ''){
            throw new Exception('Faltan datos a completar.');
        }
        $this->email = trim ($email);
    }
    public function describir(): string{
        return "{$this->$nombre}, {$this->$apellido}, {$this->$email}";
    }
}
?>