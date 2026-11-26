# Recorrido de los seis patrones nuevos

1. **Strategy**: `index.php` elige promoción → `acciones.php` → `RestauranteFacade::confirmar()` → `Promociones::obtener()` → `IDescuento::calcular()` → `ComandaRepository::crear()`. La base guarda subtotal, descuento y total final.
2. **Memento**: `acciones.php` llama a `CarritoCaretaker::registrar()` antes de modificar `$_SESSION['carrito']`; en Deshacer recupera una instantánea creada por `CarritoOriginator` y guardada en `CarritoMemento`.
3. **Facade**: `acciones.php` confirma y `operaciones.php` avanza o cobra mediante `RestauranteFacade`, que delega en Command/State o Factory Method/Proxy.
4. **Iterator**: `ticket.php` pide detalles al repositorio; `TicketTemplate::generar()` recorre un `DetalleCollection` que entrega `DetalleIterator`.
5. **Singleton**: `AppSettings::instancia()` brinda nombre del restaurante y moneda para los tickets; no reemplaza PDO.
6. **Template Method**: `TicketTemplate::generar()` define el algoritmo común; `TicketCliente` y `TicketCocina` personalizan encabezado, líneas y pie.

No confundir la categoría estructural/de comportamiento con las capas de la aplicación: patrones resuelven responsabilidades, PDO ejecuta SQL, formularios POST envían datos y JavaScript ofrece vista previa.
