jQuery(document).ready(function ($) {
    'use strict';

    var nonce = (typeof bookingor_ajax_obj !== 'undefined' && bookingor_ajax_obj.nonce) 
        ? bookingor_ajax_obj.nonce 
        : (typeof bookingor_cloud_vars !== 'undefined' ? bookingor_cloud_vars.nonce : '');

    var ajaxurl = window.ajaxurl || '/wp-admin/admin-ajax.php';
    var cloudBaseUrl = 'https://bookingor.com';

    // Show Alert Message Helper
    function showAlert(type, message) {
        var $box = $('#cloud-alert-box');
        $box.removeClass('alert-success alert-danger alert-info');

        if (type === 'success') {
            $box.css({ background: '#ecfdf5', color: '#065f46', border: '1px solid #a7f3d0' });
            $box.html('<strong>✓ Success:</strong> ' + message);
        } else if (type === 'error') {
            $box.css({ background: '#fef2f2', color: '#991b1b', border: '1px solid #fecaca' });
            $box.html('<strong>✕ Error:</strong> ' + message);
        } else {
            $box.css({ background: '#fffbeb', color: '#92400e', border: '1px solid #fde68a' });
            $box.html(message);
        }

        $box.slideDown(200);
        $('html, body').animate({ scrollTop: $box.offset().top - 80 }, 300);

        if (type === 'success') {
            setTimeout(function () {
                $box.slideUp(300);
            }, 6000);
        }
    }

    // Tab Switching
    $('.cloud-tab-btn').on('click', function () {
        var targetTab = $(this).data('tab');
        $('.cloud-tab-btn').removeClass('active').css({ borderBottomColor: 'transparent', color: '#64748b' });
        $(this).addClass('active').css({ borderBottomColor: '#4e26e0', color: '#4e26e0' });

        $('.cloud-tab-content').hide();
        $('#' + targetTab).fadeIn(150);
    });

    function getWordPressSiteUrl() {
        if (typeof bookingor_cloud_vars !== 'undefined' && bookingor_cloud_vars.site_url) {
            return bookingor_cloud_vars.site_url.replace(/\/+$/, '');
        }
        var path = window.location.pathname.replace(/\/wp-admin(?:\/.*)?$/i, '');
        return (window.location.origin + path).replace(/\/+$/, '');
    }

    function getWordPressSiteName() {
        if (typeof bookingor_cloud_vars !== 'undefined' && bookingor_cloud_vars.site_name) {
            return bookingor_cloud_vars.site_name;
        }
        var title = (document.title || '').replace(/^Bookingor\s*Cloud\s*[‹<\-–—|]\s*/i, '').replace(/[\-–—|‹›].*$/, '').trim();
        return title || 'WordPress Website';
    }

    // 1-Click Connect to Bookingor.com
    $('#btn-direct-cloud-connect').on('click', function () {
        var siteUrl = encodeURIComponent(getWordPressSiteUrl());
        var siteTitle = encodeURIComponent(getWordPressSiteName());
        var connectUrl = 'https://bookingor.com/connect/wordpress?site_url=' + siteUrl + '&site_name=' + siteTitle;

        showAlert('info', 'Opening Bookingor.com connection tab...');
        try {
            var newTab = window.open(connectUrl, '_blank');
            if (newTab) {
                var checkTab = setInterval(function () {
                    try {
                        if (newTab.closed) {
                            clearInterval(checkTab);
                            setTimeout(function () {
                                window.location.reload();
                            }, 500);
                        }
                    } catch (e) {
                        clearInterval(checkTab);
                    }
                }, 600);
            } else {
                window.location.href = connectUrl;
            }
        } catch (e) {
            window.location.href = connectUrl;
        }
    });

    // Sign up free link - opens bridge directly in registration mode in new tab
    $('#btn-cloud-signup-link').on('click', function (e) {
        e.preventDefault();
        var siteUrl = encodeURIComponent(getWordPressSiteUrl());
        var siteTitle = encodeURIComponent(getWordPressSiteName());
        var registerUrl = 'https://bookingor.com/connect/wordpress?mode=register&site_url=' + siteUrl + '&site_name=' + siteTitle;

        showAlert('info', 'Opening Bookingor Cloud registration & connection tab...');
        try {
            var newTab = window.open(registerUrl, '_blank');
            if (newTab) {
                var checkRegTab = setInterval(function () {
                    try {
                        if (newTab.closed) {
                            clearInterval(checkRegTab);
                            setTimeout(function () {
                                window.location.reload();
                            }, 500);
                        }
                    } catch (err) {
                        clearInterval(checkRegTab);
                    }
                }, 600);
            } else {
                window.location.href = registerUrl;
            }
        } catch (err) {
            window.location.href = registerUrl;
        }
    });

    // Google / Gmail & 1-Click Cloud Connect Button
    $('#btn-google-connect').on('click', function () {
        var siteUrl = encodeURIComponent(getWordPressSiteUrl());
        var siteTitle = encodeURIComponent(getWordPressSiteName());
        var connectUrl = 'https://bookingor.com/connect/wordpress?site_url=' + siteUrl + '&site_name=' + siteTitle;

        try {
            var newTab = window.open(connectUrl, '_blank');
            if (newTab) {
                showAlert('info', 'Please complete authorization in the newly opened tab...');
                var checkGoogleTab = setInterval(function () {
                    try {
                        if (newTab.closed) {
                            clearInterval(checkGoogleTab);
                            setTimeout(function () {
                                window.location.reload();
                            }, 500);
                        }
                    } catch (e) {
                        clearInterval(checkGoogleTab);
                    }
                }, 600);
            }
        } catch (e) {}

        // Also offer the fallback email panel if popup is blocked
        $('#google-auth-panel').slideDown(250, function () {
            $('#google-direct-email').focus();
        });
    });

    $('#btn-cancel-google').on('click', function () {
        $('#google-auth-panel').slideUp(200);
    });

    // Form: Google Direct Connect
    $('#form-google-direct-connect').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-submit-google-direct');
        var origText = $btn.text();
        var email = $('#google-direct-email').val().trim();

        if (!email) {
            showAlert('error', 'Please enter your Google / Gmail account address.');
            return;
        }

        $btn.prop('disabled', true).text('Authorizing with Bookingor Cloud...');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_google_login',
                nonce: nonce,
                base_url: cloudBaseUrl,
                email: email,
                name: email.split('@')[0]
            },
            success: function (res) {
                if (res.success) {
                    showAlert('success', res.data.message || 'Successfully connected with your Google account!');
                    setTimeout(function () {
                        window.location.reload();
                    }, 1200);
                } else {
                    $btn.prop('disabled', false).text(origText);
                    showAlert('error', res.data.message || 'Failed to authenticate via Google.');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).text(origText);
                var msg = 'Could not connect to bookingor.com.';
                if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                    msg = xhr.responseJSON.data.message;
                }
                showAlert('error', msg);
            }
        });
    });

    // Listen for postMessage from external popup (1-Click Connect Bridge or Google)
    window.addEventListener('message', function (event) {
        if (event.data && event.data.action === 'bookingor_cloud_connected' && event.data.token) {
            showAlert('info', 'Security token received! Finalizing connection with WordPress...');

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'bookingor_cloud_connect_token',
                    nonce: nonce,
                    base_url: cloudBaseUrl,
                    token: event.data.token
                },
                success: function (res) {
                    if (res.success) {
                        showAlert('success', res.data.message || 'Successfully connected to Bookingor Cloud!');
                        setTimeout(function () {
                            window.location.reload();
                        }, 1200);
                    } else {
                        showAlert('error', (res.data && res.data.message) ? res.data.message : 'Could not save token.');
                    }
                },
                error: function () {
                    showAlert('error', 'Network error finalizing connection with WordPress.');
                }
            });
        } else if (event.data && event.data.action === 'bookingor_google_success' && event.data.email) {
            $('#google-direct-email').val(event.data.email);
            $('#form-google-direct-connect').trigger('submit');
        }
    });

    // Form: Account Login (Email & Password)
    $('#form-cloud-login').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-submit-login');
        var origText = $btn.text();
        var email = $('#cloud-login-email').val();
        var password = $('#cloud-login-password').val();

        $btn.prop('disabled', true).text('Connecting to bookingor.com...');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_login',
                nonce: nonce,
                base_url: cloudBaseUrl,
                email: email,
                password: password
            },
            success: function (res) {
                if (res.success) {
                    showAlert('success', res.data.message || 'Connected successfully to Bookingor Cloud!');
                    setTimeout(function () {
                        window.location.reload();
                    }, 1200);
                } else {
                    $btn.prop('disabled', false).text(origText);
                    showAlert('error', res.data.message || 'Authentication failed.');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).text(origText);
                var msg = 'Could not connect to bookingor.com.';
                if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                    msg = xhr.responseJSON.data.message;
                }
                showAlert('error', msg);
            }
        });
    });

    // Form: API Token Connect
    $('#form-cloud-token').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#btn-submit-token');
        var origText = $btn.text();
        var token = $('#cloud-api-token-input').val();

        $btn.prop('disabled', true).text('Verifying token with bookingor.com...');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_connect_token',
                nonce: nonce,
                base_url: cloudBaseUrl,
                token: token
            },
            success: function (res) {
                if (res.success) {
                    showAlert('success', res.data.message || 'Token verified successfully!');
                    setTimeout(function () {
                        window.location.reload();
                    }, 1200);
                } else {
                    $btn.prop('disabled', false).text(origText);
                    showAlert('error', res.data.message || 'Failed to verify token with bookingor.com.');
                }
            },
            error: function () {
                $btn.prop('disabled', false).text(origText);
                showAlert('error', 'Error connecting to bookingor.com API.');
            }
        });
    });

    // Save Engine Preference
    $('#btn-save-cloud-settings').on('click', function () {
        var $btn = $(this);
        var origText = $btn.text();
        var mode = $('input[name="cloud_mode_radio"]:checked').val() || '1';

        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_save_settings',
                nonce: nonce,
                cloud_mode: mode
            },
            success: function (res) {
                $btn.prop('disabled', false).text(origText);
                if (res.success) {
                    showAlert('success', res.data.message || 'Engine preference saved.');
                } else {
                    showAlert('error', res.data.message || 'Could not save settings.');
                }
            },
            error: function () {
                $btn.prop('disabled', false).text(origText);
                showAlert('error', 'Network error while saving settings.');
            }
        });
    });

    // Sync Cloud
    $('#btn-sync-cloud').on('click', function () {
        var $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_sync',
                nonce: nonce
            },
            success: function (res) {
                $btn.prop('disabled', false);
                if (res.success) {
                    showAlert('success', res.data.message || 'Synchronized!');
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert('error', res.data.message || 'Sync failed.');
                }
            },
            error: function () {
                $btn.prop('disabled', false);
                showAlert('error', 'Network error during sync.');
            }
        });
    });

    // Disconnect
    $('#btn-disconnect-cloud').on('click', function () {
        if (!confirm('Are you sure you want to disconnect from Bookingor Cloud? Your frontend forms will revert to Standard WordPress Plugin mode.')) {
            return;
        }

        var $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'bookingor_cloud_disconnect',
                nonce: nonce
            },
            success: function (res) {
                if (res.success) {
                    showAlert('success', res.data.message || 'Disconnected.');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else {
                    $btn.prop('disabled', false);
                    showAlert('error', res.data.message || 'Could not disconnect.');
                }
            },
            error: function () {
                $btn.prop('disabled', false);
                showAlert('error', 'Network error.');
            }
        });
    });

    // Copy to clipboard helper
    $(document).on('click', '.copy-text-btn', function (e) {
        e.preventDefault();
        var targetSelector = $(this).data('target');
        var $target = $(targetSelector);
        var textToCopy = '';

        if ($target.is('input') || $target.is('textarea')) {
            textToCopy = $target.val();
        } else {
            textToCopy = $target.text();
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(textToCopy);
        } else {
            var tempInput = document.createElement('textarea');
            tempInput.value = textToCopy;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
        }

        var $btn = $(this);
        var $label = $btn.find('.bk-copy-label');
        var $svg = $btn.find('.bk-copy-svg');

        // Store original state safely if not already in copied state
        if ($btn.data('copy-timer')) {
            clearTimeout($btn.data('copy-timer'));
        } else {
            $btn.data('orig-text', $label.length ? $label.text() : $btn.text());
            $btn.data('orig-svg', $svg.length ? $svg.html() : '');
        }

        $btn.addClass('copied');

        if ($label.length) {
            $label.text('Copied!');
        } else {
            $btn.text('Copied!');
        }

        if ($svg.length) {
            $svg.html('<polyline points="20 6 9 17 4 12"></polyline>');
        }

        var timer = setTimeout(function () {
            if ($label.length) {
                $label.text($btn.data('orig-text'));
            } else {
                $btn.text($btn.data('orig-text'));
            }
            if ($svg.length) {
                $svg.html($btn.data('orig-svg'));
            }
            $btn.removeClass('copied');
            $btn.removeData('copy-timer');
            $btn.removeData('orig-text');
            $btn.removeData('orig-svg');
        }, 1800);

        $btn.data('copy-timer', timer);
    });

    // Embed code sub-tab switching
    $(document).on('click', '.embed-subtab-btn', function () {
        var targetTab = $(this).data('tab');
        $('.embed-subtab-btn').removeClass('active').css({
            color: '#64748b',
            borderBottomColor: 'transparent'
        });
        $(this).addClass('active').css({
            color: '#4e26e0',
            borderBottomColor: '#4e26e0'
        });

        $('.embed-subtab-content').hide();
        $('#' + targetTab).fadeIn(150);
    });

    // Radio Card visual toggle
    $('input[name="cloud_mode_radio"]').on('change', function () {
        $('.cloud-mode-card').css({ borderColor: '#e2e8f0', background: '#ffffff' });
        $(this).closest('.cloud-mode-card').css({ borderColor: '#4e26e0', background: '#faf8ff' });
    });
});
