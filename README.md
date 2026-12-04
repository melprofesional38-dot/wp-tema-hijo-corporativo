# Corporativo Hijo: tema hijo de WordPress

Tema hijo de **Twenty Twenty-Four** para sitios corporativos. Sirve para personalizar la marca (colores, botones y componentes) **sin modificar el tema padre**, así el sitio puede seguir recibiendo actualizaciones de seguridad sin perder los cambios.

## Qué incluye

- **`theme.json`:** paleta de colores de la marca, ancho del contenido y estilos de enlaces y botones, todo editable desde el Editor del sitio.
- **Patrón de bloques "Servicios":** sección de 3 tarjetas con botón de contacto, disponible en el editor en la categoría *Corporativo*.
- **Botón flotante de WhatsApp:** el número se configura en **Apariencia → Personalizar → Contacto**; si se deja vacío, el botón no aparece.
- **Accesibilidad:** foco visible en enlaces y botones, y `aria-label` en el botón flotante.

## ¿Por qué un tema hijo?

Si se edita directamente el tema padre, **cada actualización borra los cambios**. Con un tema hijo, la personalización vive aparte y el padre se puede actualizar con tranquilidad, algo clave en el mantenimiento de sitios corporativos.

## Instalación

1. Ten instalado el tema **Twenty Twenty-Four**.
2. Descarga este repositorio como `.zip` (**Code → Download ZIP**).
3. En WordPress: **Apariencia → Temas → Añadir nuevo → Subir tema**.
4. Activa **Corporativo Hijo**.

## Estructura

```
wp-tema-hijo-corporativo/
├── style.css          # Cabecera del tema hijo y estilos adicionales
├── functions.php      # Carga de estilos, Personalizador y botón de WhatsApp
├── theme.json         # Paleta, tipografía y estilos globales
└── patterns/
    └── servicios.php  # Patrón de bloques "Servicios"
```

## Buenas prácticas aplicadas

- Textos traducibles (`__()`, `esc_html_e()`) con su propio *text domain*.
- Datos saneados (`sanitize_callback`) y escapados al mostrar (`esc_url`, `esc_attr`).
- Estilos globales en `theme.json` en lugar de CSS rígido.
