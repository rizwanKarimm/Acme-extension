define([
    'jquery',
    'ko',
    'uiComponent',
    'mage/translate',
    'Magento_Customer/js/model/customer',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/action/check-email-availability'
], function ($, ko, Component, $t, customer, quote, checkEmailAvailability) {
    'use strict';
    return Component.extend({
        defaults: {
            template: 'Acme_QuickCheckout/email-detection',
            isEnabled: window.checkoutConfig.quickCheckout.enable_auto_detection,
            showLoginForm: ko.observable(false),
            email: ko.observable('')
        },
        initialize: function () {
            this._super();
            if (this.isEnabled && !customer.isLoggedIn()) {
                this.initEmailDetection();
            }
            return this;
        },
        initEmailDetection: function () {
            var self = this;
            quote.guestEmail.subscribe(function (email) {
                if (email && self.validateEmail(email)) {
                    self.checkEmailExists(email);
                }
            });
        },
        validateEmail: function (email) {
            var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(email);
        },
        checkEmailExists: function (email) {
            var self = this;
            checkEmailAvailability(email).done(function (result) {
                if (result && result.length) {
                    self.showLoginForm(true);
                }
            });
        },
        loginCustomer: function () {
            location.href = window.customerLoginUrl + '?referer=' + encodeURIComponent(location.href);
        }
    });
});
