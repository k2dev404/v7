$(function () {
    triggerScroll();

    $(window).on('scroll', function () {
        triggerScroll();
    });

    $(document).on('click', '.mobile-header__menu, .mobile-menu__close', function () {
        $('.mobile-menu').toggleClass('active');
    });

    let gallery = $('.product__gallery');

    if (gallery.length) {

        let preview = new Swiper('.product__preview .swiper', {
            slidesPerView: 4,
            freeMode: true,
            watchSlidesProgress: true,
        });

        new Swiper('.product__photo .swiper', {
            spaceBetween: 0,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
            },
            thumbs: {
                swiper: preview,
            },
        });
    }

    Fancybox.bind('[data-fancybox]', {
        Thumbs: {
            showOnStart: false,
        },
        Toolbar: {
            display: {
                left: [],
                middle: ['prev', 'infobar', 'next'],
                right: ['close'],
            },
        },
    });

    {
        // counter

        var cartInterval = null;

        $(document).on('click', '.counter__action', function () {
            let p = $(this).closest('.counter');
            let id = p.attr('data-id');
            let plus = $(this).attr('data-operation') == 'plus';
            let input = $('input', p);
            let type = p.attr('data-type');
            let v = originalValue = parseInt(input.val());

            if (isNaN(v)) {
                v = 0;
            }

            if (plus) {
                v++;
            } else {
                v--;
            }

            if (v < 1) {
                v = 1;
            }

            input.val(v);

            if (originalValue !== v) {
                if (type === 'cart') {
                    clearInterval(cartInterval);
                    cartInterval = setTimeout(function () {
                        cart.update();
                    }, 500);
                }
            }
        });
    }

    cart.init();

    {
        $(document).on('change', '.order-option', function () {
            $.post('/order/?action=reload&ajax=y', $('.order-form').serialize(), function (json) {
                if (json.html) {
                    $('.order-form').html(json.html);

                    $('input[type="tel"]').mask('+7 (999) 999-99-99');
                }
            });
        });

        $('input[type="tel"]').mask('+7 (999) 999-99-99');
    }
    {
        $(document).on('submit', '.contact-form form', function () {
            let form = $(this);

            $('.btn', form).attr('disabled', '');

            $.post('/ajax/?action=feedback', form.serialize(), function () {
                $('input[type="tel"], input[type="email"], input[type="text"], textarea', form).val('');
                $('.message-done').show();

                $('.btn', form).removeAttr('disabled');
            });

            return false;
        });
    }
});

const cart = {
    'init': function () {
        $(document).on('submit', '.in-cart', function () {
            cart.add($(this));

            return false;
        });

        $(document).on('click', '.cart__delete', function () {
            $.post('/ajax/?action=delete', {
                'id': $(this).attr('data-id')
            }, function () {
                location.href = '?reload';
            });

            return false;
        });
    },
    'add': function (form) {
        $('.btn', form).attr('disabled', '');

        $.post('/ajax/?action=buy', form.serialize(), function (json) {
            if (json.success) {
                let layer = $('.layer-added');

                $('.layer-added__photo').html('<img src="' + json.photo + '" alt="">');

                layer.removeClass('hide');

                setTimeout(function () {
                    layer.animate({opacity: 0}, 100, function () {
                        layer.addClass('hide');
                        layer.attr('style', '');
                    });
                }, 3000);
            }

            $('.btn', form).removeAttr('disabled');

            cart.updateTotal();
        });
    },
    'updateTotal': function () {
        $.post('/ajax/?action=total', '', function (json) {
            if (json.success) {
                cart.setTotal(json.value);
            }
        });
    },
    'setTotal': function (value) {
        let common = $('.header-cart');

        if (value) {
            common.addClass('active');
            $('span', common).text(value);
        } else {
            common.removeClass('active');
        }
    },
    'update': function () {
        $.post('/ajax/?action=update', $('.cart form').serialize(), function (json) {
            if (json.sum) {
                $('.cart-total__value').html(json.sum);
            }
        });
    }
}

function triggerScroll() {
    let body = $('body');
    let scroll = $(window).scrollTop();

    if (scroll > 10) {
        body.addClass('scroll')
    } else {
        body.removeClass('scroll')
    }
}