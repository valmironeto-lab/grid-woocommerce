jQuery(document).ready(function($) {
    'use strict';

    // Manipulador de clique para os botões de filtro
    $('#bmd-gallery-container').on('click', '.filter-button', function(e) {
        e.preventDefault();

        var $this = $(this);
        var category = $this.data('category');

        if ($this.hasClass('active')) {
            return;
        }

        var $container = $('#bmd-gallery-container');
        var $grid = $container.find('.bmd-gallery-grid');
        var $loader = $container.find('.bmd-gallery-loader');

        $container.find('.filter-button').removeClass('active');
        $this.addClass('active');

        $grid.css('opacity', 0.5);
        $loader.show();

        $.ajax({
            url: bmd_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'bmd_filter_products',
                nonce: bmd_ajax_object.nonce,
                category: category,
            },
            success: function(response) {
                if (response.success) {
                    $grid.html(response.data).css('opacity', 0).animate({ opacity: 1 }, 300);
                } else {
                    $grid.html('<div class="bmd-no-products"><p>Ocorreu um erro ao filtrar os produtos.</p></div>');
                }
            },
            error: function() {
                $grid.html('<div class="bmd-no-products"><p>Ocorreu um erro de comunicação.</p></div>');
            },
            complete: function() {
                $loader.hide();
                $grid.css('opacity', 1);
            }
        });
    });
});

