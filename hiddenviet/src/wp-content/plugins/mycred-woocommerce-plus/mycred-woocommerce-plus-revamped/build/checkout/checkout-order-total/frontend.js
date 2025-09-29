/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "react":
/*!************************!*\
  !*** external "React" ***!
  \************************/
/***/ ((module) => {

module.exports = window["React"];

/***/ }),

/***/ "@wordpress/i18n":
/*!******************************!*\
  !*** external ["wp","i18n"] ***!
  \******************************/
/***/ ((module) => {

module.exports = window["wp"]["i18n"];

/***/ }),

/***/ "./src/checkout-order-total/block.json":
/*!*********************************************!*\
  !*** ./src/checkout-order-total/block.json ***!
  \*********************************************/
/***/ ((module) => {

module.exports = JSON.parse('{"$schema":"https://schemas.wp.org/trunk/block.json","apiVersion":2,"name":"mycredwooplus/mycred-wooplus-cart-order-total","version":"1.0.0","title":"MyCred WooCommerce Plus","category":"woocommerce","parent":["woocommerce/checkout-totals-block"],"attributes":{"lock":{"type":"object","default":{"remove":true,"move":true}},"text":{"type":"string","default":""}},"textdomain":"mycredwooplus"}');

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
/*!**********************************************!*\
  !*** ./src/checkout-order-total/frontend.js ***!
  \**********************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _block_json__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./block.json */ "./src/checkout-order-total/block.json");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__);




// Global import
const {
  registerCheckoutBlock
} = wc.blocksCheckout;
const Block = ({
  extensions
}) => {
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
  const pointCost = mycred_wooplus.mycred_partial_payments_woo.checkout_total === 'cart' || mycred_wooplus.mycred_partial_payments_woo.checkout_total === 'no';
  const userBalance = mycred_wooplus.mycred_partial_payments_woo.checkout_balance === 'cart' || mycred_wooplus.mycred_partial_payments_woo.checkout_balance === 'no';
  var wrapperDisable = pointCost && userBalance ? 'disable' : '';
  var lowBalance = mycred_wooplus.low_balance;
  return mycred_wooplus.mycred_partial_payment_possible && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    className: `mycred-woo-fields-wrapper ${wrapperDisable}`
  }, !pointCost && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    className: "mycred-woo-order-total"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    className: "mycred-woo-order-total-label-plus",
    style: {
      flexGrow: 1
    }
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)(mycred_wooplus.mycred_partial_payments_woo.checkout_total_label, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    className: `mycred-woo-order-total-value-plus ${lowBalance}`
  }, mycred_wooplus.cart_total)), !userBalance && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    className: "mycred-woo-total-credit"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    className: "mycred-woo-total-credit-label-plus",
    style: {
      flexGrow: 1
    }
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_2__.__)(mycred_wooplus.mycred_partial_payments_woo.checkout_balance_label, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    className: "mycred-woo-total-credit-value-plus"
  }, mycred_wooplus.mycred_total_balance)));
};
registerCheckoutBlock({
  metadata: _block_json__WEBPACK_IMPORTED_MODULE_1__,
  component: Block
});
})();

/******/ })()
;
//# sourceMappingURL=frontend.js.map