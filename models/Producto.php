<?php
class Producto {
    private $producto;

    public function __construct() {}

    public function getProductos(): array {
        $json = file_get_contents(__DIR__ . '/../data/productos.json');
        return json_decode($json, true);
    }

    public function getProducto($id): ?array {
        $productos = $this->getProductos();
        foreach ($productos as $p) {
            if ($p['id'] == $id) {
                $this->producto = $p;
                return $p;
            }
        }
        return null;
    }

    public function setProducto(array $producto): void {
        $this->producto = $producto;
    }

    public function getEntregaTexto(): string {
        $entrega = new DateTime($this->producto['fecha_entrega']);
        return $entrega->format('d.m.Y');
    }

    public function getStockTexto(): string {
        return $this->producto['stock'] ? "Disponible" : "Agotado";
    }

    public function getPrecioTexto(): string {
        return "$" . number_format($this->producto['precio'], 0, ',', '.');
    }
}
