<?php

class Usuario {
    private $id;
    private $nombre;
    private $email;
    private $telefono;

    public function __construct($nombre = null, $email = null, $telefono = null) {
        // TODO: Inicializar atributos
        $this->nombre = $nombre;
        $this->email=$email;
        $this->telefono=$telefono;
    }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        if($nombre == ""){
            echo "error, nombre vacio";
        }else{
            $this->nombre=$nombre;
        }
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        if($email==""){
            echo "error,email vacio";
        }else{
            $this->email=$email;
        }
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        if($telefono==""){
            echo "error,campo vacio";
        }else{
            $this->telefono=$telefono;
        }
    }
}
