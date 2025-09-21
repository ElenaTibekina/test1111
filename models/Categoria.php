<?php
class Categoria {
    private $categorias = [
        0 => 'Todo',
        1 => 'Arte',
        2 => 'Cerámica',
        3 => 'Textil'
    ];

    public function getCategoriasTexto(): array {
        return $this->categorias;
    }

    public function getCategoriaTexto($id): string {
        return $this->categorias[$id] ?? "Sin categoría";
    }
}
