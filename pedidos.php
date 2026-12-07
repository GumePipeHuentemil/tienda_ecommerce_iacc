<?php
// Módulo de gestión de pedidos - Tienda E-commerce
function registrarPedido($clienteId, $carrito, $total) {
    if (!is_numeric($clienteId) || $clienteId <= 0) {
        return ["status" => "error", "mensaje" => "ID de cliente inválido"];
    }
    if (empty($carrito) || $total <= 0) {
        return ["status" => "error", "mensaje" => "Carrito vacío o monto inválido"];
    }
    // Simulación de registro en base de datos
    $idPedido = rand(1000, 9999);
    return [
        "status" => "ok",
        "pedido_id" => $idPedido,
        "total_pagado" => $total
    ];
}
?>
