<?php
// Se este arquivo for chamado diretamente, aborte.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Processa a requisição AJAX para filtrar os produtos.
 */
function bmd_filter_products_handler() {
    check_ajax_referer( 'bmd_filter_nonce', 'nonce' );

    if ( ! function_exists( 'wc_get_product' ) ) {
        wp_send_json_error( 'WooCommerce is not active' );
        return;
    }

    $options = get_option( 'bmd_gallery_options', [
        'products_per_page' => -1, 'products_order'    => 'date',
        'show_name'         => 1, 'show_price'        => 1,
    ]);

    $category_id = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : 'all';

    $args = [ 'post_type' => 'product', 'posts_per_page' => intval( $options['products_per_page'] ), 'post_status' => 'publish' ];

    if ( $category_id !== 'all' ) {
        $args['tax_query'] = [[ 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => intval($category_id) ]];
    }
    
    switch ( $options['products_order'] ) {
        case 'price':      $args['orderby'] = 'meta_value_num'; $args['order'] = 'ASC'; $args['meta_key'] = '_price'; break;
        case 'price-desc': $args['orderby'] = 'meta_value_num'; $args['order'] = 'DESC'; $args['meta_key'] = '_price'; break;
        case 'popularity': $args['orderby'] = 'meta_value_num'; $args['order'] = 'DESC'; $args['meta_key'] = 'total_sales'; break;
        case 'title':      $args['orderby'] = 'title'; $args['order'] = 'ASC'; break;
        default:           $args['orderby'] = 'date'; $args['order'] = 'DESC'; break;
    }
    
    $products = new WP_Query( $args );

    $html = '';
    if ( $products->have_posts() ) {
        while ( $products->have_posts() ) {
            $products->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) continue;

            $html .= '<div class="bmd-product-card">';
            $html .= '  <a href="' . esc_url( get_permalink() ) . '">';
            $html .=      $product->get_image( 'woocommerce_thumbnail' );
            if ( ! empty( $options['show_name'] ) ) {
                $html .= '<h3 class="bmd-product-title">' . esc_html( get_the_title() ) . '</h3>';
            }
            $html .= '  </a>';
            if ( ! empty( $options['show_price'] ) ) {
                $html .= $product->get_price_html();
            }
            $html .= '</div>';
        }
        wp_reset_postdata();
    } else {
        $html = '<div class="bmd-no-products"><p>' . esc_html__( 'Nenhum produto encontrado nesta categoria.', 'bmd-woo-gallery' ) . '</p></div>';
    }

    wp_send_json_success( $html );
}
add_action( 'wp_ajax_bmd_filter_products', 'bmd_filter_products_handler' );
add_action( 'wp_ajax_nopriv_bmd_filter_products', 'bmd_filter_products_handler' );

