<?php

class Libro {
    private $id;
    private $titulo;
    private $autor;
    private $isbn;
    private $cantidad;

    public function __construct($titulo = null, $autor = null, $isbn = null, $cantidad = 1) {
        // TODO: Inicializar atributos
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->isbn = $isbn;
        $this->cantidad = $cantidad;
        }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function setTitulo($titulo) {
        if($titulo == ""){
            echo "error";
        }else{
            $this->titulo=$titulo;
        }
    }

    public function getAutor() {
        return $this->autor;
    }

    public function setAutor($autor) {
        if($autor == ""){
            echo "error";
        }else{
            $this->autor=$autor;
        }
    }

    public function getIsbn() {
        return $this->isbn;
    }

    public function setIsbn($isbn) {
        if($isbn == ""){
            echo "error";
        }else{
            $this->isbn=$isbn;
        }
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function setCantidad($cantidad) {
        if($cantidad >= 0){
            $this->cantidad=$cantidad;
        }
    }
}
