<?php
/**
 * Plugin Name:       Cotizador WhatsApp
 * Plugin URI:        https://github.com/andres88rpo-ops/wp-cotizador-whatsapp
 * Description:       Calculadora interactiva de servicios y presupuestos con envío directo de la cotización por WhatsApp. Ideal para clínicas, agencias y negocios de servicios.
 * Version:           1.0.0
 * Author:            Andres Restrepo
 * License:           GPL v2 or later
 * Text Domain:       wp-cotizador-whatsapp
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WPCW_VERSION', '1.0.0' );
define( 'WPCW_OPTION_KEY', 'wpcw_settings' );

/**
 * Valores por defecto al activar el plugin.
 */
function wpcw_default_settings() {
    return array(
        'whatsapp'  => '573001234567',
        'titulo'    => 'Cotiza tu servicio en segundos',
        'moneda'    => '$',
        'color'     => '#143D2B',
        'servicios' => "Valoración inicial | 80000\nLimpieza profesional | 150000\nDiseño de sonrisa (evaluación) | 120000\nBlanqueamiento dental | 350000",
    );
}

register_activation_hook( __FILE__, function () {
    if ( false === get_option( WPCW_OPTION_KEY ) ) {
        add_option( WPCW_OPTION_KEY, wpcw_default_settings() );
    }
} );

/**
 * Menú en wp-admin (Ajustes -> Cotizador WhatsApp).
 */
add_action( 'admin_menu', function () {
    add_options_page(
        'Cotizador WhatsApp',
        'Cotizador WhatsApp',
        'manage_options',
        'wp-cotizador-whatsapp',
        'wpcw_render_admin_page'
    );
} );

function wpcw_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( isset( $_POST['wpcw_save'] ) && check_admin_referer( 'wpcw_save_settings', 'wpcw_nonce' ) ) {
        $nuevo = array(
            'whatsapp'  => preg_replace( '/[^0-9]/', '', sanitize_text_field( wp_unslash( $_POST['whatsapp'] ?? '' ) ) ),
            'titulo'    => sanitize_text_field( wp_unslash( $_POST['titulo'] ?? '' ) ),
            'moneda'    => sanitize_text_field( wp_unslash( $_POST['moneda'] ?? '$' ) ),
            'color'     => sanitize_hex_color( wp_unslash( $_POST['color'] ?? '#143D2B' ) ) ?: '#143D2B',
            'servicios' => sanitize_textarea_field( wp_unslash( $_POST['servicios'] ?? '' ) ),
        );
        update_option( WPCW_OPTION_KEY, $nuevo );
        echo '<div class="notice notice-success is-dismissible"><p>Configuración guardada correctamente.</p></div>';
    }

    $opts = wp_parse_args( get_option( WPCW_OPTION_KEY, array() ), wpcw_default_settings() );
    ?>
    <div class="wrap">
        <h1>🧮 Cotizador WhatsApp</h1>
        <p>Usa el shortcode <code>[cotizador_whatsapp]</code> en cualquier página o entrada para mostrar la calculadora.</p>
        <form method="post">
            <?php wp_nonce_field( 'wpcw_save_settings', 'wpcw_nonce' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="wpcw_titulo">Título del cotizador</label></th>
                    <td><input id="wpcw_titulo" name="titulo" type="text" class="regular-text" value="<?php echo esc_attr( $opts['titulo'] ); ?>" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="wpcw_whatsapp">Número de WhatsApp (con indicativo)</label></th>
                    <td>
                        <input id="wpcw_whatsapp" name="whatsapp" type="text" class="regular-text" value="<?php echo esc_attr( $opts['whatsapp'] ); ?>" placeholder="573001234567" required>
                        <p class="description">Solo números, incluyendo código de país (ej. 57 para Colombia).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="wpcw_moneda">Símbolo de moneda</label></th>
                    <td><input id="wpcw_moneda" name="moneda" type="text" class="small-text" value="<?php echo esc_attr( $opts['moneda'] ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="wpcw_color">Color principal</label></th>
                    <td><input id="wpcw_color" name="color" type="color" value="<?php echo esc_attr( $opts['color'] ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="wpcw_servicios">Lista de servicios (uno por línea)</label></th>
                    <td>
                        <textarea id="wpcw_servicios" name="servicios" rows="7" class="large-text code"><?php echo esc_textarea( $opts['servicios'] ); ?></textarea>
                        <p class="description">Formato: <code>Nombre del servicio | Precio</code> (sin puntos ni comas en el precio).</p>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <button type="submit" name="wpcw_save" class="button button-primary">Guardar cambios</button>
            </p>
        </form>
    </div>
    <?php
}

/**
 * Carga de CSS y JS solo cuando se usa el shortcode.
 */
add_action( 'wp_enqueue_scripts', function () {
    wp_register_style( 'wpcw-style', plugins_url( 'assets/css/cotizador.css', __FILE__ ), array(), WPCW_VERSION );
    wp_register_script( 'wpcw-script', plugins_url( 'assets/js/cotizador.js', __FILE__ ), array(), WPCW_VERSION, true );
} );

/**
 * Shortcode [cotizador_whatsapp].
 */
add_shortcode( 'cotizador_whatsapp', function () {
    $opts = wp_parse_args( get_option( WPCW_OPTION_KEY, array() ), wpcw_default_settings() );
    $lineas = array_filter( array_map( 'trim', explode( "\n", $opts['servicios'] ) ) );
    $items  = array();

    foreach ( $lineas as $linea ) {
        $partes = array_map( 'trim', explode( '|', $linea ) );
        if ( count( $partes ) >= 2 && is_numeric( $partes[1] ) ) {
            $items[] = array(
                'nombre' => $partes[0],
                'precio' => (float) $partes[1],
            );
        }
    }

    wp_enqueue_style( 'wpcw-style' );
    wp_enqueue_script( 'wpcw-script' );

    ob_start();
    ?>
    <div class="wpcw-card" style="--wpcw-accent: <?php echo esc_attr( $opts['color'] ); ?>;"
         data-whatsapp="<?php echo esc_attr( $opts['whatsapp'] ); ?>"
         data-moneda="<?php echo esc_attr( $opts['moneda'] ); ?>">
        <div class="wpcw-header">
            <h3><?php echo esc_html( $opts['titulo'] ); ?></h3>
            <p>Selecciona los servicios que necesitas y envía tu cotización al instante.</p>
        </div>

        <div class="wpcw-list">
            <?php foreach ( $items as $idx => $item ) : ?>
                <label class="wpcw-item">
                    <span class="wpcw-item-left">
                        <input type="checkbox" class="wpcw-check"
                               data-nombre="<?php echo esc_attr( $item['nombre'] ); ?>"
                               data-precio="<?php echo esc_attr( $item['precio'] ); ?>">
                        <span><?php echo esc_html( $item['nombre'] ); ?></span>
                    </span>
                    <strong class="wpcw-price"><?php echo esc_html( $opts['moneda'] . number_format( $item['precio'], 0, ',', '.' ) ); ?></strong>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="wpcw-client">
            <input type="text" class="wpcw-nombre" placeholder="Tu nombre (opcional)">
        </div>

        <div class="wpcw-footer">
            <div class="wpcw-total-box">
                <span>Total estimado</span>
                <strong class="wpcw-total"><?php echo esc_html( $opts['moneda'] ); ?>0</strong>
            </div>
            <button type="button" class="wpcw-send-btn" disabled>💬 Enviar por WhatsApp</button>
        </div>
    </div>
    <?php
    return ob_get_clean();
} );
