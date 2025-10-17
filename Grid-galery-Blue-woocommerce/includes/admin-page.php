<?php
/**
 * Lógica para a página de configurações do plugin "GRid Galery Blue".
 */

if ( ! defined( 'WPINC' ) ) die;

function bmd_add_admin_menu() {
    add_menu_page( 'GRid Galery Blue', 'GRid Galery Blue', 'manage_options', 'bmd_gallery_options_page', 'bmd_render_options_page_html', 'dashicons-images-alt2', 20 );
}
add_action( 'admin_menu', 'bmd_add_admin_menu' );

function bmd_settings_api_init() {
    register_setting( 'bmd_gallery_options_group', 'bmd_gallery_options' );

    add_settings_section( 'bmd_gallery_section_display', __( 'Configurações de Exibição', 'bmd-woo-gallery' ), 'bmd_gallery_section_display_callback', 'bmd_gallery_options_page' );
    add_settings_field( 'products_per_page', __( 'Número de Produtos', 'bmd-woo-gallery' ), 'bmd_products_per_page_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_display' );
    add_settings_field( 'products_order', __( 'Ordem dos Produtos', 'bmd-woo-gallery' ), 'bmd_products_order_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_display' );
    
    add_settings_section( 'bmd_gallery_section_appearance', __( 'Aparência da Galeria', 'bmd-woo-gallery' ), 'bmd_gallery_section_appearance_callback', 'bmd_gallery_options_page' );
    add_settings_field( 'all_button_text', __( 'Texto do Botão "Todas"', 'bmd-woo-gallery' ), 'bmd_all_button_text_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_appearance' );
    add_settings_field( 'display_info', __( 'Exibir Informações', 'bmd-woo-gallery' ), 'bmd_display_info_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_appearance' );
    add_settings_field( 'title_color', __( 'Cor do Título do Produto', 'bmd-woo-gallery' ), 'bmd_title_color_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_appearance' );
    add_settings_field( 'price_color', __( 'Cor do Preço', 'bmd-woo-gallery' ), 'bmd_price_color_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_appearance' );
    add_settings_field( 'button_color', __( 'Cor do Filtro Ativo', 'bmd-woo-gallery' ), 'bmd_button_color_callback', 'bmd_gallery_options_page', 'bmd_gallery_section_appearance' );
}
add_action( 'admin_init', 'bmd_settings_api_init' );

function bmd_enqueue_color_picker( $hook_suffix ) {
    if ( 'toplevel_page_bmd_gallery_options_page' != $hook_suffix ) return;
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'bmd-admin-scripts', plugin_dir_url( __FILE__ ) . '../assets/js/admin-scripts.js', [ 'wp-color-picker' ], false, true );
}
add_action( 'admin_enqueue_scripts', 'bmd_enqueue_color_picker' );

function bmd_gallery_section_display_callback() { echo '<p>' . __( 'Defina como os produtos devem ser exibidos na galeria.', 'bmd-woo-gallery' ) . '</p>'; }
function bmd_gallery_section_appearance_callback() { echo '<p>' . __( 'Personalize a aparência dos elementos da galeria.', 'bmd-woo-gallery' ) . '</p>'; }

function bmd_products_per_page_callback() {
    $options = get_option( 'bmd_gallery_options', ['products_per_page' => -1] );
    $value = $options['products_per_page'] ?? -1;
    echo '<input type="number" name="bmd_gallery_options[products_per_page]" value="' . esc_attr( $value ) . '" /><p class="description">' . __( 'Insira o número de produtos a serem exibidos. Use -1 para mostrar todos.', 'bmd-woo-gallery' ) . '</p>';
}

function bmd_products_order_callback() {
    $options = get_option( 'bmd_gallery_options', ['products_order' => 'date'] );
    $selected = $options['products_order'] ?? 'date';
    $orders = [
        'date'       => __( 'Padrão (Data de publicação)', 'bmd-woo-gallery' ), 'title'      => __( 'Ordem Alfabética (A-Z)', 'bmd-woo-gallery' ),
        'price'      => __( 'Preço: Menor para o Maior', 'bmd-woo-gallery' ), 'price-desc' => __( 'Preço: Maior para o Menor', 'bmd-woo-gallery' ),
        'popularity' => __( 'Mais Vendidos', 'bmd-woo-gallery' ),
    ];
    echo '<select name="bmd_gallery_options[products_order]">';
    foreach ( $orders as $value => $label ) {
        echo '<option value="' . esc_attr( $value ) . '" ' . selected( $selected, $value, false ) . '>' . esc_html( $label ) . '</option>';
    }
    echo '</select>';
}

function bmd_all_button_text_callback() {
    $options = get_option( 'bmd_gallery_options', ['all_button_text' => 'Todas'] );
    $value = $options['all_button_text'] ?? 'Todas';
    echo '<input type="text" name="bmd_gallery_options[all_button_text]" value="' . esc_attr( $value ) . '" />';
}

function bmd_display_info_callback() {
    $options = get_option( 'bmd_gallery_options', ['show_name' => 1, 'show_price' => 1] );
    $show_name = $options['show_name'] ?? 1; $show_price = $options['show_price'] ?? 1;
    echo '<label><input type="checkbox" name="bmd_gallery_options[show_name]" value="1" ' . checked( 1, $show_name, false ) . ' /> ' . __( 'Exibir nome do produto', 'bmd-woo-gallery' ) . '</label><br>';
    echo '<label><input type="checkbox" name="bmd_gallery_options[show_price]" value="1" ' . checked( 1, $show_price, false ) . ' /> ' . __( 'Exibir preço do produto', 'bmd-woo-gallery' ) . '</label>';
}

function bmd_title_color_callback() {
    $options = get_option( 'bmd_gallery_options' ); $value = $options['title_color'] ?? '#333333';
    echo '<input type="text" name="bmd_gallery_options[title_color]" value="' . esc_attr( $value ) . '" class="bmd-color-picker" />';
}
function bmd_price_color_callback() {
    $options = get_option( 'bmd_gallery_options' ); $value = $options['price_color'] ?? '#1e73be';
    echo '<input type="text" name="bmd_gallery_options[price_color]" value="' . esc_attr( $value ) . '" class="bmd-color-picker" />';
}
function bmd_button_color_callback() {
    $options = get_option( 'bmd_gallery_options' ); $value = $options['button_color'] ?? '#1e73be';
    echo '<input type="text" name="bmd_gallery_options[button_color]" value="' . esc_attr( $value ) . '" class="bmd-color-picker" />';
}

function bmd_render_options_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <form action="options.php" method="post">
            <?php settings_fields( 'bmd_gallery_options_group' ); do_settings_sections( 'bmd_gallery_options_page' ); submit_button( __( 'Salvar Alterações', 'bmd-woo-gallery' ) ); ?>
        </form>
    </div>
    <?php
}

