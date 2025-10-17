<?php
// Se este arquivo for chamado diretamente, aborte.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Gera o CSS customizado com base nas opções salvas e o injeta no cabeçalho do site.
 */
function bmd_output_dynamic_styles() {
    $options = get_option( 'bmd_gallery_options', [
        'title_color'  => '#333333', 'price_color'  => '#1e73be', 'button_color' => '#1e73be',
    ]);

    $title_color  = sanitize_hex_color( $options['title_color'] ?? '#333333' );
    $price_color  = sanitize_hex_color( $options['price_color'] ?? '#1e73be' );
    $button_color = sanitize_hex_color( $options['button_color'] ?? '#1e73be' );

    $custom_css = "
        <style type='text/css'>
            #bmd-gallery-container .bmd-product-title {
                color: {$title_color} !important;
            }
            #bmd-gallery-container .bmd-product-card .price,
            #bmd-gallery-container .bmd-product-card .price .amount {
                color: {$price_color} !important;
            }
            #bmd-gallery-container .bmd-gallery-filters .filter-button.active {
                background-color: {$button_color} !important;
                border-color: {$button_color} !important;
                color: #fff !important;
            }
            .bmd-gallery-grid .bmd-no-products {
                grid-column: 1 / -1;
                text-align: center;
            }
        </style>
    ";
    echo $custom_css;
}
add_action( 'wp_head', 'bmd_output_dynamic_styles' );

