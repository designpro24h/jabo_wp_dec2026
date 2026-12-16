
  ;(function ($) {
    'use strict';
    $(document).ready(function () {
      var owlInitialized = false;  // Biến kiểm tra trạng thái của OwlCarousel

      // Hàm khởi tạo OwlCarousel
      function initOwlCarousel() {
        if ($(window).width() <= 1024 && !owlInitialized) {  // Chỉ khởi tạo trên mobile
          $('.testimoy-slider').owlCarousel({
         
            margin: 15,
            stagePadding: 0,
            autoHeight: true,
            center: false,
            items: 1,
            loop: false,
            dots: true,
          });
          owlInitialized = true;  // Đánh dấu là đã khởi tạo
        }
      }

      // Hàm hủy bỏ OwlCarousel
      function destroyOwlCarousel() {
        if ($(window).width() > 1024 && owlInitialized) {  // Hủy bỏ trên màn hình lớn hơn 768px
          $('.testimoy-slider').trigger('destroy.owl.carousel');
          owlInitialized = false;  // Đánh dấu là đã hủy bỏ
        }
      }

      // Khởi tạo OwlCarousel khi trang load
      initOwlCarousel();

      // Xử lý sự kiện khi thay đổi kích thước cửa sổ
      $(window).resize(function () {
        initOwlCarousel();
        destroyOwlCarousel();
      });
    });
  })(jQuery);
