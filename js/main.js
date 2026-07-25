/**
 * The Happy Oven - Main JavaScript / jQuery
 */
$(document).ready(function () {
    'use strict';

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function () {
        $('.alert-dismissible').fadeOut(400, function () {
            $(this).remove();
        });
    }, 5000);

    // Quantity controls
    $(document).on('click', '.qty-minus', function () {
        var $input = $(this).siblings('.qty-input');
        var val = parseInt($input.val(), 10) || 1;
        if (val > 1) {
            $input.val(val - 1).trigger('change');
        }
    });

    $(document).on('click', '.qty-plus', function () {
        var $input = $(this).siblings('.qty-input');
        var max = parseInt($input.attr('max'), 10) || 99;
        var val = parseInt($input.val(), 10) || 1;
        if (val < max) {
            $input.val(val + 1).trigger('change');
        }
    });

    // Add to cart (AJAX)
    $(document).on('click', '.btn-add-cart', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var productId = $btn.data('id');
        var qty = $btn.closest('form').find('.qty-input').val() || 1;

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

        $.ajax({
            url: (window.SITE_URL || '') + '/ajax/cart.php',
            method: 'POST',
            data: {
                action: 'add',
                product_id: productId,
                quantity: qty
            },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showToast(res.message || 'Added to cart!', 'success');
                    if (res.cart_count !== undefined) {
                        updateCartBadge(res.cart_count);
                    }
                } else {
                    showToast(res.message || 'Could not add to cart.', 'danger');
                }
            },
            error: function () {
                showToast('Something went wrong. Please try again.', 'danger');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="bi bi-bag-plus me-1"></i> Add to Cart');
            }
        });
    });

    // Newsletter subscribe
    $('#newsletterForm').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var email = $form.find('input[name="email"]').val();

        $.ajax({
            url: (window.SITE_URL || '') + '/ajax/newsletter.php',
            method: 'POST',
            data: { email: email },
            dataType: 'json',
            success: function (res) {
                showToast(res.message, res.success ? 'success' : 'danger');
                if (res.success) $form[0].reset();
            },
            error: function () {
                showToast('Subscription failed. Please try again.', 'danger');
            }
        });
    });

    // Confirm delete
    $(document).on('click', '[data-confirm]', function (e) {
        if (!confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    // Price range display
    $('#priceRange').on('input', function () {
        $('#priceValue').text('₹' + $(this).val());
    });

    // Smooth scroll for hero
    $('.hero-scroll').on('click', function (e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: $('#featured').offset().top - 80 }, 600);
    });

    // Form validation highlight
    $('form.needs-validation').on('submit', function (e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});

function updateCartBadge(count) {
    var $badge = $('.cart-badge');
    if (count > 0) {
        if ($badge.length) {
            $badge.text(count);
        } else {
            $('.nav-icon[title="Cart"]').append('<span class="cart-badge">' + count + '</span>');
        }
    } else {
        $badge.remove();
    }
}

function showToast(message, type) {
    type = type || 'success';
    var $toast = $('<div class="alert alert-' + type + ' alert-bakery alert-dismissible fade show position-fixed" style="top:90px;right:20px;z-index:9999;min-width:280px;box-shadow:0 4px 20px rgba(0,0,0,0.15);">' +
        message +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
    $('body').append($toast);
    setTimeout(function () {
        $toast.fadeOut(400, function () { $(this).remove(); });
    }, 3500);
}
