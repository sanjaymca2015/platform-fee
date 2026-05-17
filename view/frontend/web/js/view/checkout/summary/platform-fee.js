define(
    [
    'Magento_Checkout/js/view/summary/abstract-total',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/totals'
    ], function (Component, quote, totals) {
        'use strict';

        return Component.extend(
            {
                defaults: {
                    template: 'KiaTech_PlatformFee/checkout/summary/platform-fee'
                },

                totals: quote.getTotals(),

                isDisplayed: function () {
                    return this.getPureValue() != 0;
                },

                getSegment: function () {
                    return this.totals().total_segments.find(
                        segment => segment.code === 'platform_fee'
                    );
                },

                getPureValue: function () {
                    var segment = this.getSegment();
                    return segment ? segment.value : 0;
                },

                getTitle: function () {
                    var segment = this.getSegment();
                    return segment ? segment.title : '';
                },

                getValue: function () {
                    return this.getFormattedPrice(this.getPureValue());
                }
            }
        );
    }
);