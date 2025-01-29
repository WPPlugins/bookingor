(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict(); {


            let telInput = $("#customer-phone, #staff-phone");

            // initialize
            telInput.intlTelInput({
                initialCountry: 'auto',
                // preferredCountries: ['us', 'gb', 'br', 'ru', 'cn', 'es', 'it'],
                autoPlaceholder: 'aggressive',
                // utilsScript: "intlTelInput-jquery.js",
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
        }

    });

})(jQuery);