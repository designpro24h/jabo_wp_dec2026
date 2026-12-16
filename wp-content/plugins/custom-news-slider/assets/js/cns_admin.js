jQuery(document).ready(function ($) {
    $('#cns_upload_btn').click(function (e) {
        e.preventDefault();

        var mediaUploader;
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media({
            title: 'Select Image',
            button: { text: 'Use this image' },
            multiple: false
        });

        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#cns_thumbnail').val(attachment.url);
            $('#cns_preview').attr('src', attachment.url).show();
        });

        mediaUploader.open();
    });
});
