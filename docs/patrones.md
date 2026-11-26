# Restaurante Oax — guía de patrones V3

## Cinco patrones originales

1. Decorator — `src/Decorator/`: ingredientes y precios construidos por `Catalogo`.
2. Command — `src/Command/`: `MeseroInvoker` ejecuta `PlaceOrderCommand` y `CocinaReceiver`.
3. State — `src/State/`: transición de Tomada a En cocina y luego a Lista.
4. Factory Method — `src/Factory/`: selección entre `CashPayment` y `CreditCardProxy`.
5. Proxy — `src/Proxy/`: validación de la tarjeta simulada antes de ejecutar `RealPayment`.

## Seis patrones integrados en V3

6. Facade — `src/Facade/`: `RestauranteFacade` coordina confirmar, cocina y caja.
7. Strategy — `src/Strategy/`: promociones configurables al confirmar comanda.
8. Iterator — `src/Iterator/`: recorrido de detalles en `TicketTemplate`.
9. Memento — `src/Memento/`: Deshacer del carrito antes de confirmar.
10. Singleton — `src/Singleton/`: configuración única de nombre y moneda.
11. Template Method — `src/TemplateMethod/`: ticket cliente o ticket cocina siguiendo un proceso común.
12. Composite — `src/Composite/`: `ProductoCompuesto` agrupa productos simples para formar combos y paquetes; ambos catálogos los ofrecen y el carrito calcula su precio y descripción como un solo artículo.
13. Observer — `src/Observer/`: `Pedido` notifica a `NotificadorMeseros` cuando cambia de En cocina a Lista; las notificaciones quedan guardadas para el personal. En bases existentes, ejecutar `sql/observer_notificaciones.sql`.
14. Adapter — `src/Adapter/`: `TicketPdfAdapter` transforma la salida de texto de `TicketTemplate` en un PDF descargable desde el ticket, sin dependencias externas.
15. Builder — `src/Builder/`: `PedidoEntregaBuilder` valida y ensambla destinatario, teléfono, domicilio e indicaciones para registrar pedidos listos para asignar a un repartidor. En bases existentes, ejecutar `sql/builder_pedidos_entrega.sql`.
16. Prototype — `src/Prototype/`: `Orden::duplicar()` clona los platillos decorados y sus extras para repetir un pedido propio en una comanda nueva con estado Tomada.

Más detalles y relaciones en `patrones_v3.md`. No incluye todavía login ni los otros cinco patrones previstos para el trabajo en equipo.
