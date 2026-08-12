jQuery(document).ready(function($) {
    var deactivateUrl = '';
    var $overlay = $('#bookingor-deactivate-feedback-modal');
    var $form = $('#bookingor-deactivate-feedback-dialog-form');
    var $submitBtn = $overlay.find('.dialog-submit');

    // Intercept click on deactivate link
    $(document).on('click', '#deactivate-bookingor, tr[data-slug="bookingor"] a.deactivate', function(e) {
        e.preventDefault();
        
        // Capture the original deactivation URL
        deactivateUrl = $(this).attr('href');
        
        // Reset form state
        $form[0].reset();
        $overlay.find('.bookingor-feedback-text').hide();
        $submitBtn.prop('disabled', true);
        
        // Show modal lightbox
        $overlay.fadeIn(200, function() {
            $(this).addClass('active');
        });
    });

    // Handle radio button selection
    $overlay.on('change', '.bookingor-deactivate-feedback-dialog-input', function() {
        var selectedValue = $(this).val();
        
        // Enable submit button
        $submitBtn.prop('disabled', false);
        
        // Hide all conditional inputs/messages
        $overlay.find('.bookingor-feedback-text').hide();
        
        // Show the corresponding detail input or message
        if (selectedValue === 'found_a_better_plugin') {
            $overlay.find('input[name="reason_found_a_better_plugin"]').slideDown(150).focus();
        } else if (selectedValue === 'bookingor_pro') {
            $overlay.find('.elementor-deactivate-feedback-dialog-input-wrapper div.bookingor-feedback-text').slideDown(150);
        } else if (selectedValue === 'other') {
            $overlay.find('input[name="reason_other"]').slideDown(150).focus();
        }
    });

    // Cancel / Close modal
    $overlay.on('click', '.dialog-close, .dialog-cancel', function(e) {
        e.preventDefault();
        closeModal();
    });

    // Close modal by clicking overlay background
    $overlay.on('click', function(e) {
        if ($(e.target).hasClass('bookingor-feedback-overlay')) {
            closeModal();
        }
    });

    function closeModal() {
        $overlay.removeClass('active').fadeOut(200);
    }

    // Skip & Deactivate
    $overlay.on('click', '.dialog-skip', function(e) {
        e.preventDefault();
        if (deactivateUrl) {
            window.location.href = deactivateUrl;
        }
    });

    // Submit & Deactivate
    $overlay.on('click', '.dialog-submit', function(e) {
        e.preventDefault();
        
        var reasonKey = $overlay.find('input[name="reason_key"]:checked').val();
        var reasonDetail = '';

        if (reasonKey === 'found_a_better_plugin') {
            reasonDetail = $overlay.find('input[name="reason_found_a_better_plugin"]').val();
        } else if (reasonKey === 'other') {
            reasonDetail = $overlay.find('input[name="reason_other"]').val();
        }

        // Show loader/spinner
        $submitBtn.prop('disabled', true)
                  .html('<span class="bookingor-feedback-spinner"></span>Submitting...');

        // Perform AJAX request
        $.post(ajaxurl, {
            action: 'bookingor_deactivate_feedback',
            security: bookingor_deactivate_vars.nonce,
            reason_key: reasonKey,
            reason_detail: reasonDetail
        }).always(function() {
            // Redirect to deactivate URL regardless of AJAX success/failure
            if (deactivateUrl) {
                window.location.href = deactivateUrl;
            }
        });
    });
});
