<?php
/**
 * Title: Servicios (3 columnas)
 * Slug: corporativo-hijo/servicios
 * Categories: corporativo
 * Description: Sección de servicios con tres tarjetas y un botón de contacto.
 *
 * @package corporativo-hijo
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-base-2-background-color has-background" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Nuestros servicios', 'corporativo-hijo' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<?php
		$servicios = array(
			array( __( 'Asesoría', 'corporativo-hijo' ), __( 'Acompañamos a tu empresa en cada etapa del proyecto.', 'corporativo-hijo' ) ),
			array( __( 'Implementación', 'corporativo-hijo' ), __( 'Ponemos en marcha la solución con un plan claro y medible.', 'corporativo-hijo' ) ),
			array( __( 'Soporte', 'corporativo-hijo' ), __( 'Atención oportuna y seguimiento continuo después de la entrega.', 'corporativo-hijo' ) ),
		);
		foreach ( $servicios as $servicio ) :
			?>
		<!-- wp:column {"className":"ch-tarjeta","style":{"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}}},"backgroundColor":"base"} -->
		<div class="wp-block-column ch-tarjeta has-base-background-color has-background" style="padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $servicio[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html( $servicio[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contacto"><?php esc_html_e( 'Contáctanos', 'corporativo-hijo' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
