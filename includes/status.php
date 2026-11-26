<?php
function estadoClase(string $estado): string {
    return match ($estado) { 'Tomada' => 'estado-recibida', 'En cocina' => 'estado-preparando', 'Lista' => 'estado-lista', default => '' };
}
function estadoEtiqueta(string $estado): string {
    return match ($estado) { 'Tomada' => 'Recibida', 'En cocina' => 'En preparación', 'Lista' => 'Lista para entregar', default => $estado };
}
