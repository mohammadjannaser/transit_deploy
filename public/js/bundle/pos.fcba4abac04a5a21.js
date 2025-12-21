"use strict";
(self["webpackChunk"] = self["webpackChunk"] || []).push([["pos"],{

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js":
/*!***************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js ***!
  \***************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
/* harmony import */ var _utils__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../utils */ "./resources/src/utils/index.js");
Object(function webpackMissingModule() { var e = new Error("Cannot find module './JourneyCard.vue'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  metaInfo: {
    title: "Transit Monitor"
  },
  components: {
    JourneyCard: Object(function webpackMissingModule() { var e = new Error("Cannot find module './JourneyCard.vue'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())
  },
  data: function data() {
    return {
      currentLang: "",
      isLoading: true,
      journeys: [],
      allStations: [],
      currentActiveStationIndex: 2,
      // Example: current active station index
      selectedJourney: null
    };
  },
  computed: _objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapGetters)(["currentUser"])),
  mounted: function mounted() {
    this.changeSidebarProperties();
    this.GetElementsPos();
  },
  methods: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapActions)(["changeSidebarProperties", "logout"])), {}, {
    getStatusBadgeClass: function getStatusBadgeClass(status) {
      var classes = {
        pending: 'badge-warning',
        departured: 'badge-info',
        arrived: 'badge-success',
        delayed: 'badge-danger',
        cancelled: 'badge-secondary'
      };
      return classes[status] || 'badge-secondary';
    },
    getStatusText: function getStatusText(status) {
      var statusMap = {
        pending: this.$t('Pending'),
        departured: this.$t('Departured'),
        arrived: this.$t('Arrived'),
        delayed: this.$t('Delayed'),
        cancelled: this.$t('Cancelled')
      };
      return statusMap[status] || status;
    },
    logoutUser: function logoutUser() {
      this.logout();
    },
    SetLocal: function SetLocal(locale) {
      this.$i18n.locale = locale;
      this.$store.dispatch("language/setLanguage", locale);
    },
    handleFullScreen: function handleFullScreen() {
      _utils__WEBPACK_IMPORTED_MODULE_0__["default"].toggleFullScreen();
    },
    selectJourney: function selectJourney(journey) {
      this.selectedJourney = journey;
      // You can add more logic here, like showing details in a modal
    },
    GetElementsPos: function GetElementsPos() {
      var _this = this;
      axios.get("getScreenData").then(function (response) {
        console.log("Response data:", response.data);
        _this.journeys = response.data.data || [];

        // Extract all unique stations from journeys
        _this.extractAllStations();
        _this.isLoading = false;
      })["catch"](function (error) {
        console.error("Error fetching data:", error);
        _this.isLoading = false;
      });
    },
    extractAllStations: function extractAllStations() {
      // This method should extract all unique stations from all journeys
      // For now, we'll use a sample structure
      this.allStations = [{
        id: 1,
        name: 'Warehouse A',
        transport_mode: 'road',
        order: 1
      }, {
        id: 2,
        name: 'Port Terminal',
        transport_mode: 'road',
        order: 2
      }, {
        id: 3,
        name: 'Shipping Lane',
        transport_mode: 'sea',
        order: 3
      }, {
        id: 4,
        name: 'Port of Entry',
        transport_mode: 'sea',
        order: 4
      }, {
        id: 5,
        name: 'Distribution Center',
        transport_mode: 'road',
        order: 5
      }];
    }
  })
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* binding */ render),
/* harmony export */   "staticRenderFns": () => (/* binding */ staticRenderFns)
/* harmony export */ });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "pos_page"
  }, [_c("div", {
    staticClass: "container-fluid p-0 app-admin-wrap layout-sidebar-large clearfix",
    attrs: {
      id: "pos"
    }
  }, [_vm.isLoading ? _c("div", {
    staticClass: "loading_page spinner spinner-primary mr-3"
  }) : _vm._e(), _vm._v(" "), !_vm.isLoading ? _c("b-row", [_c("b-col", {
    attrs: {
      md: "12"
    }
  }, [_c("b-card", {
    staticClass: "card-order",
    attrs: {
      "no-body": ""
    }
  }, [_c("div", {
    staticClass: "main-header"
  }, [_c("div", {
    staticClass: "logo"
  }, [_c("router-link", {
    attrs: {
      to: "/app/transits"
    }
  }, [_c("img", {
    attrs: {
      src: "/images/" + _vm.currentUser.logo,
      alt: "",
      width: "60",
      height: "60"
    }
  })])], 1), _vm._v(" "), _c("div", {
    staticClass: "screen-title"
  }, [_c("h4", [_vm._v("Transit Monitoring")]), _vm._v(" "), _c("p", {
    staticClass: "text-muted mb-0"
  }, [_vm._v("Real-time journey tracking")])]), _vm._v(" "), _c("div", {
    staticClass: "header-part-right"
  }, [_c("i", {
    staticClass: "i-Full-Screen header-icon d-none d-sm-inline-block",
    on: {
      click: _vm.handleFullScreen
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "stations-header p-3"
  }, [_c("div", {
    staticClass: "stations-timeline position-relative"
  }, [_c("div", {
    staticClass: "timeline-line position-absolute w-100"
  }), _vm._v(" "), _c("div", {
    staticClass: "stations-container d-flex justify-content-between position-relative"
  }, _vm._l(_vm.allStations, function (station, index) {
    return _c("div", {
      key: station.id,
      staticClass: "station-marker",
      "class": {
        active: index < _vm.currentActiveStationIndex,
        current: index === _vm.currentActiveStationIndex
      }
    }, [_c("div", {
      staticClass: "station-dot position-relative"
    }, [_c("div", {
      staticClass: "dot-inner"
    }), _vm._v(" "), station.transport_mode === "sea" ? _c("i", {
      staticClass: "i-Ship sea-icon"
    }) : _vm._e(), _vm._v(" "), station.transport_mode === "road" ? _c("i", {
      staticClass: "i-Truck road-icon"
    }) : _vm._e()]), _vm._v(" "), _c("div", {
      staticClass: "station-info"
    }, [_c("div", {
      staticClass: "station-name"
    }, [_vm._v(_vm._s(station.name))]), _vm._v(" "), _c("div", {
      staticClass: "station-mode",
      "class": "mode-" + station.transport_mode
    }, [_vm._v("\n                                            " + _vm._s(station.transport_mode) + "\n                                        ")])])]);
  }), 0)])]), _vm._v(" "), _c("div", {
    staticClass: "journeys-section p-4"
  }, _vm._l(Math.ceil(_vm.journeys.length / 2), function (rowIndex) {
    return _c("b-row", {
      key: rowIndex,
      staticClass: "mb-4"
    }, [_c("b-col", {
      staticClass: "pr-md-2",
      attrs: {
        md: "6"
      }
    }, [_vm.journeys[(rowIndex - 1) * 2] ? _c("JourneyCard", {
      attrs: {
        journey: _vm.journeys[(rowIndex - 1) * 2],
        "all-stations": _vm.allStations
      },
      on: {
        click: function click($event) {
          _vm.selectJourney(_vm.journeys[(rowIndex - 1) * 2]);
        }
      }
    }) : _vm._e()], 1), _vm._v(" "), _c("b-col", {
      staticClass: "pl-md-2",
      attrs: {
        md: "6"
      }
    }, [_vm.journeys[(rowIndex - 1) * 2 + 1] ? _c("JourneyCard", {
      attrs: {
        journey: _vm.journeys[(rowIndex - 1) * 2 + 1],
        "all-stations": _vm.allStations
      },
      on: {
        click: function click($event) {
          _vm.selectJourney(_vm.journeys[(rowIndex - 1) * 2 + 1]);
        }
      }
    }) : _vm._e()], 1)], 1);
  }), 1)])], 1)], 1) : _vm._e()], 1)]);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./resources/src/utils/index.js":
/*!**************************************!*\
  !*** ./resources/src/utils/index.js ***!
  \**************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
var toggleFullScreen = function toggleFullScreen() {
  var doc = window.document;
  var docEl = doc.documentElement;
  var requestFullScreen = docEl.requestFullscreen || docEl.mozRequestFullScreen || docEl.webkitRequestFullScreen || docEl.msRequestFullscreen;
  var cancelFullScreen = doc.exitFullscreen || doc.mozCancelFullScreen || doc.webkitExitFullscreen || doc.msExitFullscreen;
  if (!doc.fullscreenElement && !doc.mozFullScreenElement && !doc.webkitFullscreenElement && !doc.msFullscreenElement) {
    requestFullScreen.call(docEl);
  } else {
    cancelFullScreen.call(doc);
  }
};
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  toggleFullScreen: toggleFullScreen
});

/***/ }),

/***/ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../../../node_modules/css-loader/dist/runtime/api.js */ "./node_modules/css-loader/dist/runtime/api.js");
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__);
// Imports

var ___CSS_LOADER_EXPORT___ = _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default()(function(i){return i[1]});
// Module
___CSS_LOADER_EXPORT___.push([module.id, "\n.pos_page[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);\r\n    min-height: 100vh;\n}\n.card-order[data-v-4cc49487] {\r\n    border: none;\r\n    border-radius: 16px;\r\n    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);\r\n    overflow: hidden;\r\n    background: #f8fafc;\r\n    margin: 20px;\n}\n.main-header[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    padding: 1.5rem 2rem;\r\n    background: white;\r\n    border-bottom: 1px solid #e2e8f0;\r\n    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);\n}\n.logo img[data-v-4cc49487] {\r\n    border-radius: 12px;\r\n    transition: transform 0.3s ease;\n}\n.logo img[data-v-4cc49487]:hover {\r\n    transform: scale(1.05);\n}\n.screen-title[data-v-4cc49487] {\r\n    text-align: center;\r\n    flex: 1;\n}\n.screen-title h4[data-v-4cc49487] {\r\n    color: #2d3748;\r\n    font-weight: 700;\r\n    margin-bottom: 4px;\n}\n.screen-title p[data-v-4cc49487] {\r\n    font-size: 0.9rem;\n}\n.header-part-right[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1.5rem;\n}\n.header-icon[data-v-4cc49487] {\r\n    font-size: 1.4rem;\r\n    color: #4a5568;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    padding: 8px;\r\n    border-radius: 8px;\r\n    background: #f7fafc;\n}\n.header-icon[data-v-4cc49487]:hover {\r\n    color: #667eea;\r\n    background: #edf2f7;\r\n    transform: translateY(-2px);\r\n    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);\n}\r\n\r\n/* Stations Header */\n.stations-header[data-v-4cc49487] {\r\n    background: white;\r\n    border-bottom: 1px solid #e2e8f0;\r\n    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);\n}\n.stations-timeline[data-v-4cc49487] {\r\n    height: 120px;\r\n    padding: 0 40px;\n}\n.timeline-line[data-v-4cc49487] {\r\n    top: 40px;\r\n    left: 0;\r\n    height: 4px;\r\n    background: linear-gradient(90deg, #e2e8f0, #cbd5e0, #e2e8f0);\r\n    border-radius: 2px;\r\n    z-index: 1;\n}\n.stations-container[data-v-4cc49487] {\r\n    padding-top: 30px;\n}\n.station-marker[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    align-items: center;\r\n    z-index: 2;\r\n    width: 120px;\n}\n.station-dot[data-v-4cc49487] {\r\n    width: 50px;\r\n    height: 50px;\r\n    background: white;\r\n    border-radius: 50%;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);\r\n    margin-bottom: 10px;\r\n    position: relative;\r\n    border: 3px solid #e2e8f0;\r\n    transition: all 0.3s ease;\n}\n.station-marker.active .station-dot[data-v-4cc49487] {\r\n    border-color: #48bb78;\r\n    background: linear-gradient(135deg, #48bb78, #38a169);\r\n    box-shadow: 0 6px 20px rgba(72, 187, 120, 0.3);\n}\n.station-marker.current .station-dot[data-v-4cc49487] {\r\n    border-color: #4299e1;\r\n    background: linear-gradient(135deg, #4299e1, #3182ce);\r\n    box-shadow: 0 6px 20px rgba(66, 153, 225, 0.3);\r\n    animation: pulse-4cc49487 2s infinite;\n}\n.dot-inner[data-v-4cc49487] {\r\n    width: 16px;\r\n    height: 16px;\r\n    background: white;\r\n    border-radius: 50%;\n}\n.station-marker.active .dot-inner[data-v-4cc49487],\r\n.station-marker.current .dot-inner[data-v-4cc49487] {\r\n    background: white;\n}\n.sea-icon[data-v-4cc49487],\r\n.road-icon[data-v-4cc49487] {\r\n    position: absolute;\r\n    font-size: 1.2rem;\r\n    color: white;\r\n    opacity: 0.9;\n}\n.station-info[data-v-4cc49487] {\r\n    text-align: center;\r\n    padding-top: 8px;\n}\n.station-name[data-v-4cc49487] {\r\n    font-size: 0.85rem;\r\n    font-weight: 600;\r\n    color: #2d3748;\r\n    margin-bottom: 4px;\r\n    line-height: 1.2;\n}\n.station-mode[data-v-4cc49487] {\r\n    font-size: 0.7rem;\r\n    font-weight: 600;\r\n    text-transform: uppercase;\r\n    letter-spacing: 0.5px;\r\n    padding: 2px 8px;\r\n    border-radius: 12px;\r\n    display: inline-block;\n}\n.mode-sea[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #4299e1, #3182ce);\r\n    color: white;\n}\n.mode-road[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #ed8936, #dd6b20);\r\n    color: white;\n}\r\n\r\n/* Journeys Section */\n.journeys-section[data-v-4cc49487] {\r\n    background: linear-gradient(to bottom, #f8fafc, #edf2f7);\r\n    min-height: calc(100vh - 300px);\n}\n@keyframes pulse-4cc49487 {\n0% {\r\n        box-shadow: 0 0 0 0 rgba(66, 153, 225, 0.4);\n}\n70% {\r\n        box-shadow: 0 0 0 10px rgba(66, 153, 225, 0);\n}\n100% {\r\n        box-shadow: 0 0 0 0 rgba(66, 153, 225, 0);\n}\n}\r\n\r\n/* Responsive Design */\n@media (max-width: 1200px) {\n.station-marker[data-v-4cc49487] {\r\n        width: 100px;\n}\n.station-dot[data-v-4cc49487] {\r\n        width: 45px;\r\n        height: 45px;\n}\n}\n@media (max-width: 992px) {\n.stations-timeline[data-v-4cc49487] {\r\n        padding: 0 20px;\n}\n.station-marker[data-v-4cc49487] {\r\n        width: 90px;\n}\n.station-name[data-v-4cc49487] {\r\n        font-size: 0.8rem;\n}\n}\n@media (max-width: 768px) {\n.card-order[data-v-4cc49487] {\r\n        margin: 10px;\n}\n.main-header[data-v-4cc49487] {\r\n        padding: 1rem;\r\n        flex-direction: column;\r\n        gap: 1rem;\r\n        text-align: center;\n}\n.stations-timeline[data-v-4cc49487] {\r\n        height: 100px;\r\n        padding: 0 10px;\n}\n.station-marker[data-v-4cc49487] {\r\n        width: 70px;\n}\n.station-dot[data-v-4cc49487] {\r\n        width: 40px;\r\n        height: 40px;\n}\n.station-name[data-v-4cc49487] {\r\n        font-size: 0.75rem;\n}\n.journeys-section .row[data-v-4cc49487] {\r\n        flex-direction: column;\n}\n.journeys-section .col-md-6[data-v-4cc49487] {\r\n        width: 100%;\r\n        padding: 0 !important;\r\n        margin-bottom: 1rem;\n}\n}\n@media (max-width: 576px) {\n.stations-header[data-v-4cc49487] {\r\n        padding: 1rem;\n}\n.station-marker[data-v-4cc49487] {\r\n        width: 60px;\n}\n.station-dot[data-v-4cc49487] {\r\n        width: 35px;\r\n        height: 35px;\n}\n.station-name[data-v-4cc49487] {\r\n        font-size: 0.7rem;\n}\n.station-mode[data-v-4cc49487] {\r\n        font-size: 0.65rem;\r\n        padding: 1px 6px;\n}\n}\r\n", ""]);
// Exports
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (___CSS_LOADER_EXPORT___);


/***/ }),

/***/ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! !../../../../../node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js */ "./node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js");
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_style_index_0_id_4cc49487_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! !!../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css */ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css");

            

var options = {};

options.insert = "head";
options.singleton = false;

var update = _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default()(_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_style_index_0_id_4cc49487_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"], options);



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_style_index_0_id_4cc49487_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"].locals || {});

/***/ }),

/***/ "./resources/src/views/app/pages/pos.vue":
/*!***********************************************!*\
  !*** ./resources/src/views/app/pages/pos.vue ***!
  \***********************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./pos.vue?vue&type=template&id=4cc49487&scoped=true */ "./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true");
/* harmony import */ var _pos_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./pos.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js");
/* harmony import */ var _pos_vue_vue_type_style_index_0_id_4cc49487_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css */ "./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! !../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");



;


/* normalize component */

var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _pos_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render,
  _pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  "4cc49487",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/pos.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js":
/*!***********************************************************************!*\
  !*** ./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js ***!
  \***********************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./pos.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true":
/*!*****************************************************************************************!*\
  !*** ./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true ***!
  \*****************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_template_id_4cc49487_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./pos.vue?vue&type=template&id=4cc49487&scoped=true */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=template&id=4cc49487&scoped=true");


/***/ }),

/***/ "./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css":
/*!*******************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css ***!
  \*******************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_dist_cjs_js_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_pos_vue_vue_type_style_index_0_id_4cc49487_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader/dist/cjs.js!../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css */ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/pos.vue?vue&type=style&index=0&id=4cc49487&scoped=true&lang=css");


/***/ })

}]);