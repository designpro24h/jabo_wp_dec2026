document.addEventListener("DOMContentLoaded", function () {
    var swiper = new Swiper(".cns-news-slider", {
        slidesPerView: 1, // Đặt mặc định 1 slide
        spaceBetween: 10,
        loop: true, // Cho phép cuộn vô tận
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: { 
                    slidesPerView: 1,  
                    slidesPerGroup: 1,  
                    spaceBetween: 10,
                    centeredSlides: true,
            },
            480: { 
                slidesPerView: 1, 
                spaceBetween: 10
            },
            768: {
                slidesPerView: 1, 
                spaceBetween: 15
            },
            1024: {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            1200: {
                slidesPerView: 3,
                spaceBetween: 32,
            },
        },
    });
});