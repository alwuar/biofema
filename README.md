# Biofema · Tienda en línea

Tienda en línea de **Grupo Biofema** (Yuca Film y Vita Film) hecha en Laravel 13, Blade y Tailwind CSS 4.

## Qué incluye

**Tienda**
- Home con banner administrable, cupones activos, catálogo con ficha técnica (ancho, largo, calibre y rollos por caja), marcas, Nosotros y contacto.
- Carrito en sesión, con cantidades por caja y cupones de descuento (porcentaje o monto fijo, compra mínima, mínimo de cajas, límite de usos y vigencia).
- Checkout con los datos de la orden de compra de Biofema:
  - Razón social, quién solicita, teléfono/WhatsApp y correo.
  - Entrega: recoger en planta, fletera a domicilio o fletera ocurre. Con fletera, el flete se cotiza después.
  - Factura (CFDI 4.0): RFC, razón social, C.P. fiscal, régimen fiscal, uso del CFDI y correo.
  - Forma de pago: tarjeta, transferencia u OXXO.
- Correo de confirmación al cliente y aviso al correo de pedidos de la empresa.
- Botón flotante **«¿Preguntas o cotización?»** en toda la tienda (y la página `/preguntas`). El cliente pregunta o pide precio por volumen, con producto, cajas y destino. El mensaje se guarda en el panel y llega al correo de pedidos; al responder ese correo, la respuesta le llega al cliente.

**Panel del administrador** (`/admin`)
- **Preguntas y cotizaciones**: bandeja con pestañas (pendientes, sin responder, en proceso, respondidas, cerradas), búsqueda, respuesta por correo desde el panel, botón de WhatsApp y notas internas. El menú muestra cuántas hay sin responder.
- Dashboard con ventas de la semana, pedidos nuevos, fletes por cotizar y stock bajo.
- Pedidos con búsqueda y filtros. Estados: Nuevo → Confirmado → En producción → Enviado o Listo para recoger → Entregado, además de Cotizar flete y Cancelado.
  - Al capturar el costo del flete, el pedido pasa de «Cotizar flete» a «Nuevo» y el total se recalcula.
  - Al cancelar, el stock regresa al inventario.
  - Botón para escribirle al cliente por WhatsApp.
- Productos e inventario, banners (con fechas de publicación), cupones y datos de la empresa (teléfono, correos, horarios, descripción de cada marca, datos para transferencia).
- **Envíos y tarimas** (*Panel → Envíos y tarimas*): el flete se cobra por tarima.
  - Medidas de la tarima (por omisión 120 × 100 cm, altura máxima 180 cm, 1,000 kg).
  - Medidas y peso de la caja de cada producto. El sistema calcula las cajas por tarima (cajas por cama × camas, sin pasar el peso máximo) o se fija a mano.
  - Tarifa por estado (los 32): precio por tarima a domicilio y ocurre, cobro mínimo, fletera y tiempo de entrega.
  - En el checkout el cliente elige su estado y ve el flete estimado (tarimas × precio). Si el estado no tiene tarifa, el pedido llega como «Cotizar flete» con los datos que pide la fletera: cajas, peso, medidas, valor y servicio.
- **Página Nosotros** (`/nosotros`) editable por secciones desde *Panel → Página Nosotros*: portada, historia, cifras, misión y visión, valores, línea del tiempo, planta e invitación final, con fotos opcionales. Trae textos **de ejemplo inventados** que la empresa debe reemplazar.

## Instalación

Requisitos: PHP 8.3+, Composer y Node 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # o configura MySQL en .env
php artisan migrate --seed
php artisan storage:link            # para las fotos de productos y banners
npm install
npm run build                       # o `npm run dev` mientras desarrollas
php artisan serve
```

El seeder crea el usuario administrador con `ADMIN_EMAIL` y `ADMIN_PASSWORD` del `.env`. **Cámbialos antes de publicar.**

Para que lleguen los correos, configura `MAIL_*` en `.env` y escribe el «Correo que recibe los pedidos» en *Panel → Empresa y textos*. Con `MAIL_MAILER=log` los correos solo se guardan en `storage/logs`.

## Pendiente antes de publicar

- **Productos reales.** Los 6 productos del seeder (medidas, precios y stock) son de ejemplo. Edítalos en *Panel → Productos*.
- **Datos de contacto.** Teléfono, WhatsApp, correos, la descripción de cada marca y los datos bancarios se capturan en *Panel → Empresa y contacto*.
- **Medidas y tarifas de envío.** Las medidas de caja y las tarifas de Yucatán, Campeche y Quintana Roo del seeder son de ejemplo. Los demás estados quedan «por cotizar».
- **Página Nosotros.** La historia, cifras, fechas y valores del seeder son inventados; se cambian en *Panel → Página Nosotros*.
- **Pasarela de pago.** El pedido se guarda con pago «Pendiente» y el admin lo marca como pagado. Para cobrar en línea con tarjeta u OXXO falta conectar una pasarela (Stripe, Mercado Pago, Openpay o Conekta).

## Pruebas

```bash
php artisan test
```

---
Desarrollado por [agenciavandu.com](https://agenciavandu.com)
