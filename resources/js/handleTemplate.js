import $ from 'jquery';
import Cookies from 'js-cookie';
import letterShuffle from './letterShuffle';
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
import datepicker from 'bootstrap-datepicker';

/**
 * Handle form fields.
 */
$('.datepicker').datepicker({
    format: 'yyyy-mm-dd',
    autoclose: true
});

/**
 * Handle template themes.
 */
$('.dark-mode').on('click', function () {
    $('body').removeClass('theme-light');
    $('body').addClass('theme-dark');

    Cookies.set('theme', 'dark', { expires: 30 });
});

$('.light-mode').on('click', function () {
    $('body').removeClass('theme-dark');
    $('body').addClass('theme-light');

    Cookies.set('theme', 'light', { expires: 30 });
});

/**
 * Handle mobile navigation.
 */
$('#openMobileMenu').on('click', function () {
    $('body').css('overflow', 'hidden');
    $('.mobile-menu-wrapper').fadeIn('fast');
});

$('#closeMobileMenu').on('click', function () {
    $('body').css('overflow', '');
    $('.mobile-menu-wrapper').fadeOut('fast');
});

/**
 * Handle letter shuffling elements.
 */
letterShuffle('.primary-navigation a');
letterShuffle('.shuffle');

/**
 * Related posts swiper.
 */
const relatedPostsSwiper = new Swiper('.related-posts-swiper', {
    modules: [Navigation, Pagination],
    slidesPerView: 4,
    spaceBetween: 30,
    breakpoints: {
        0: {
            slidesPerView: 2.1,
            spaceBetween: 15,
        },
        1024: {
            slidesPerView: 4,
            spaceBetween: 30,
        },
    },
    navigation: {
        nextEl: '.swiper-custom-button-next',
        prevEl: '.swiper-custom-button-prev',
    },
    pagination: {
        el: '.swiper-custom-pagination',
        clickable: true,
    },
});

/**
 * Week program swiper.
 */
const weekProgramSwiper = new Swiper('.week-program-swiper', {
    modules: [Navigation, Pagination],
    slidesPerView: 1,
    navigation: {
        nextEl: '.swiper-custom-button-next',
        prevEl: '.swiper-custom-button-prev',
    },
});

/**
 * Months swiper.
 */
const monthsSliderActiveIndex = $('.months-swiper .swiper-slide.active').data('index');
const monthSwiper = new Swiper('.months-swiper', {
    modules: [Navigation, Pagination],
    slidesPerView: monthsSliderActiveIndex,
    initialSlide: 1,
    navigation: {
        nextEl: '.swiper-custom-button-next',
        prevEl: '.swiper-custom-button-prev',
    },
});

const weekProgramSwiperMobile = new Swiper('.week-program-swiper-mob', {
    modules: [Navigation, Pagination],
    slidesPerView: 1.2,
    spaceBetween: 30,
    navigation: {
        nextEl: '.swiper-custom-button-next',
        prevEl: '.swiper-custom-button-prev',
    },
});

/**
 * Generate random track.
 */
$('body').on('click', '#generateTrack', function () {

    const button = $(this);

    $.ajax({
        url: tes.restUrl + '/tracks/random',
        type: 'GET',
        dataType: 'json',
        beforeSend: function (xhr) {
            button.prepend('<span class="loader me-2"><i class="fas fa-spinner fa-spin"></i></span>');
        },
        success: function (response) {
            $('.random-track').html(response.data);
        },
        error: function (response) {
            // Silence is golden.
        },
        complete: function () {
            button.find('.loader').remove();
        }
    });
});

$('.single-week-event').hover(function () {

    const poster = $(this).data('poster');
    $('.single-week-event-poster').attr('src', poster);
}, function () {

    const poster = $(this).data('poster');
    $('.single-week-event-poster').attr('src', poster);
});

$(document).ready(function () {

    const fragment = window.location.hash.substr(1);
    if (fragment === 'verify') {
        $('.verification-btn').trigger('click');
    }
});