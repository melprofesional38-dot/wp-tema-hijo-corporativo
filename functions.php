<?php
/**
 * Funciones del tema hijo Corporativo.
 *
 * @package corporativo-hijo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga la hoja de estilos del tema hijo después de la del padre.
 */
function ch_cargar_estilos() {
	wp_enqueue_style(
		'corporativo-hijo',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ch_cargar_estilos' );

/**
 * Registra una categoría propia para los patrones de bloques del tema.
 */
function ch_registrar_categoria_patrones() {
	register_block_pattern_category(
		'corporativo',
		array( 'label' => __( 'Corporativo', 'corporativo-hijo' ) )
	);
}
add_action( 'init', 'ch_registrar_categoria_patrones' );

/**
 * Ajuste en el Personalizador para el número de WhatsApp del botón flotante.
 *
 * @param WP_Customize_Manager $wp_customize Gestor del Personalizador.
 */
function ch_personalizador( $wp_customize ) {
	$wp_customize->add_section(
		'ch_contacto',
		array(
			'title'    => __( 'Contacto (tema hijo)', 'corporativo-hijo' ),
			'priority' => 160,
		)
	);
	$wp_customize->add_setting(
		'ch_whatsapp',
		array(
			'default'           => '',
			'sanitize_callback' => 'ch_sanear_telefono',
		)
	);
	$wp_customize->add_control(
		'ch_whatsapp',
		array(
			'label'       => __( 'Número de WhatsApp (con indicativo, solo números)', 'corporativo-hijo' ),
			'description' => __( 'Ejemplo: 573001234567. Déjalo vacío para ocultar el botón.', 'corporativo-hijo' ),
			'section'     => 'ch_contacto',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'ch_personalizador' );

/**
 * Deja solo los dígitos del número.
 *
 * @param string $valor Valor ingresado.
 * @return string
 */
function ch_sanear_telefono( $valor ) {
	return preg_replace( '/\D/', '', (string) $valor );
}

/**
 * Muestra el botón flotante de WhatsApp si hay un número configurado.
 */
function ch_boton_whatsapp() {
	$numero = get_theme_mod( 'ch_whatsapp', '' );
	if ( empty( $numero ) ) {
		return;
	}
	printf(
		'<a class="ch-whatsapp" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a>',
		esc_url( 'https://wa.me/' . $numero ),
		esc_attr__( 'Escríbenos por WhatsApp', 'corporativo-hijo' ),
		'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7a2.8 2.8 0 0 0 1.8-1.3 2.3 2.3 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>'
	);
}
add_action( 'wp_footer', 'ch_boton_whatsapp' );
