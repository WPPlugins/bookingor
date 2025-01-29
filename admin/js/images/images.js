(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();

        function removeIcon() {
            $(this).hide();
            var answer = confirm('Are you sure?');
            if (answer === true) {
                var src = $('.del-icon').attr('data-src');
                $('.del-icon').attr('src', src);
                $(this).prev().prev().val('');
            } else {
                $(this).hide();
            }
            return false;
        }

        /**
         * Uploads an icon.
         *
         * @param {Event} e The event.
         *
         * @returns {boolean} False.
         */
        function upload_icon(e) {
            e.preventDefault();
            var button = $(this),
                custom_uploader = wp.media({
                    title: 'Insert Image or Icon',
                    library: {
                        type: 'image'
                    },
                    button: {
                        text: 'Use this image'
                    },
                    
                    multiple: false
                }).on('select', function () {
                    var attachment = custom_uploader.state().get('selection').first().toJSON();
                    $('#bkinz-category-icon').attr('src', attachment.url);
                    $('#staff-icon-id').attr('src', attachment.url);
                    $('#bkinz-staff-img-add').attr('src', attachment.url);
                    $('#bkinz-staff-img-update').attr('src', attachment.url);
                    $("#bookingor-location-icon-update").attr('src', attachment.url);
                    $('#bkinz-service-icon-add').attr('src', attachment.url);
                    $('#service_icon_update').attr('src', attachment.url);
                    $('#category-icon-id').val(attachment.id);
                    $('#service-icon-id').val(attachment.id);
                    $('#location-icon-id').val(attachment.id);
                    $("#bookingor-business-logo").val(attachment.id);
                    $('#staff-image-id').val(attachment.id);
                    $('#category-icon-update-id').val(attachment.id);
                    $('#bookingor-location-icon-id-update').val(attachment.id);
                }).open();
        }

        /**
         * Updates an icon.
         *
         * @param {Event} e The event.
         *
         * @returns {boolean} False.
         */
        function update_icon(e) {
            e.preventDefault();
            var button = $(this),
                custom_uploader = wp.media({
                    title: 'Update Icon',
                    library: {
                        type: 'image'
                    },
                    button: {
                        text: 'Use this image'
                    },
                    multiple: false
                }).on('select', function () {
                    var attachment = custom_uploader.state().get('selection').first().toJSON();
                    $("#category-icon-update-id").val(attachment.id);
                    $('#bookingor-location-icon-id-update').attr('src', attachment.url);
                    $('#bkinz-category-icon-update').attr('src', attachment.url);
                }).open();
        }

        /**
         * Uploads an icon.
         *
         * @param {Event} e The event.
         *
         * @returns {boolean} False.
         */
        function extra_icon(e) {
            var button = $(this);
            e.preventDefault();
            custom_uploader = wp.media({
                title: 'Insert Image or Icon',
                library: {
                    type: 'image'
                },
                button: {
                    text: 'Use this image'
                },
                multiple: false
            }).on('select', function () {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                button.parent().parent().children().children().attr("src", attachment.url);
            }).open();
        }
        $('#tcn_category_icon').on('click', upload_icon);
        $("#tcn_category_icon_update").on('click', update_icon);
        $('#bp-service-icon').on('click', upload_icon);
        $('#bp-location-icon').on('click', upload_icon);
        $('#bookingor-location-icon-upload-update').on('click', upload_icon);
        $('#staff-image').on('click', upload_icon);
        $('.bp-extra-icons').on('click', extra_icon);
    });

})(jQuery);