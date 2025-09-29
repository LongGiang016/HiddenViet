/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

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
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _woocommerce_settings__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @woocommerce/settings */ "@woocommerce/settings");
/* harmony import */ var _woocommerce_settings__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_woocommerce_settings__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @wordpress/notices */ "@wordpress/notices");
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_wordpress_notices__WEBPACK_IMPORTED_MODULE_4__);






const myCredPartialPayment = ({
  extensions,
  cart
}) => {
  const settings = (0,_woocommerce_settings__WEBPACK_IMPORTED_MODULE_3__.getSetting)('mycredwooplus_data', {});
  const {
    createInfoNotice,
    removeNotice
  } = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_2__.dispatch)(_wordpress_notices__WEBPACK_IMPORTED_MODULE_4__.store);
  if (!extensions || !extensions.mycred_wooplus) {
    console.error('mycred_wooplus is undefined');
    return null;
  }
  const {
    mycred_wooplus
  } = extensions;
  if (1 !== mycred_wooplus.mycred_partial_payment_check) {
    return;
  }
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
  const disableWhenCheckout = mycred_wooplus.mycred_partial_payments_woo ? mycred_wooplus.mycred_partial_payments_woo.change_position === "cart" : true;
  if (disableWhenCheckout) {
    return null;
  }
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
  const availablePointTypes = mycred_wooplus.available_point_types;
  const [inputValue, setInputValue] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(minValue);
  const onInputChange = e => {
    if ('' != e.target.value) {
      setInputValue(e.target.value);
    }
  };
  return mycred_wooplus.mycred_partial_payment_possible && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    id: "mycred-partial-payment-woo",
    class: `${blockOnTop}`,
    style: {
      borderColor: 'lightgrey',
      borderWidth: '0.5px 0 0',
      padding: '16px 0px'
    }
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("h3", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(partialPayemntTitle, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(partialPayemntDesc, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("label", {
    htmlFor: "point-type-select"
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)('Select Point Type:', 'mycredwooplus')), availablePointTypes.length > 0 ? (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(react__WEBPACK_IMPORTED_MODULE_0__.Fragment, null, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("label", {
    htmlFor: "point-type-select"
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)('Select Point Type:', 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("select", {
    id: "point-type-select",
    name: "point_type"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("option", {
    value: ""
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)('Select Point Type', 'mycredwooplus')), availablePointTypes.map(({
    key,
    label
  }) => (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("option", {
    key: key,
    value: key
  }, label)))) : (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("p", null, "No Point type available"), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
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