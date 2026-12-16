jQuery(document).ready(function($) {
    // $('.block-loadmore').on('click', function(e) {
    //     e.preventDefault()
    //     // var $button = $(this);
    //     var button = $(this);
    //     var page = button.data('page') + 1; // Lấy trang hiện tại và tăng lên 1
    //     var category = $(this).data('category');

    //     var currentPage = parseInt(button.data('page')); // Trang hiện tại
    //     var nextPage = currentPage + 1; // Trang tiếp theo

    //     console.log('currentPage', currentPage);
    //     console.log('nextPage', nextPage); // Kiểm tra số trang tiếp theo

    //     button.addClass('loading');
       
    //         $.ajax({
    //             url: ajax_object.ajaxurl,
    //             type: 'POST',
    //             data: {
    //                 action: 'load_more_newsblog_posts',
    //                 page: nextPage, // Trang tiếp theo
    //                 category: category
    //             },
    //             success: function(response) {
    //                // console.log(response);
    //                 if (response) {
                  
    //                   $('.block-blog-grid[data-category="' + category + '"]').append(response);
                
    //                     button.data('page', nextPage);
                        
    //                     // Kiểm tra nếu không còn bài viết
    //                     if (response.trim() === '') {
    //                         button.hide(); // Ẩn nút nếu không còn bài viết
    //                     }
                     

    //                 } 
    //                 else {
    //                     console.log('No more posts to load.');
    //                     button.hide(); // Ẩn nút nếu không còn bài viết
    //                 }
    //                 button.removeClass('loading'); // Remove loading effect
    //             },
    //             error: function(xhr, status, error) {
    //                 console.log('An error occurred: ' + error);
    //                 button.removeClass('loading'); // Remove loading effect
    //             }
    //         });
       
    // });
});



