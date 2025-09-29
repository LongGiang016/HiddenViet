/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/cart-order-total/frontend.css":
/*!*******************************************!*\
  !*** ./src/cart-order-total/frontend.css ***!
  \*******************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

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
/*!******************************************!*\
  !*** ./src/cart-order-total/frontend.js ***!
  \******************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/i18n */ "@wordpress/i18n");
/* harmony import */ var _wordpress_i18n__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _frontend_css__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./frontend.css */ "./src/cart-order-total/frontend.css");



const {
  registerPlugin
} = wp.plugins;
const {
  ExperimentalOrderMeta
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
  const pointCost = mycred_wooplus.mycred_partial_payments_woo.checkout_total === 'checkout' || mycred_wooplus.mycred_partial_payments_woo.checkout_total === 'no';
  const userBalance = mycred_wooplus.mycred_partial_payments_woo.checkout_balance === 'checkout' || mycred_wooplus.mycred_partial_payments_woo.checkout_balance === 'no';
  var wrapperDisable = pointCost && userBalance ? 'disable' : '';
  var lowBalance = mycred_wooplus.low_balance;
  return mycred_wooplus.mycred_partial_payment_possible && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    class: `mycred-woo-fields-wrapper ${wrapperDisable}`
  }, !pointCost && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    class: "mycred-woo-order-total"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    class: "mycred-woo-order-total-label-plus"
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(mycred_wooplus.mycred_partial_payments_woo.checkout_total_label, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    class: `mycred-woo-order-total-value-plus ${lowBalance}`
  }, mycred_wooplus.cart_total)), !userBalance && (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("div", {
    class: "mycred-woo-total-credit"
  }, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    class: "mycred-woo-total-credit-label-plus"
  }, (0,_wordpress_i18n__WEBPACK_IMPORTED_MODULE_1__.__)(mycred_wooplus.mycred_partial_payments_woo.checkout_balance_label, 'mycredwooplus')), (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)("span", {
    class: "mycred-woo-total-credit-value-plus"
  }, mycred_wooplus.mycred_total_balance)));
};
const render = () => {
  return (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(ExperimentalOrderMeta, null, (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(Block, null));
};
registerPlugin('mycredwooplus', {
  render,
  scope: 'woocommerce-checkout'
});
})();

/******/ })()
;
//# sourceMappingURL=frontend.js.map