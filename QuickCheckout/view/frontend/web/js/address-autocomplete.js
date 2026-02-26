define([
    'jquery',
    'ko',
    'uiComponent',
    'mage/translate',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/shipping-service',
    'Magento_Checkout/js/action/set-shipping-information'
], function ($, ko, Component, $t, quote, shippingService, setShippingInformation) {
    'use strict';
    return Component.extend({
        defaults: {
            template: 'Acme_QuickCheckout/address-autocomplete',
            googleApiKey: window.checkoutConfig.quickCheckout.google_api_key,
            isEnabled: window.checkoutConfig.quickCheckout.enable_autocomplete
        },
        initialize: function () {
            this._super();
            if (this.isEnabled && this.googleApiKey) {
                this.loadGoogleMapsApi();
            }
            return this;
        },
        loadGoogleMapsApi: function () {
            var script = document.createElement('script');
            script.src = 'https://maps.googleapis.com/maps/api/js?key=' + this.googleApiKey + '&libraries=places&callback=initAutocomplete';
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
            window.initAutocomplete = this.initAutocomplete.bind(this);
        },
        initAutocomplete: function () {
            var addressInput = document.getElementById('shipping-address-street');
            if (addressInput) {
                var autocomplete = new google.maps.places.Autocomplete(addressInput, {
                    types: ['address']
                });
                autocomplete.addListener('place_changed', function () {
                    var place = autocomplete.getPlace();
                    this.fillAddressFields(place);
                }.bind(this));
            }
        },
        fillAddressFields: function (place) {
            if (!place.address_components) return;
            
            var addressData = {street: '', city: '', region: '', postcode: '', country: ''};
            
            for (var i = 0; i < place.address_components.length; i++) {
                var component = place.address_components[i];
                var type = component.types[0];
                
                switch (type) {
                    case 'street_number': addressData.street = component.long_name + ' '; break;
                    case 'route': addressData.street += component.long_name; break;
                    case 'locality': addressData.city = component.long_name; break;
                    case 'administrative_area_level_1': addressData.region = component.short_name; break;
                    case 'postal_code': addressData.postcode = component.long_name; break;
                    case 'country': addressData.country = component.short_name; break;
                }
            }
            
            var shippingAddress = quote.shippingAddress();
            shippingAddress.street = [addressData.street];
            shippingAddress.city = addressData.city;
            shippingAddress.regionCode = addressData.region;
            shippingAddress.postcode = addressData.postcode;
            shippingAddress.countryId = addressData.country;
            quote.shippingAddress(shippingAddress);
            
            if (quote.shippingAddress().canUseForCalculations) {
                shippingService.isLoading(true);
                setShippingInformation().always(function () {
                    shippingService.isLoading(false);
                });
            }
        }
    });
});
