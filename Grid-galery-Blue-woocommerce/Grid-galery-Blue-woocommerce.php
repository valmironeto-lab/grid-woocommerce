<?php
/**
 * Plugin Name:       GRid Galery Blue
 * Description:       Exibe produtos do WooCommerce em uma galeria com filtro de categorias via AJAX.
 * Version:           2.0.0
 * Author:            Blue mkt digital
 * Author URI:        https://blueagenciadigital.com.br/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       bmd-woo-gallery
 * Domain Path:       /languages
 */

// Se este arquivo for chamado diretamente, aborte.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'BMD_GALLERY_VERSION', '2.0.0' );

// Carrega os arquivos do plugin de forma segura.
function bmd_include_plugin_files() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/shortcode-galeria.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/ajax-handler.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/dynamic-styles.php';

    // Carrega a página de admin apenas se estivermos no painel.
    if ( is_admin() ) {
        require_once plugin_dir_path( __FILE__ ) . 'includes/admin-page.php';
    }
}

/**
 * Função principal que inicializa o plugin.
 */
function bmd_run_gallery_plugin() {
    // 1. Verifica se o WooCommerce está ativo.
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'bmd_woocommerce_not_active_notice' );
        return;
    }

    // 2. Se o WooCommerce estiver ativo, carrega os arquivos.
    bmd_include_plugin_files();
    
    // 3. Adiciona as actions para enfileirar scripts e estilos.
    add_action( 'wp_enqueue_scripts', 'bmd_enqueue_frontend_assets' );
}
add_action( 'plugins_loaded', 'bmd_run_gallery_plugin' );

/**
 * Mostra um aviso no painel se o WooCommerce não estiver ativo.
 */
function bmd_woocommerce_not_active_notice() {
    ?>
    <div class="notice notice-error is-dismissible">
        <p><?php _e( 'O plugin "GRid Galery Blue" foi desativado porque requer que o WooCommerce esteja instalado e ativo.', 'bmd-woo-gallery' ); ?></p>
    </div>
    <?php
}

/**
 * Enfileira os scripts e estilos do frontend.
 */
function bmd_enqueue_frontend_assets() {
    // CSS
    wp_enqueue_style(
        'bmd-frontend-styles',
        plugin_dir_url( __FILE__ ) . 'assets/css/frontend-styles.css',
        [],
        BMD_GALLERY_VERSION
    );

    // JS
    wp_enqueue_script(
        'bmd-frontend-scripts',
        plugin_dir_url( __FILE__ ) . 'assets/js/frontend-scripts.js',
        [ 'jquery' ],
        BMD_GALLERY_VERSION,
        true
    );

    // Passa dados do PHP para o JavaScript de forma segura.
    wp_localize_script( 'bmd-frontend-scripts', 'bmd_ajax_object', [
        'ajax_url'    => admin_url( 'admin-ajax.php' ),
        'nonce'       => wp_create_nonce( 'bmd_filter_nonce' ),
    ] );
}

