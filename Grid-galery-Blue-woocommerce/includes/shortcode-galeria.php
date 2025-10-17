<?php
// Se este arquivo for chamado diretamente, aborte.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Renderiza o shortcode [minha_galeria_woo].
 * @return string O HTML da galeria.
 */
function bmd_render_gallery_shortcode() {
    $options = get_option( 'bmd_gallery_options', [
        'products_per_page' => -1, 'products_order'    => 'date',
        'all_button_text'   => 'Todas', 'show_name'         => 1, 'show_price'        => 1,
    ]);

    $categories = get_terms([ 'taxonomy' => 'product_cat', 'orderby' => 'name', 'hide_empty' => true ]);

    $args = [ 'post_type' => 'product', 'posts_per_page' => intval( $options['products_per_page'] ), 'post_status' => 'publish' ];

    switch ( $options['products_order'] ) {
        case 'price':      $args['orderby'] = 'meta_value_num'; $args['order'] = 'ASC'; $args['meta_key'] = '_price'; break;
        case 'price-desc': $args['orderby'] = 'meta_value_num'; $args['order'] = 'DESC'; $args['meta_key'] = '_price'; break;
        case 'popularity': $args['orderby'] = 'meta_value_num'; $args['order'] = 'DESC'; $args['meta_key'] = 'total_sales'; break;
        case 'title':      $args['orderby'] = 'title'; $args['order'] = 'ASC'; break;
        default:           $args['orderby'] = 'date'; $args['order'] = 'DESC'; break;
    }

    $products = new WP_Query( $args );

    $gallery_html = '';
    if ( $products->have_posts() ) {
        while ( $products->have_posts() ) {
            $products->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) continue;
            
            $gallery_html .= '<div class="bmd-product-card">';
            $gallery_html .= '  <a href="' . esc_url( get_permalink() ) . '">';
            $gallery_html .=      $product->get_image( 'woocommerce_thumbnail' );
            if ( ! empty( $options['show_name'] ) ) {
                $gallery_html .= '<h3 class="bmd-product-title">' . esc_html( get_the_title() ) . '</h3>';
            }
            $gallery_html .= '  </a>';
            if ( ! empty( $options['show_price'] ) ) {
                $gallery_html .= $product->get_price_html();
            }
            $gallery_html .= '</div>';
        }
        wp_reset_postdata();
    } else {
        $gallery_html = '<div class="bmd-no-products"><p>' . esc_html__( 'Nenhum produto encontrado.', 'bmd-woo-gallery' ) . '</p></div>';
    }

    ob_start();
    ?>
    <div id="bmd-gallery-container" class="bmd-gallery-wrapper">
        <div class="bmd-gallery-filters">
            <button class="filter-button active" data-category="all"><?php echo esc_html( $options['all_button_text'] ); ?></button>
            <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
                <?php foreach ( $categories as $category ) : ?>
                    <button class="filter-button" data-category="<?php echo esc_attr( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?></button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="bmd-gallery-grid">
            <?php echo $gallery_html; ?>
        </div>
        <div class="bmd-gallery-loader" style="display: none;"><div class="bmd-spinner"></div></div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'minha_galeria_woo', 'bmd_render_gallery_shortcode' );

