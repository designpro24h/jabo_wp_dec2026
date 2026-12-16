
    jQuery(document).ready(function ($) {
           // Xử lý sự kiện khi nhấn nút "Hủy"
    $('#ck-slider-cancel').on('click', function (e) {
        e.preventDefault();
        // Ẩn form và hiển thị nút "Tạo mới gallery"
        $('#ck-slider-gallery-form').hide();
        $('#ck-slider-create-gallery').show();
        // Đặt lại giá trị các trường nhập liệu
        $('#gallery-name').val('');
        $('#ck_slider_slicks').val('');
        $('#gallery-id').val('');
    });
    
        // Tạo gallery mới
        $('#ck-slider-create-gallery').on('click', function (e) {
            e.preventDefault();
            $('#ck-slider-gallery-form').show();
            $('#ck-slider-create-gallery').hide();
            $('#gallery-id').val(''); // Đặt lại ID khi tạo mới
        });
    
        // Nút upload media
        $('#ck-slider-upload').on('click', function (e) {
            e.preventDefault();
            var mediaUploader = wp.media({
                title: 'Chọn hình ảnh cho Gallery',
                button: { text: 'Chọn hình ảnh' },
                multiple: true
            });
    
            mediaUploader.on('select', function () {
                var attachments = mediaUploader.state().get('selection').map(function (attachment) {
                    attachment = attachment.toJSON();
                    return attachment.url;
                });
    
                var currentImages = $('#ck_slider_slicks').val();
                var newImages = currentImages ? currentImages.split(',') : [];
                newImages = newImages.concat(attachments);
    
                $('#ck_slider_slicks').val(newImages.join(','));
                renderPreview(newImages);
    
                // Đóng thư viện media sau khi chọn ảnh
                setTimeout(function() {
                    mediaUploader.close();
                }, 500);
            });
    
            mediaUploader.open();
        });
    
        function renderPreview(images) {
            var preview = $('#ck-slider-preview');
            preview.empty();
            images.forEach(function (image, index) {
                var img = new Image();
                img.src = image;
            
                img.onload = function() {
                    // Hình ảnh đã tải thành công
                    var altText = image.split('/').pop().split('.')[0];
                    preview.append(`
                        <div class="ck-slider-item" id="ck-slider-item-${index}">
                            <button class="ck-slider-remove button button-secondary" data-url="${image}" data-index="${index}">Xóa</button>
                            <img src="${image}" alt="${altText}">
                        </div>
                    `);
                };
            
                img.onerror = function() {
                    // Hình ảnh không tồn tại hoặc không thể tải
                    console.log('Hình ảnh không tồn tại:', image);
                };
            });
            //
           

           
        }
        //  // Gắn sự kiện cho nút xóa
        // Gắn sự kiện cho nút xóa sau khi thêm ảnh vào preview
    $('#ck-slider-preview').on('click', '.ck-slider-remove', function (e) {
        e.preventDefault();

        alert('xóa');
        var button = $(this);
        var imageUrl = button.data('url');
        var galleryId = $('#gallery-id').val(); // ID của gallery hiện tại
        var confirmDelete = confirm('Bạn có chắc chắn muốn xóa ảnh này không?');

        if (confirmDelete) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ck_slider_delete_image',
                    image_url: imageUrl,
                    gallery_id: galleryId,
                    _wpnonce: $('#ck_slider_nonce_field').val(),
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.data.message);
                        button.closest('.ck-slider-item').remove();
                    } else {
                        alert('Lỗi: ' + response.data.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('Đã xảy ra lỗi.');
                }
            });
        }
    });
      // Gắn sự kiện cho nút xóa
  
    
        // Lưu gallery
        
        $('#ck-slider-save').on('click', function (e) {
            e.preventDefault();
            var $button = $(this);
            $button.prop('disabled', true); // Vô hiệu hóa nút để ngăn chặn nhấn nhiều lần

            var galleryName = $('#gallery-name').val();
            var images = $('#ck_slider_slicks').val();
        
            if (!galleryName || !images) {
                alert('Vui lòng nhập đầy đủ thông tin!');
                $button.prop('disabled', false); 
                return;
            }
        
            var galleryId = $('#gallery-id').val();
            var nonce = $('#ck_slider_nonce_field').val();
            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: {
                    action: 'ck_slider_save_gallery',
                    gallery_name: galleryName,
                    images: images,
                    gallery_id: galleryId,
                    _wpnonce: nonce
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.data.message);
                        location.reload();
                        // Thực hiện các thao tác khác sau khi lưu thành công
                    } else {
                        alert(response.data.message);
                        $button.prop('disabled', false); 
                    }
                },
                error: function () {
                    alert('Đã xảy ra lỗi. Vui lòng thử lại.');
                    $button.prop('disabled', false); 
                },
                complete: function () {
                    $button.prop('disabled', false); // Kích hoạt lại nút sau khi hoàn thành
                }
            });

          
        });
        
    
        // Chỉnh sửa gallery
        $('.edit-gallery').on('click', function () {
            var galleryId = $(this).data('gallery-id');
            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: {
                    action: 'ck_slider_get_gallery_data',
                    gallery_id: galleryId
                },
                success: function (response) {
                    if (response.success) {
                        $('#gallery-name').val(response.data.name);
                        $('#ck_slider_slicks').val(response.data.images);
                        renderPreview(response.data.images.split(','));
                        $('#gallery-id').val(galleryId);  // Cập nhật gallery-id khi chỉnh sửa
                        $('#ck-slider-gallery-form').show();
                        $('#ck-slider-create-gallery').hide();
                    } else {
                        alert('Không thể tải dữ liệu.');
                    }
                }
            });
        });
    
        // Xóa hình ảnh
       // Gắn sự kiện xóa sau khi thêm ảnh vào preview
       $('.delete-gallery').on('click', function (e) {
        e.preventDefault();

        var button = $(this);
        var galleryId = button.data('gallery-id');
        var confirmDelete = confirm('Bạn có chắc chắn muốn xóa Gallery này không?');
    
        if (confirmDelete) {
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ck_slider_delete_gallery',
                    gallery_id: galleryId,
                    _wpnonce: $('#ck_slider_nonce_field').val(),
                },
                success: function (response) {
                    if (response.success) {
                        console.log(response.data.message);
                        // Xóa dòng Gallery khỏi bảng
                        button.closest('tr').remove();
                    } else {
                        alert('Lỗi: ' + response.data.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('Đã xảy ra lỗi.');
                }
            });
        }
       });
    
        // Gắn sự kiện cho nút xóa
       
        
    });
    

