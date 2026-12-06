<?php
declare(strict_types=1);

final class Pedido
{
    public function __construct(
        private string $descripcion,
        private string $tipo,
        private string $producto,
        private int $unidades,
        private string $observaciones = ''
    ) {
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getProducto(): string
    {
        return $this->producto;
    }

    public function getUnidades(): int
    {
        return $this->unidades;
    }

    public function getObservaciones(): string
    {
        return $this->observaciones;
    }

    public function coincideCon(string $termino): bool
    {
        if ($termino === '') {
            return true;
        }

        $campos = [$this->descripcion, $this->tipo, $this->producto, $this->observaciones];
        foreach ($campos as $campo) {
            if (stripos($campo, $termino) !== false) {
                return true;
            }
        }

        return false;
    }
}
