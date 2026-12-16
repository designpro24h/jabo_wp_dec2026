(function ($) {


    $(document).ready(function () {
        $('.slider-blog').slick({
            
            infinite: false,
            loop: false,
            speed: 300,
            autoplay: true,
            autoplaySpeed: 4000,
            slidesToShow: 4,
            slidesToScroll: 1,
            lazyLoad:'ondemand',
            dots: false,
            arrows:false,
            focusOnSelect: true,
            responsive: [
              {
                breakpoint: 1024,
                settings: {
                  slidesToShow: 3,
                  slidesToScroll: 1,
                  dots: true,
                  autoplay: true,
	                autoplaySpeed: 4000,
                 
                
                }
              },
              {
                breakpoint: 600,
                settings: {
                  slidesToShow: 2,
                  slidesToScroll: 1,
                  dots: true,
                  autoplay: true,
	                autoplaySpeed: 4000,
                }
              },
              {
                breakpoint: 480,
                settings: {
                  infinite:false,
                  slidesToShow: 1.5,
                  slidesToScroll: 1,
                  dots: true,
                  autoplay: true,
	                autoplaySpeed: 4000,
                }
              }
           
            ]
          });
        

          //
          $(".prev-btn").click(function () {
            $(".slider-blog").slick("slickPrev");
            });
        
            $(".next-btn").click(function () {
                $(".slider-blog").slick("slickNext");
            });
            $(".prev-btn").addClass("slick-disabled");
            $(".slider-blog").on("afterChange", function () {
                if ($(".slick-prev").hasClass("slick-disabled")) {
                    $(".prev-btn").addClass("slick-disabled");
                } else {
                    $(".prev-btn").removeClass("slick-disabled");
                }
                if ($(".slick-next").hasClass("slick-disabled")) {
                    $(".next-btn").addClass("slick-disabled");
                } else {
                    $(".next-btn").removeClass("slick-disabled");
                }
            });
			//
			document.body.addEventListener("keydown", function ({ code }) {
				// Kiểm tra xem slider đã được khởi tạo hay chưa
				if ($('.slider-blog').hasClass('slick-initialized')) {
					if (code === "ArrowRight") {
						$(".slider-blog").slick("slickNext"); // Chuyển tới slide tiếp theo
					} else if (code === "ArrowLeft") {
						$(".slider-blog").slick("slickPrev"); // Quay lại slide trước
					}
				}
			});


       
    });
})(jQuery);
