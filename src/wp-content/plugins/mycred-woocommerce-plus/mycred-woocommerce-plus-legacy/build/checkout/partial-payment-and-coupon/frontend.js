/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/checkout/coupon.js":
/*!********************************!*\
  !*** ./src/checkout/coupon.js ***!
  \********************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   MyCredWooPlusCoupons: () => (/* binding */ MyCredWooPlusCoupons)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/api-fetch */ "@wordpress/api-fetch");
/* harmony import */ var _wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_api_fetch__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__);




const MyCredWooPlusCoupons = ({
  couponData,
  cartData
}) => {
  let couponTitle = couponData.mycred_partial_payments_woo.coupon_title;
  if (couponTitle.length === 0) {
    couponTitle = 'Coupon';
  }
  let couponButton = couponData.mycred_partial_payments_woo.coupon_button;
  if (couponButton.length === 0) {
    couponButton = 'Create Coupon';
  }
  const couponDesc = couponData.mycred_partial_payments_woo.coupon_desc;
  let minimumValue = couponData.mycred_partial_payments_woo.min;
  const maximumValue = couponData.mycred_partial_payments_woo.max;
  const couponMax = couponData.mycred_partial_payments_woo.coupon_max;
  let couponMaxAmount = '';

  if(couponMax.length !== 0 ){
   couponMaxAmount = 'You can only create: ' + couponMax + ' amount coupon.';
 }
  if(minimumValue === 0 ){
   minimumValue = '1';
  }
  const [formValues, setFormValues] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({
    amount: minimumValue
  });
  return (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    class: "mycred-coupon",
    style: {
      borderColor: "lightgrey",
      borderWidth: "0.5px 0 0",
      padding: "16px 0px"
    }
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("h3", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)(couponTitle, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)(couponDesc, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", {
    class: "mycred-user-balance"
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)('Your current balance is: ' + couponData.mycred_total_balance, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)(couponMaxAmount, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", {
    class: "mycred-coupon-code"
  }), couponData.mycred_total_balance != 0 ? (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("form", {
    id: "mycred_coupon_form",
    action: "",
    method: "post"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("label", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)('Amount', 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("input", {
    type: "number",
    class: "mycred-coupon-amount",
    size: "5",
    min: minimumValue,
    max: couponMax,
    name: "mycred_to_woo[amount]",
    value: formValues.amount,
    onChange: e => setFormValues({
      ...formValues,
      amount: e.target.value
    })
  }), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    id: "mycred-coupon-action"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("input", {
    type: "submit",
    name: "submit",
    value: couponButton
  }))) : (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)('Not enough points to create coupons.', 'mycredpartwoo')));
};

/***/ }),

/***/ "./src/checkout/mycred-partial-payment.js":
/*!************************************************!*\
  !*** ./src/checkout/mycred-partial-payment.js ***!
  \************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   myCredPartialPayment: () => (/* binding */ myCredPartialPayment)
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _coupon_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./coupon.js */ "./src/checkout/coupon.js");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _woocommerce_settings__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @woocommerce/settings */ "@woocommerce/settings");
/* harmony import */ var _woocommerce_settings__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_woocommerce_settings__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! @wordpress/notices */ "@wordpress/notices");
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(_wordpress_notices__WEBPACK_IMPORTED_MODULE_5__);







const myCredPartialPayment = ({
  extensions,
  cart
}) => {
  const settings = (0,_woocommerce_settings__WEBPACK_IMPORTED_MODULE_4__.getSetting)('mycredwooplus_data', {});
  const {
    createInfoNotice,
    removeNotice
  } = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.dispatch)(_wordpress_notices__WEBPACK_IMPORTED_MODULE_5__.store);
  const {
    mycred_wooplus
  } = extensions;
  if ('yes' === settings.reward_checkout_product_total || 'yes' === settings.reward_points_global) {
    const noticeContent = mycred_wooplus.mycred_info_notice_content;
    if (noticeContent) {
      createInfoNotice((0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(noticeContent, 'mycredwooplus'), {
        id: 'mycred-wooplus-cart-notice',
        isDismissible: false,
        context: 'wc/cart'
      });
    } else {
      removeNotice('mycred-wooplus-cart-notice', 'wc/cart');
    }
  }
  const partialPaymentOption = mycred_wooplus.mycred_partial_payment_switch;
  if (partialPaymentOption === "disable") {
    return null;
  }
  const disableWhenCheckout = mycred_wooplus.mycred_partial_payments_woo ? mycred_wooplus.mycred_partial_payments_woo.change_position === "cart" : true;
  if (disableWhenCheckout) {
    return null;
  }
  const PartialPaymentPossible = mycred_wooplus.mycred_partial_payment_possible;
  const partialPayemntTitle = mycred_wooplus.mycred_partial_payments_woo.title;
  const partialPayemntDesc = mycred_wooplus.mycred_partial_payments_woo.desc;
  const minValue = mycred_wooplus.mycred_partial_payments_woo.min;
  const spanMinValue = mycred_wooplus.spanMin;
  const mixValue = mycred_wooplus.mycred_partial_payments_woo.max;
  const discountWithExchange = mycred_wooplus.mycred_partial_payments_woo.min * mycred_wooplus.mycred_partial_payments_woo.exchange;
  const inputClass = mycred_wooplus.mycred_partial_payments_woo.selecttype === 'input' ? 'text' : 'range';
  const inputType = inputClass === 'text' ? 'number' : 'range';
  const partialPaymentBtnText = mycred_wooplus.mycred_partial_payments_woo.button;
  const Counterstep = mycred_wooplus.mycred_partial_payments_woo.step;
  const WooCommerceCurrency = wc.priceFormat.getCurrency();
  var blockOnTop = mycred_wooplus.mycred_partial_payments_woo.position === 'before' ? 'order-top' : '';
  const [inputValue, setInputValue] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(minValue);
  const onInputChange = e => {
    if ('' != e.target.value) {
      setInputValue(e.target.value);
    }
  };
  if (partialPaymentOption === "enable_partial_payment" && mycred_wooplus.mycred_partial_payments_woo.position !== "none") {
    // Render content for partial payment
    return PartialPaymentPossible && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
      id: "mycred-partial-payment-woo",
      class: `${blockOnTop}`,
      style: {
        borderColor: 'lightgrey',
        borderWidth: '0.5px 0 0',
        padding: '16px 0px'
      }
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("h3", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(partialPayemntTitle, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(partialPayemntDesc, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
      id: "mycred-partial-payment-wrapper",
      className: "uses-" + mycred_wooplus.mycred_partial_payments_woo.selecttype
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
      id: "mycred-partial-payment-total"
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("h2", null, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(spanMinValue, 'mycredwooplus'))), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
      class: "amount"
    }, WooCommerceCurrency.symbol + ' ' + discountWithExchange), " ", (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(' Discount', 'mycredwooplus'))), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("form", {
      id: "mycred_partial_payment_form",
      action: "",
      method: "post"
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
      id: "mycred-range-selector"
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("input", {
      type: inputType,
      className: "mycred-partial-payment-inpt input-" + inputType,
      name: "mycred_partial_payment[amount]",
      min: minValue,
      max: mixValue,
      placeholder: Counterstep ? "Increments of " + Counterstep : undefined,
      step: Counterstep ? Counterstep : undefined,
      style: {
        width: '100%'
      },
      value: inputValue,
      onChange: onInputChange
    })), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
      id: "mycred-range-action"
    }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("input", {
      type: "submit",
      name: "submit",
      disabled: "disabled",
      value: (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(partialPaymentBtnText, 'mycredwooplus')
    })))));
  } else if (partialPaymentOption === "enable_coupons") {
    return (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(_coupon_js__WEBPACK_IMPORTED_MODULE_2__.MyCredWooPlusCoupons, {
      couponData: mycred_wooplus,
      cartData: cart
    });
  }
};

/***/ }),

/***/ "react":
/*!************************!*\
  !*** external "React" ***!
  \************************/
/***/ ((module) => {

module.exports = window["React"];

/***/ }),

/***/ "@woocommerce/settings":
/*!************************************!*\
  !*** external ["wc","wcSettings"] ***!
  \************************************/
/***/ ((module) => {

module.exports = window["wc"]["wcSettings"];

/***/ }),

/***/ "@wordpress/api-fetch":
/*!**********************************!*\
  !*** external ["wp","apiFetch"] ***!
  \**********************************/
/***/ ((module) => {

module.exports = window["wp"]["apiFetch"];

/***/ }),

/***/ "@wordpress/data":
/*!******************************!*\
  !*** external ["wp","data"] ***!
  \******************************/
/***/ ((module) => {

module.exports = window["wp"]["data"];

/***/ }),

/***/ "@wordpress/i18n":
/*!******************************!*\
  !*** external ["wp","i18n"] ***!
  \******************************/
/***/ ((module) => {

module.exports = window["wp"]["i18n"];

/***/ }),

/***/ "@wordpress/notices":
/*!*********************************!*\
  !*** external ["wp","notices"] ***!
  \*********************************/
/***/ ((module) => {

module.exports = window["wp"]["notices"];

/***/ }),

/***/ "./src/checkout/block.json":
/*!*********************************!*\
  !*** ./src/checkout/block.json ***!
  \*********************************/
/***/ ((module) => {

module.exports = JSON.parse('{"apiVersion":2,"name":"mycredwooplus/partial-payment-and-coupon","version":"2.0.0","title":"MyCred WooCommerce Plus","category":"woocommerce","description":"Adds a select field to let the shopper choose alternative shipping instructions.","supports":{"html":false,"align":false,"multiple":false,"reusable":false},"parent":["woocommerce/checkout-totals-block"],"attributes":{"lock":{"type":"object","default":{"remove":true,"move":true}},"text":{"type":"string","default":""}},"textdomain":"mycredwooplus"}');

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry need to be wrapped in an IIFE because it need to be isolated against other modules in the chunk.
(() => {
/*!**********************************!*\
  !*** ./src/checkout/frontend.js ***!
  \**********************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _block_json__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./block.json */ "./src/checkout/block.json");
/* harmony import */ var _mycred_partial_payment_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./mycred-partial-payment.js */ "./src/checkout/mycred-partial-payment.js");




// Global import
const {
  registerCheckoutBlock
} = wc.blocksCheckout;
registerCheckoutBlock({
  metadata: _block_json__WEBPACK_IMPORTED_MODULE_1__,
  component: _mycred_partial_payment_js__WEBPACK_IMPORTED_MODULE_2__.myCredPartialPayment
});
})();

/******/ })()
;
//# sourceMappingURL=frontend.js.map