<?php
require_once 'models/Producto.php';
require_once 'models/Categoria.php';

$modelProducto = new Producto();
$modelCategoria = new Categoria();

$productos = $modelProducto->getProductos();
$categorias = $modelCategoria->getCategoriasTexto();

$categoriaSeleccionada = $_GET['categoria'] ?? 'Todo';

$productosFiltrados = array_filter($productos, function($p) use ($categoriaSeleccionada, $categorias) {
    if ($categoriaSeleccionada === 'Todo') return true;
    return $categorias[$p['categoria']] === $categoriaSeleccionada;
});

$categoriasMenu = array_values($categorias);
