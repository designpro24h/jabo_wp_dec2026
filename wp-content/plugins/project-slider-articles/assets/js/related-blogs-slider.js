document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".related-news-slider", {
        slidesPerView: 3,
        spaceBetween: 32,
        loop: false,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
                slidesPerGroup: 1,  
                 spaceBetween: 16, 
               
             },
             768: { // iPad dọc (tablet nhỏ)
                slidesPerView: 1.5,
                spaceBetween: 20,
            },
            1024: { // iPad ngang (tablet)
                slidesPerView: 2,
                spaceBetween: 24,
            },
            1200: { // Desktop lớn (>=1200px)
                slidesPerView: 3,
                spaceBetween: 32,
            },
           
           
           

        },
    });
});
    