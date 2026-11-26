<?php
declare(strict_types=1);
final class AppSettings {
 private static ?self $instancia=null;
 private function __construct() {}
 private function __clone() {}
 public function __wakeup():void { throw new LogicException('Singleton no puede restaurarse desde serialización.'); }
 public static function instancia():self { return self::$instancia ??= new self(); }
 public function restaurante():string { return 'Restaurante Oax'; }
 public function moneda():string { return 'MXN'; }
 public function nota():string { return 'Gracias por su visita.'; }
}
