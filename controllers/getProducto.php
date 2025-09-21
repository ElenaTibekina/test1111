<?php
require_once 'models/Producto.php';
require_once 'models/Categoria.php';

$modelProducto = new Producto();
$modelCategoria = new Categoria();

$id = $_GET['id'] ?? null;
$producto = $modelProducto->getProducto($id);

if (!$producto) {
    die("Producto no encontrado");
}

$categoriaTexto = $modelCategoria->getCategoriaTexto($producto['categoria']);
$precioTexto = $modelProducto->getPrecioTexto();
$stockTexto = $modelProducto->getStockTexto();
$entregaTexto = $modelProducto->getEntregaTexto();
