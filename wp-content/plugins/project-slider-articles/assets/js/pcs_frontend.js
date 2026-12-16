document.addEventListener("DOMContentLoaded", function () {
    const progressCircle = document.querySelector(".autoplay-progress svg");
    const progressContent = document.querySelector(".autoplay-progress span");
    const swiperPass = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
           loop: false,     
            autoplay: {
                delay: 4000,
                disableOnInteraction: false
            },
            keyboard: {
                enabled: true,
                onlyInViewport: false,
            },
            pagination: {
                el: '.swiper-1-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            // navigation: {
            //     nextEl: '.swiper-1-next',
            //      prevEl: '.swiper-1-prev',
            // },
            breakpoints: {
                // Với màn hình dưới 768px
                0: {  // Mobile
                    slidesPerView: 1,  
                    spaceBetween: 30,
                    centeredSlides: true,
                },
                768: {
                    slidesPerView: 1,  
                    spaceBetween: 20,
                },
            },
        });
        //
});