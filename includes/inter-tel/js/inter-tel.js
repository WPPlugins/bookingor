(function ($) {
    'use strict';
    jQuery(document).ready(function ($) {
        var $ = jQuery.noConflict();


        let telInput = $(".bookingor-location-phone, #business-phone");

        // initialize
        telInput.intlTelInput({
            initialCountry: 'auto',
            // preferredCountries: ['us', 'gb', 'br', 'ru', 'cn', 'es', 'it'],
            autoPlaceholder: 'aggressive',
            // utilsScript: "./includes/inter-tel/js/intlTelInput-jquery.js",
            geoIpLookup: function (callback) {
                fetch('https://ipinfo.io/json', {
                    cache: 'reload'
                }).then(response => {
                    if (response.ok) {
                        return response.json()
                    }
                    throw new Error('Failed: ' + response.status)
                }).then(ipjson => {
                    callback(ipjson.country)
                }).catch(e => {
                    callback('us')
                })
            }
        })


    });

})(jQuery);