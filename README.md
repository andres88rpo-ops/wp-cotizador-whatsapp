# 🧮 Cotizador WhatsApp para WordPress

Plugin ligero para WordPress que permite insertar una **calculadora interactiva de servicios y presupuestos** mediante el shortcode `[cotizador_whatsapp]` y enviar el resumen calculado directamente por **WhatsApp**.

![WordPress](https://img.shields.io/badge/WordPress-6.x-21759B?style=flat-square&logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php)
![Licencia](https://img.shields.io/badge/Licencia-GPLv2-green?style=flat-square)

---

## ✨ Características

- **Panel de configuración en `wp-admin`** (`Ajustes → Cotizador WhatsApp`):
  - Título personalizado, número de WhatsApp, símbolo de moneda y color principal.
  - Lista editable de servicios y precios (`Servicio | Precio`).
- **Shortcode listo para usar:** `[cotizador_whatsapp]` en cualquier página, entrada o bloque de Elementor/Gutenberg.
- **Cálculo en tiempo real** sin recargar la página y enlace automático a `wa.me` con el detalle de los servicios elegidos.
- **Buenas prácticas de WordPress:** sanitización de entradas, escape de salidas (`esc_html`, `esc_attr`), verificación de `nonce` y permisos (`manage_options`).

---

## 📸 Vista en vivo (WordPress)

![Cotizador WhatsApp en WordPress](assets/demo-cotizador.png)

---

## 🚀 Instalación rápida

1. Descarga el archivo `wp-cotizador-whatsapp.zip` (o comprime la carpeta `wp-cotizador-whatsapp`).
2. En tu WordPress ve a **Plugins → Añadir nuevo → Subir plugin** y selecciona el `.zip`.
3. Activa el plugin y configúralo en **Ajustes → Cotizador WhatsApp**.
4. Agrega el shortcode `[cotizador_whatsapp]` en la página donde quieras mostrarlo.
