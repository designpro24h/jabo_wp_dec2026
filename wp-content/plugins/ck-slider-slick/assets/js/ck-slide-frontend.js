(function ($) {
    $(document).ready(function () {
        var slidesToShowCount = 5; // Giá trị mặc định

        if ($('body').hasClass('page_home')) {
            slidesToShowCount = 5;
        } else if ($('body').hasClass('page_location_detail')) {
            slidesToShowCount = 6; // Ví dụ: contact_us hiển thị 4 slides
        } else if ($('body').hasClass('page_amenities')) {
            slidesToShowCount = 6; // Ví dụ: about_us hiển thị 3 slides
        }


        // Hàm khởi tạo slider
        function initializeSliders() {
            // Kiểm tra và khởi tạo slider chính (slider-for)
            if ($('.slider-for').length > 0 && !$('.slider-for').hasClass('slick-initialized')) {
                $('.slider-for').slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: false,
                    fade: true,
                    asNavFor: '.slider-nav', // Kết nối với slider-nav
                    autoplay:true,
                    autoplaySpeed:5000,
                });
            }

            // Kiểm tra và khởi tạo slider thu nhỏ (slider-nav)
            if ($('.slider-nav').length > 0 && !$('.slider-nav').hasClass('slick-initialized')) {
                $('.slider-nav').slick({
                    slidesToShow: slidesToShowCount, // Số lượng slide hiển thị (có thể thay đổi)
                    slidesToScroll: 1,
                    asNavFor: '.slider-for', // Kết nối với slider-for
                    focusOnSelect: true,
                    centerMode: false,
                    centerPadding: '10px',
                    arrows: true,
                    swipeToSlide: true,
                    infinite: false
                });
            }
        }

        // Hàm xử lý khi thay đổi kích thước màn hình
        function handleResponsiveSlider() {
            if (window.matchMedia('(max-width: 768px)').matches) {
                //Trên màn hình nhỏ, ẩn slider-nav và bật dots cho slider-for
                if ($('.slider-nav').hasClass('slick-initialized')) {
                    $('.slider-nav').slick('unslick').hide();
                } else {
                    $('.slider-nav').hide();
                }

                if ($('.slider-for').hasClass('slick-initialized')) {
                    $('.slider-for').slick('slickSetOption', 'dots', true, true);
                }
            } else {
                // Trên màn hình lớn, hiển thị lại slider-nav và tắt dots cho slider-for
                if (!$('.slider-nav').hasClass('slick-initialized')) {
                    $('.slider-nav').show().slick({
                        slidesToShow: slidesToShowCount,
                        slidesToScroll: 1,
                      
                        asNavFor: '.slider-for',
                        focusOnSelect: true,
                        centerMode: false,
                        centerPadding: '10px',
                        arrows: true,
                        swipeToSlide: true,
                        infinite: false
                    });
                }

                if ($('.slider-for').hasClass('slick-initialized')) {
                    $('.slider-for').slick('slickSetOption', 'dots', false, true);
                }
            }
        }

          // Hàm điều khiển slider bằng phím mũi tên
        //   function handleArrowKeys(event) {
        //     if (event.key === "ArrowLeft") {
        //         // Nhấn phím mũi tên trái
        //         $('.slider-for').slick('slickPrev'); // Chuyển tới slide trước
        //     } else if (event.key === "ArrowRight") {
        //         // Nhấn phím mũi tên phải
        //         $('.slider-for').slick('slickNext'); // Chuyển tới slide tiếp theo
        //     }
        // }

        // Gọi hàm khởi tạo slider khi tải trang
        initializeSliders();

        // Gọi hàm responsive slider khi thay đổi kích thước màn hình
        $(window).on('resize', function () {
            handleResponsiveSlider();
        });

        // Gọi lại hàm responsive slider ngay khi trang được tải
        handleResponsiveSlider();
          // Lắng nghe sự kiện phím mũi tên trên bàn phím
        // Lắng nghe sự kiện phím mũi tên trên bàn phím
        // document.body.addEventListener("keydown", function ({ code }) {
        //     if (code === "ArrowRight") {
        //         $('.slider-for').slick('slickNext'); // Chuyển tới slide tiếp theo
        //     } else if (code === "ArrowLeft") {
        //         $('.slider-for').slick('slickPrev'); // Chuyển tới slide trước
        //     }
        // });
        

        // Kiểm tra thông tin slider (ví dụ: sử dụng getSlick)
        if ($('.slider-for').hasClass('slick-initialized')) {
            var slickInstance = $('.slider-for').slick('getSlick');
            //console.log('Thông tin slider-for:', slickInstance);
        }
        //
        document.body.addEventListener("keydown", function ({ code }) {
            // Kiểm tra xem slider đã được khởi tạo hay chưa
            if ($('.slider-for').hasClass('slick-initialized')) {
                if (code === "ArrowRight") {
                    $('.slider-for').slick('slickNext'); // Chuyển tới slide tiếp theo
                } else if (code === "ArrowLeft") {
                    $('.slider-for').slick('slickPrev'); // Chuyển tới slide trước
                }
            }
        });
        
    });
})(jQuery);