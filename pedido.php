<?php

class Pedido
{
    public $descpedido;
    public $tipopedido;
    public $producto;
    public $unidades;
    public $observaciones;

    public function __construct(
        $descripcionpedido,
        $tipopedido,
        $producto,
        $unidades,
        $observaciones
    )
    {
        $this->descpedido = $descripcionpedido;
        $this->tipopedido = $tipopedido;
        $this->producto = $producto;
        $this->unidades = $unidades;
        $this->observaciones = $observaciones;
    }

    public function mostrarpedido()
    {
        return "Producto: "
        . $this->producto .
        "Unidades: "
        . $this->unidades;
    }

}

?>