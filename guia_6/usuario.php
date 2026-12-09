<?php
declare(strict_types=1);

class usuario {
    //Propiedades privadas (ocultacion y encapsulamiento)
    private string $nombre;
    private string $email;

    public function __construct(string $nombre, string $email){
        $this->nombre = $nombre;
        $this->setEmail($email);     
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        if (!filter_var($email, FILTER_VALDATE_EMAIL)) {
            throw new InvaliArgumentException("formato de email invalido");
        }
        $this->email =$email;
    }
}

//Instanciacion del objeto
$usuario = new Usuario("carlos gomez", "carlos.gomez@sena.edu.co");
echo "usuario registrado:" . $usuario=>getNombre() . "(" . $usuario=>getEmail() .   ")";
?>