(function ($) {
    $(document).ready(function () {
       
      
        $('#pricing-form').submit(function(e) {
            e.preventDefault(); // Prevent default form submission
    
            var form = $(this);
            var formData = form.serialize(); // Serialize form data
            
            console.log('Đã click');

            $.ajax({
                type: 'POST',
                url: ajaxurl, // AJAX URL provided by WordPress
                data: formData + '&action=unique_pricing_save_item', // Add action parameter
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message); // Hiển thị thông báo thành công
                       form.trigger('reset'); // Reset tất cả các trường trong form
                       location.reload(); // Tải lại trang để cập nhật danh sách
                    } else {
                        alert(response.data.message); // Show error message
                    }
                },
                error: function() {
                    alert('Error: Unable to submit the form. Please try again.');
                }
            });
        });
        //
        // Xử lý khi click vào nút "Delete"
    $(document).on('click', '.delete-item', function(e) {
        e.preventDefault(); // Ngừng hành động mặc định

        var itemId = $(this).data('id'); // Lấy ID của item từ thuộc tính data-id

        if (confirm('Are you sure you want to delete this item?')) {
            $.ajax({
                type: 'POST',
                url: ajaxurl, // Dùng ajaxurl đã được khai báo ở trên
                data: {
                    action: 'unique_pricing_delete_item', // Chỉ định action
                    id: itemId // ID của item cần xóa
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message); // Thông báo thành công
                        location.reload(); // Tải lại trang để cập nhật danh sách
                    } else {
                        alert(response.message); // Thông báo lỗi
                    }
                },
                error: function() {
                    alert('Lỗi: Không thể xóa item. Vui lòng thử lại.');
                }
            });
        }
    });

        //
        $('.custom-pricing-item').on('click', function () {
            const content = $(this).next('.custom-pricing-content');
            const arrow = $(this).find('.custom-pricing-arrow');

            if (content.hasClass('show')) {
                content.removeClass('show');
                arrow.removeClass('open');
            } else {
                content.addClass('show');
                arrow.addClass('open');
            }
        });
    });
})(jQuery);
