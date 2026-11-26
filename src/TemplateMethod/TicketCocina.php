<?php
declare(strict_types=1);
require_once __DIR__.'/TicketTemplate.php';
final class TicketCocina extends TicketTemplate {
 protected function mostrarTotales(): bool { return false; }
 protected function encabezado(array $c):string { return "ORDEN PARA COCINA | #".(int)$c['id_comanda']."\nEstado: ".$c['estado']."\n"; }
 protected function formatearLinea(array $l):string { return '['.(int)$l['cantidad'].'] '.mb_safe_upper((string)$l['descripcion']); }
 protected function pie():string { return 'PREPARAR SEGÚN INDICACIONES'; }
}
function mb_safe_upper(string $valor):string { return function_exists('mb_strtoupper')?mb_strtoupper($valor,'UTF-8'):strtoupper($valor); }
