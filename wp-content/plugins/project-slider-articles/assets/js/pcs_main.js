
(function() {
    "use strict";
   //  document.querySelectorAll('.elementor-lightbox').forEach(el => el.remove());
   

});

document.addEventListener("DOMContentLoaded", function() {
    // Đảm bảo Elementor Lightbox không can thiệp
    document.querySelectorAll('.glightbox').forEach(item => {
        item.removeAttribute('data-elementor-open-lightbox');
        item.removeAttribute('data-elementor-lightbox');
    });

    // const lightbox = GLightbox({
    //         selector: '.glightbox'
    //     });
    const lightboxElements = document.querySelectorAll('.glightbox');

    lightboxElements.forEach((item, index) => {
        const galleryID = item.getAttribute("data-gallery");
        GLightbox({
            selector: `[data-gallery="${galleryID}"]`
        });
    });

    });

