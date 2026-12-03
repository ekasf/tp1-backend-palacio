<?php
    require_once 'Persona.php';
    class Veterinario extends Persona{
    private int $veterinario_id;
    private string $matricula;

    public function __construct(int $veterinario_id, string $nombre, string $apellido, string $email, string $matricula){
        parent::__construct($nombre, $apellido, $email);
        $this->veterinario_id = $veterinario_id;
        $this->setMatricula($matricula);
    }
    public function getVeterinario_id(): int {return $this->veterinario_id;}
    public function getMatricula(): string {return $this->matricula;}

    public function setVeterinario_id(int $veterinario_id): void {$this->veterinario_id = $veterinario_id;}
    public function setMatricula(string $matricula): void{
        if (trim($matricula) === '') {
            throw new Exception('La matrícula no puede estar vacía.');
        }
        $this->matricula = trim($matricula);
    }
    public function calcularCostoConsulta(string $especie):float{
        $costos=[
            'Perro' => 8000,
            'Gato' => 7000,
            'Ave' => 6000,
            'Conejo' => 4000,
            'Tortuga' => 5500,
            'Hamster' => 3000,
            'Exotico' => 12000,
        ];
        if (!array_key_exists($especie, $costos)){
            throw new Exception ("La especie elegida no es valida.");
        }
        return $costos[$especie];
    }
    public function describir(): string
    {
        return "Veterinario #{$this->veterinario_id}: {$this->nombre} {$this->apellido} Matrícula {$this->matricula} {$this->email}";
    }
    }
?>