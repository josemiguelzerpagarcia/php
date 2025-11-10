<?php
class Coche {
    public string $marca;
    public string $color;

    public function arrancar(): string {
        return "El coche esta arrancado";
    }

    public function obtenerColor(): string {
        return $this->color;
    }
}