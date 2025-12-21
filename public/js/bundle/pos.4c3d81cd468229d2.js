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
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
/* harmony import */ var _utils__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../utils */ "./resources/src/utils/index.js");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _createForOfIteratorHelper(o, allowArrayLike) { var it = typeof Symbol !== "undefined" && o[Symbol.iterator] || o["@@iterator"]; if (!it) { if (Array.isArray(o) || (it = _unsupportedIterableToArray(o)) || allowArrayLike && o && typeof o.length === "number") { if (it) o = it; var i = 0; var F = function F() {}; return { s: F, n: function n() { if (i >= o.length) return { done: true }; return { done: false, value: o[i++] }; }, e: function e(_e) { throw _e; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var normalCompletion = true, didErr = false, err; return { s: function s() { it = it.call(o); }, n: function n() { var step = it.next(); normalCompletion = step.done; return step; }, e: function e(_e2) { didErr = true; err = _e2; }, f: function f() { try { if (!normalCompletion && it["return"] != null) it["return"](); } finally { if (didErr) throw err; } } }; }
function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }
function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) arr2[i] = arr[i]; return arr2; }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }


/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  metaInfo: {
    title: "Transit Dashboard"
  },
  data: function data() {
    return {
      currentLang: "",
      isLoading: true,
      journeys: [],
      vehiclePosition: 0,
      vehicleTimer: null,
      currentStationIndex: 0
    };
  },
  computed: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_1__.mapGetters)(["currentUser", "setting"])), {}, {
    stations: function stations() {
      if (this.journeys.length === 0) return [];
      var referenceJourney = this.journeys[0];
      return referenceJourney.stations || [];
    },
    transportSegments: function transportSegments() {
      if (this.stations.length < 2) return [];
      var segments = [];
      for (var i = 0; i < this.stations.length - 1; i++) {
        var current = this.stations[i];
        var next = this.stations[i + 1];
        segments.push({
          mode: current.transport_mode || 'road',
          start: Number(current.percentage),
          width: Number(next.percentage) - Number(current.percentage),
          id: i
        });
      }
      return segments;
    }
  }),
  mounted: function mounted() {
    this.changeSidebarProperties();
    this.GetElementsPos();
  },
  beforeDestroy: function beforeDestroy() {
    if (this.vehicleTimer) {
      clearInterval(this.vehicleTimer);
    }
  },
  methods: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_1__.mapActions)(["changeSidebarProperties", "logout"])), {}, {
    getStatusClass: function getStatusClass(status) {
      var classes = {
        pending: 'badge-warning',
        departured: 'badge-primary',
        arrived: 'badge-success',
        delayed: 'badge-danger',
        cancelled: 'badge-secondary'
      };
      return classes[status] || 'badge-secondary';
    },
    getStatusText: function getStatusText(status) {
      var statusMap = {
        pending: 'Pending',
        departured: 'Departured',
        arrived: 'Arrived',
        delayed: 'Delayed',
        cancelled: 'Cancelled',
        completed: 'Completed'
      };
      return statusMap[status] || status;
    },
    getCurrentLocation: function getCurrentLocation(journey) {
      var currentStop = journey.stations.find(function (stop) {
        return stop.order === journey.current_station_order;
      });
      return currentStop ? currentStop.name : 'In Transit';
    },
    getCurrentMode: function getCurrentMode(journey) {
      var currentStation = journey.stations.find(function (stop) {
        return stop.order === journey.current_station_order;
      });
      var mode = (currentStation === null || currentStation === void 0 ? void 0 : currentStation.transport_mode) || 'road';
      return mode.charAt(0).toUpperCase() + mode.slice(1);
    },
    getCurrentVehicleMode: function getCurrentVehicleMode() {
      var position = this.vehiclePosition;
      var _iterator = _createForOfIteratorHelper(this.transportSegments),
        _step;
      try {
        for (_iterator.s(); !(_step = _iterator.n()).done;) {
          var segment = _step.value;
          if (position >= segment.start && position <= segment.start + segment.width) {
            return 'mode-' + segment.mode;
          }
        }
      } catch (err) {
        _iterator.e(err);
      } finally {
        _iterator.f();
      }
      return 'mode-road';
    },
    getStationClass: function getStationClass(station) {
      // For the overview timeline, determine station state based on vehicle position
      if (Math.abs(this.vehiclePosition - Number(station.percentage)) < 5) {
        return 'current';
      }
      return this.vehiclePosition >= Number(station.percentage) ? 'passed' : 'upcoming';
    },
    getJourneyMode: function getJourneyMode(journey) {
      var currentStation = journey.stations.find(function (stop) {
        return stop.order === journey.current_station_order;
      });
      var mode = (currentStation === null || currentStation === void 0 ? void 0 : currentStation.transport_mode) || 'road';
      return 'mode-' + mode;
    },
    getModeClass: function getModeClass(mode) {
      if (typeof mode === 'string') {
        mode = mode.toLowerCase();
        return {
          'mode-sea': mode === 'sea',
          'mode-road': mode === 'road',
          'mode-air': mode === 'air'
        };
      }
      return {};
    },
    getModeIcon: function getModeIcon(mode) {
      var icons = {
        sea: 'i-Ship',
        road: 'i-Truck',
        air: 'i-Plane'
      };
      return icons[mode] || 'i-Truck';
    },
    getModeLabel: function getModeLabel(mode) {
      var labels = {
        sea: 'Sea',
        road: 'Road',
        air: 'Air'
      };
      return labels[mode] || 'Road';
    },
    getVehicleImage: function getVehicleImage() {
      var position = this.vehiclePosition;

      // Find the nearest station based on vehicle position
      var nearestStation = null;
      var minDistance = Infinity;
      var _iterator2 = _createForOfIteratorHelper(this.stations),
        _step2;
      try {
        for (_iterator2.s(); !(_step2 = _iterator2.n()).done;) {
          var station = _step2.value;
          var distance = Math.abs(position - Number(station.percentage));
          if (distance < minDistance) {
            minDistance = distance;
            nearestStation = station;
          }
        }

        // Return vehicleImage from the nearest station if it exists
      } catch (err) {
        _iterator2.e(err);
      } finally {
        _iterator2.f();
      }
      if (nearestStation && nearestStation.vehicleImage) {
        console.log("vehicle image", nearestStation.vehicleImage);
        return nearestStation.vehicleImage;
      }

      // Fallback: find which segment we're in and return mode-based icon
      var _iterator3 = _createForOfIteratorHelper(this.transportSegments),
        _step3;
      try {
        for (_iterator3.s(); !(_step3 = _iterator3.n()).done;) {
          var segment = _step3.value;
          if (position >= segment.start && position <= segment.start + segment.width) {
            // Return a default image based on transport mode
            return segment.vehicleImage;
          }
        }
      } catch (err) {
        _iterator3.e(err);
      } finally {
        _iterator3.f();
      }
      return null;
    },
    getDefaultVehicleImage: function getDefaultVehicleImage(mode) {
      // You can set default images based on transport mode here
      var defaultImages = {
        sea: '/icons/cargo-ship.png',
        road: '/icons/track.png',
        air: '/icons/airplane.png'
      };
      return defaultImages[mode] || '/icons/track.png';
    },
    getJourneyVehicleIcon: function getJourneyVehicleIcon(journey) {
      var currentStation = journey.stations.find(function (stop) {
        return stop.order === journey.current_station_order;
      });
      var mode = (currentStation === null || currentStation === void 0 ? void 0 : currentStation.transport_mode) || 'road';
      return this.getModeIcon(mode);
    },
    getJourneyProgress: function getJourneyProgress(journey) {
      var currentIndex = journey.current_station_order;
      if (currentIndex === 0) return 0;
      if (currentIndex === journey.stations.length) return 100;
      var currentStation = journey.stations[currentIndex];
      var prevStation = journey.stations[currentIndex - 1];
      var prevPercent = Number(prevStation.percentage);
      var currentPercent = Number(currentStation.percentage);
      var betweenProgress = journey.between_stations_percentage || 0;
      return prevPercent + (currentPercent - prevPercent) * betweenProgress;
    },
    getJourneySegments: function getJourneySegments(journey) {
      if (journey.stations.length < 2) return [];
      var segments = [];
      for (var i = 0; i < journey.stations.length - 1; i++) {
        var current = journey.stations[i];
        var next = journey.stations[i + 1];
        segments.push({
          mode: current.transport_mode || 'road',
          start: Number(current.percentage),
          width: Number(next.percentage) - Number(current.percentage),
          id: "journey-".concat(journey.id, "-").concat(i)
        });
      }
      return segments;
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
    startVehicleMovement: function startVehicleMovement() {
      var _this = this;
      if (this.vehicleTimer) clearInterval(this.vehicleTimer);

      // Find current station based on vehicle position
      var findCurrentStationIndex = function findCurrentStationIndex() {
        for (var i = _this.stations.length - 1; i >= 0; i--) {
          if (_this.vehiclePosition >= Number(_this.stations[i].percentage)) {
            return i;
          }
        }
        return 0;
      };
      this.vehicleTimer = setInterval(function () {
        _this.vehiclePosition += 0.5;
        if (_this.vehiclePosition >= 100) _this.vehiclePosition = 0;
        _this.currentStationIndex = findCurrentStationIndex();
      }, 100);
    },
    GetElementsPos: function GetElementsPos() {
      var _this2 = this;
      axios.get("getScreenData").then(function (response) {
        _this2.journeys = response.data.data || [];
        _this2.isLoading = false;

        // Make sure stations have vehicleImage properties
        if (_this2.journeys.length > 0 && _this2.journeys[0].stations) {
          // Check if stations have vehicleImage, if not add default based on mode
          _this2.journeys[0].stations.forEach(function (station) {
            if (!station.vehicleImage) {
              station.vehicleImage = _this2.getDefaultVehicleImage(station.transport_mode);
            }
          });
        }
        _this2.$nextTick(function () {
          _this2.startVehicleMovement();
        });
      })["catch"](function (error) {
        console.error("Error fetching data:", error);
        _this2.isLoading = false;
      });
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
    staticClass: "card-order border-0 shadow",
    attrs: {
      "no-body": ""
    }
  }, [_c("div", {
    staticClass: "main-header"
  }, [_c("div", {
    staticClass: "header-left"
  }, [_c("div", {
    staticClass: "logo"
  }, [_c("router-link", {
    attrs: {
      to: "/app/transits"
    }
  }, [_c("img", {
    staticClass: "rounded-circle",
    attrs: {
      src: "/images/" + _vm.currentUser.logo,
      alt: "",
      width: "40",
      height: "40"
    }
  })])], 1), _vm._v(" "), _c("div", {
    staticClass: "header-info"
  }, [_c("h6", {
    staticClass: "mb-0 font-weight-bold"
  }, [_vm._v(_vm._s(_vm.setting.CompanyName))]), _vm._v(" "), _c("small", {
    staticClass: "text-muted"
  }, [_vm._v(" " + _vm._s(_vm.setting.footer))])])]), _vm._v(" "), _c("div", {
    staticClass: "header-right"
  }, [_c("i", {
    staticClass: "i-Full-Screen header-icon",
    on: {
      click: _vm.handleFullScreen
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "journeys-section route-overview-section"
  }, [_c("div", {
    staticClass: "section-header"
  }, [_c("h5", [_vm._v("Route Overview")]), _vm._v(" "), _c("div", {
    staticClass: "transport-legends"
  }, [_c("div", {
    staticClass: "legend-item"
  }, [_c("div", {
    staticClass: "legend-dot sea"
  }), _vm._v(" "), _c("span", [_vm._v("Sea")])]), _vm._v(" "), _c("div", {
    staticClass: "legend-item"
  }, [_c("div", {
    staticClass: "legend-dot road"
  }), _vm._v(" "), _c("span", [_vm._v("Road")])]), _vm._v(" "), _c("div", {
    staticClass: "legend-item"
  }, [_c("div", {
    staticClass: "legend-dot air"
  }), _vm._v(" "), _c("span", [_vm._v("Air")])])])]), _vm._v(" "), _c("div", {
    staticClass: "journey-item"
  }, [_c("div", {
    staticClass: "journey-card route-overview-card"
  }, [_c("div", {
    staticClass: "timeline-wrapper"
  }, [_c("div", {
    staticClass: "progress-container"
  }, [_c("div", {
    staticClass: "progress-background"
  }), _vm._v(" "), _vm._l(_vm.transportSegments, function (segment, index) {
    return _c("div", {
      key: "segment-" + index,
      staticClass: "transport-segment",
      "class": _vm.getModeClass(segment.mode),
      style: {
        left: segment.start + "%",
        width: segment.width + "%"
      }
    });
  }), _vm._v(" "), _c("div", {
    staticClass: "progress-fill",
    style: {
      width: _vm.vehiclePosition + "%"
    }
  }), _vm._v(" "), _vm._l(_vm.stations, function (station, index) {
    return _c("div", {
      key: "station-" + index,
      staticClass: "station-bullet",
      "class": _vm.getStationClass(station),
      style: {
        left: station.percentage + "%"
      }
    }, [_c("div", {
      staticClass: "bullet-dot"
    }), _vm._v(" "), _vm.getStationClass(station) === "current" ? _c("div", {
      staticClass: "bullet-pulse"
    }) : _vm._e()]);
  }), _vm._v(" "), _c("div", {
    staticClass: "moving-vehicle",
    "class": _vm.getCurrentVehicleMode(),
    style: {
      left: _vm.vehiclePosition + "%"
    }
  }, [_vm.getVehicleImage() ? _c("img", {
    staticClass: "vehicle-image",
    attrs: {
      src: _vm.getVehicleImage(),
      alt: "Vehicle"
    }
  }) : _vm._e()])], 2), _vm._v(" "), _c("div", {
    staticClass: "station-labels"
  }, _vm._l(_vm.stations, function (station, index) {
    return _c("div", {
      key: "label-" + index,
      staticClass: "station-label",
      style: {
        left: station.percentage + "%"
      }
    }, [_c("div", {
      staticClass: "label-box"
    }, [_c("div", {
      staticClass: "station-name"
    }, [_vm._v(_vm._s(station.name))]), _vm._v(" "), _c("div", {
      staticClass: "station-distance"
    }, [_vm._v(_vm._s(Math.round(station.percentage)) + "%")])])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "journeys-section"
  }, [_c("div", {
    staticClass: "section-header"
  }, [_c("h5", [_vm._v("Active Shipments")]), _vm._v(" "), _c("span", {
    staticClass: "badge badge-primary"
  }, [_vm._v(_vm._s(_vm.journeys.length) + " Active")])]), _vm._v(" "), _c("div", {
    staticClass: "journeys-list"
  }, _vm._l(_vm.journeys, function (journey) {
    return _c("div", {
      key: journey.id,
      staticClass: "journey-item"
    }, [_c("div", {
      staticClass: "journey-card"
    }, [_c("div", {
      staticClass: "journey-header"
    }, [_c("div", {
      staticClass: "journey-info"
    }, [_c("h6", {
      staticClass: "journey-title"
    }, [_vm._v(_vm._s(journey.title))]), _vm._v(" "), _c("div", {
      staticClass: "journey-meta"
    }, [_c("span", {
      staticClass: "meta-item"
    }, [_c("i", {
      staticClass: "i-Calendar"
    }), _vm._v("\n                                                    " + _vm._s(journey.start_date_display) + "\n                                                ")]), _vm._v(" "), _c("span", {
      staticClass: "meta-divider"
    }, [_vm._v("•")]), _vm._v(" "), _c("span", {
      staticClass: "meta-item"
    }, [_c("i", {
      staticClass: "i-Clock"
    }), _vm._v("\n                                                    " + _vm._s(journey.days_in_transit) + "\n                                                ")])])]), _vm._v(" "), _c("div", {
      staticClass: "journey-status"
    }, [_c("span", {
      staticClass: "badge",
      "class": _vm.getStatusClass(journey.status)
    }, [_vm._v("\n                                                " + _vm._s(_vm.getStatusText(journey.status)) + "\n                                            ")])])]), _vm._v(" "), _c("div", {
      staticClass: "journey-progress"
    }, [_c("div", {
      staticClass: "progress-bar"
    }, [_c("div", {
      staticClass: "track-background"
    }), _vm._v(" "), _vm._l(_vm.getJourneySegments(journey), function (segment, index) {
      return _c("div", {
        key: "journey-segment-" + journey.id + "-" + index,
        staticClass: "mode-segment",
        "class": _vm.getModeClass(segment.mode),
        style: {
          left: segment.start + "%",
          width: segment.width + "%"
        }
      });
    }), _vm._v(" "), _vm._l(journey.stations, function (station) {
      return _c("div", {
        key: "bullet-" + journey.id + "-" + station.order,
        staticClass: "station-bullet",
        "class": {
          passed: station.order < journey.current_station_order,
          current: station.order === journey.current_station_order,
          upcoming: station.order > journey.current_station_order
        },
        style: {
          left: station.percentage + "%"
        }
      }, [_c("div", {
        staticClass: "bullet-dot"
      }), _vm._v(" "), station.order === journey.current_station_order ? _c("div", {
        staticClass: "bullet-pulse"
      }) : _vm._e()]);
    }), _vm._v(" "), _c("div", {
      staticClass: "journey-vehicle",
      "class": _vm.getJourneyMode(journey),
      style: {
        left: _vm.getJourneyProgress(journey) + "%"
      }
    }, [journey.vehicleImage ? _c("img", {
      staticClass: "vehicle-image",
      attrs: {
        src: journey.vehicleImage,
        alt: "Vehicle"
      }
    }) : _vm._e()]), _vm._v(" "), _c("div", {
      staticClass: "progress-completed",
      style: {
        width: _vm.getJourneyProgress(journey) + "%"
      }
    })], 2)])])]);
  }), 0)])])], 1)], 1) : _vm._e()], 1)]);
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
___CSS_LOADER_EXPORT___.push([module.id, "\r\n/* ================= BASE STYLES ================= */\n.pos_page[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);\r\n    min-height: 100vh;\r\n    /* Removed padding */\n}\n.card-order[data-v-4cc49487] {\r\n    border-radius: 0;\r\n    background: white;\r\n    overflow: hidden;\r\n    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);\r\n    margin-bottom: 0;\n}\n.header-left[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\n}\n.header-info[data-v-4cc49487] {\r\n    margin-left: 16px;\n}\n.header-info h6[data-v-4cc49487] {\r\n    font-size: 16px;\r\n    font-weight: 600;\r\n    color: #2d3748;\r\n    margin-bottom: 2px;\n}\n.header-info small[data-v-4cc49487] {\r\n    font-size: 13px;\r\n    color: #718096;\r\n    font-weight: 400;\n}\n.header-right[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 16px;\n}\n.live-indicator[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    background: #e8f5e9;\r\n    color: #2e7d32;\r\n    padding: 6px 12px;\r\n    border-radius: 20px;\r\n    font-size: 12px;\r\n    font-weight: 600;\r\n    text-transform: uppercase;\r\n    letter-spacing: 0.5px;\n}\n.live-indicator .dot[data-v-4cc49487] {\r\n    width: 8px;\r\n    height: 8px;\r\n    background: #4caf50;\r\n    border-radius: 50%;\r\n    margin-right: 8px;\r\n    animation: pulse-4cc49487 1.5s infinite;\n}\n.header-icon[data-v-4cc49487] {\r\n    font-size: 20px;\r\n    color: #666;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    padding: 8px;\r\n    border-radius: 8px;\n}\n.header-icon[data-v-4cc49487]:hover {\r\n    color: #007bff;\r\n    background: #f0f9ff;\r\n    transform: scale(1.05);\n}\r\n\r\n/* ================= JOURNEYS SECTION (Used for both sections) ================= */\n.journeys-section[data-v-4cc49487] {\r\n    background: white;\r\n    padding: 24px;\n}\n.journeys-section.route-overview-section[data-v-4cc49487] {\r\n    padding-bottom: 0;\n}\n.section-header[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-bottom: 24px;\n}\n.section-header h5[data-v-4cc49487] {\r\n    font-size: 18px;\r\n    font-weight: 600;\r\n    color: #2d3748;\r\n    margin: 0;\n}\n.transport-legends[data-v-4cc49487] {\r\n    display: flex;\r\n    gap: 20px;\n}\n.legend-item[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    font-size: 12px;\r\n    color: #666;\r\n    font-weight: 500;\n}\n.legend-dot[data-v-4cc49487] {\r\n    width: 12px;\r\n    height: 12px;\r\n    border-radius: 50%;\r\n    margin-right: 8px;\n}\n.legend-dot.sea[data-v-4cc49487] { background: #2196f3;\n}\n.legend-dot.road[data-v-4cc49487] { background: #4caf50;\n}\n.legend-dot.air[data-v-4cc49487] { background: #ff9800;\n}\n.section-header .badge[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);\r\n    color: white;\r\n    font-weight: 600;\r\n    padding: 6px 12px;\r\n    border-radius: 20px;\r\n    font-size: 13px;\n}\r\n\r\n/* ================= ROUTE OVERVIEW SPECIFIC STYLES ================= */\n.route-overview-section .journey-item[data-v-4cc49487] {\r\n    background: white;\r\n    border: 1px solid #f0f2f5;\r\n    border-radius: 10px;\r\n    overflow: hidden;\r\n    margin-bottom: 0;\n}\n.route-overview-section .journey-item[data-v-4cc49487]:hover {\r\n    border-color: #e0e0e0;\r\n    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);\r\n    transform: translateY(-1px);\n}\n.route-overview-card[data-v-4cc49487] {\r\n    padding: 0;\r\n    background: linear-gradient(135deg, #1a237e 0%, #283593 100%);\r\n    border-radius: 10px;\r\n    overflow: hidden;\r\n    position: relative;\n}\n.route-overview-card[data-v-4cc49487]::before {\r\n    content: '';\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1440 320\"><path fill=\"rgba(255,255,255,0.05)\" d=\"M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,218.7C672,235,768,245,864,224C960,203,1056,149,1152,138.7C1248,128,1344,160,1392,176L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z\"></path></svg>');\r\n    background-position: bottom;\r\n    background-repeat: no-repeat;\r\n    opacity: 0.5;\r\n    pointer-events: none;\n}\r\n\r\n/* Timeline Wrapper */\n.timeline-wrapper[data-v-4cc49487] {\r\n    position: relative;\r\n    z-index: 1;\r\n    padding: 24px;\n}\r\n\r\n/* Progress Container */\n.progress-container[data-v-4cc49487] {\r\n    position: relative;\r\n    height: 8px;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 4px;\r\n    margin: 60px 0 48px 0; /* Increased top margin for vehicle space */\r\n    overflow: visible;\n}\n.progress-background[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    height: 100%;\r\n    background: inherit;\r\n    border-radius: 4px;\n}\r\n\r\n/* Transport Segments */\n.transport-segment[data-v-4cc49487] {\r\n    position: absolute;\r\n    height: 100%;\r\n    transition: all 0.3s ease;\r\n    border-radius: 4px;\r\n    z-index: 1;\n}\n.transport-segment.mode-sea[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #2196f3, #1976d2);\n}\n.transport-segment.mode-road[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #4caf50, #388e3c);\n}\n.transport-segment.mode-air[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #ff9800, #f57c00);\n}\r\n\r\n/* Progress Fill */\n.progress-fill[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    height: 100%;\r\n    background: linear-gradient(90deg, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.6));\r\n    border-radius: 4px;\r\n    transition: width 0.3s ease;\r\n    box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);\r\n    z-index: 2;\n}\r\n\r\n/* ================= JOURNEYS LIST ================= */\n.journeys-list[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 16px;\n}\n.journey-item[data-v-4cc49487] {\r\n    background: white;\r\n    border: 1px solid #f0f2f5;\r\n    border-radius: 10px;\r\n    overflow: hidden;\r\n    transition: all 0.3s ease;\n}\n.journey-item[data-v-4cc49487]:hover {\r\n    border-color: #e0e0e0;\r\n    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);\r\n    transform: translateY(-1px);\n}\n.journey-card[data-v-4cc49487] {\r\n    padding: 20px;\n}\r\n\r\n/* Journey Header */\n.journey-header[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    margin-bottom: 20px;\n}\n.journey-icon[data-v-4cc49487] {\r\n    width: 44px;\r\n    height: 44px;\r\n    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);\r\n    border-radius: 10px;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    margin-right: 16px;\r\n    font-size: 20px;\r\n    color: white;\n}\n.journey-info[data-v-4cc49487] {\r\n    flex: 1;\n}\n.journey-title[data-v-4cc49487] {\r\n    font-size: 15px;\r\n    font-weight: 600;\r\n    color: #2d3748;\r\n    margin-bottom: 4px;\n}\n.journey-meta[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 12px;\r\n    font-size: 13px;\r\n    color: #718096;\n}\n.meta-item[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\n}\n.meta-item i[data-v-4cc49487] {\r\n    margin-right: 4px;\r\n    font-size: 12px;\n}\n.meta-divider[data-v-4cc49487] {\r\n    color: #e0e0e0;\n}\n.journey-status .badge[data-v-4cc49487] {\r\n    padding: 6px 12px;\r\n    border-radius: 20px;\r\n    font-size: 11px;\r\n    font-weight: 600;\r\n    text-transform: uppercase;\r\n    letter-spacing: 0.5px;\n}\n.badge-warning[data-v-4cc49487] {\r\n    background: #fff3e0;\r\n    color: #ef6c00;\n}\n.badge-primary[data-v-4cc49487] {\r\n    background: #e3f2fd;\r\n    color: #1976d2;\n}\n.badge-success[data-v-4cc49487] {\r\n    background: #e8f5e9;\r\n    color: #2e7d32;\n}\n.badge-danger[data-v-4cc49487] {\r\n    background: #ffebee;\r\n    color: #c62828;\n}\n.badge-secondary[data-v-4cc49487] {\r\n    background: #f5f5f5;\r\n    color: #616161;\n}\r\n\r\n/* Journey Progress */\n.journey-progress[data-v-4cc49487] {\r\n    margin-top: 20px;\n}\n.current-mode[data-v-4cc49487] {\r\n    margin-bottom: 12px;\n}\n.mode-badge[data-v-4cc49487] {\r\n    display: inline-flex;\r\n    align-items: center;\r\n    padding: 6px 12px;\r\n    border-radius: 20px;\r\n    font-size: 12px;\r\n    font-weight: 600;\n}\n.mode-badge.mode-sea[data-v-4cc49487] {\r\n    background: #e3f2fd;\r\n    color: #1976d2;\n}\n.mode-badge.mode-road[data-v-4cc49487] {\r\n    background: #e8f5e9;\r\n    color: #2e7d32;\n}\n.mode-badge.mode-air[data-v-4cc49487] {\r\n    background: #fff3e0;\r\n    color: #ef6c00;\n}\n.mode-badge i[data-v-4cc49487] {\r\n    margin-right: 6px;\r\n    font-size: 12px;\n}\r\n\r\n/* Progress Bar */\n.progress-bar[data-v-4cc49487] {\r\n    position: relative;\r\n    height: 6px;\r\n    margin: 40px 0 20px 0; /* Increased top margin for vehicle space */\r\n    border-radius: 3px;\r\n    overflow: visible;\n}\n.track-background[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    height: 100%;\r\n    background: #f0f2f5;\r\n    border-radius: 3px;\r\n    z-index: 1;\n}\n.mode-segment[data-v-4cc49487] {\r\n    position: absolute;\r\n    height: 100%;\r\n    border-radius: 3px;\r\n    z-index: 2;\n}\n.mode-segment.mode-sea[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #2196f3, #1976d2);\n}\n.mode-segment.mode-road[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #4caf50, #388e3c);\n}\n.mode-segment.mode-air[data-v-4cc49487] {\r\n    background: linear-gradient(90deg, #ff9800, #f57c00);\n}\r\n\r\n/* ================= VEHICLE STYLES (Positioned above progress line) ================= */\r\n\r\n/* Moving Vehicle - Route Overview (positioned above the progress line) */\n.moving-vehicle[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0; /* Changed from 50% to 0% to position above */\r\n    transform: translate(-50%, -100%); /* Move above the line */\r\n    transition: left 0.3s ease;\r\n    z-index: 20; /* Increased to be above everything */\r\n    animation: float-4cc49487 3s ease-in-out infinite;\n}\r\n\r\n/* Journey Vehicle - Journey List (positioned above the progress line) */\n.journey-vehicle[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0; /* Changed from 50% to 0% to position above */\r\n    transform: translate(-50%, -100%); /* Move above the line */\r\n    z-index: 20; /* Increased to be above everything */\r\n    transition: left 0.3s ease;\r\n    animation: float-4cc49487 2s ease-in-out infinite;\n}\r\n\r\n/* Vehicle Image Styles - Route Overview */\n.route-overview-section .vehicle-image[data-v-4cc49487] {\r\n    width: 140px;\r\n    height: 70px;\r\n    -o-object-fit: contain;\r\n       object-fit: contain;\r\n    margin-bottom: -20px;\r\n    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3)); /* Shadow for visibility */\n}\r\n\r\n/* Vehicle Image Styles - Journey List */\n.journeys-list .vehicle-image[data-v-4cc49487] {\r\n    width: 140px;\r\n    height: 70px;\r\n    -o-object-fit: contain;\r\n       object-fit: contain;\r\n    margin-bottom: -16px;\r\n    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3)); /* Shadow for visibility */\n}\r\n\r\n/* Remove old vehicle-icon styles since we're using direct images */\n.moving-vehicle .vehicle-icon[data-v-4cc49487],\r\n.journey-vehicle .vehicle-icon[data-v-4cc49487] {\r\n    display: none;\n}\r\n\r\n/* ================= COMMON STYLES FOR BOTH SECTIONS ================= */\r\n\r\n/* Station Bullets (Common for both timeline and journey list) */\n.station-bullet[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%; /* Stays on the progress line */\r\n    transform: translate(-50%, -50%);\r\n    z-index: 10;\n}\n.bullet-dot[data-v-4cc49487] {\r\n    width: 12px;\r\n    height: 12px;\r\n    background: white;\r\n    border: 2px solid #b0bec5;\r\n    border-radius: 50%;\r\n    transition: all 0.3s ease;\n}\r\n\r\n/* Route Overview specific bullet styles */\n.route-overview-section .station-bullet.passed .bullet-dot[data-v-4cc49487] {\r\n    background: #4caf50;\r\n    border-color: #4caf50;\n}\n.route-overview-section .station-bullet.current .bullet-dot[data-v-4cc49487] {\r\n    background: #ffd700;\r\n    border-color: #ffd700;\r\n    transform: scale(1.3);\r\n    box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);\n}\n.route-overview-section .station-bullet.upcoming .bullet-dot[data-v-4cc49487] {\r\n    background: #f0f2f5;\r\n    border-color: #b0bec5;\n}\r\n\r\n/* Journey List specific bullet styles */\n.journeys-list .station-bullet.passed .bullet-dot[data-v-4cc49487] {\r\n    background: #4caf50;\r\n    border-color: #4caf50;\n}\n.journeys-list .station-bullet.current .bullet-dot[data-v-4cc49487] {\r\n    background: #2196f3;\r\n    border-color: #2196f3;\r\n    transform: scale(1.3);\r\n    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2);\n}\n.journeys-list .station-bullet.upcoming .bullet-dot[data-v-4cc49487] {\r\n    background: #f0f2f5;\r\n    border-color: #b0bec5;\n}\n.bullet-pulse[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 50%;\r\n    transform: translate(-50%, -50%);\r\n    width: 24px;\r\n    height: 24px;\r\n    border-radius: 50%;\r\n    animation: pulse-4cc49487 2s infinite;\r\n    z-index: -1;\n}\n.route-overview-section .bullet-pulse[data-v-4cc49487] {\r\n    background: rgba(255, 215, 0, 0.2);\n}\n.journeys-list .bullet-pulse[data-v-4cc49487] {\r\n    background: rgba(33, 150, 243, 0.2);\n}\r\n\r\n/* Vehicle Glow (kept for potential use, though currently hidden) */\n.vehicle-glow[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 50%;\r\n    transform: translate(-50%, -50%);\r\n    width: 48px;\r\n    height: 48px;\r\n    background: inherit;\r\n    border-radius: 50%;\r\n    opacity: 0.3;\r\n    filter: blur(8px);\r\n    z-index: -1;\n}\r\n\r\n/* Station Labels */\n.station-labels[data-v-4cc49487] {\r\n    position: relative;\r\n    height: 40px;\n}\n.station-label[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    transform: translateX(-50%);\r\n    text-align: center;\n}\n.label-box[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.95);\r\n    padding: 8px 12px;\r\n    border-radius: 8px;\r\n    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);\r\n    min-width: 100px;\r\n    -webkit-backdrop-filter: blur(4px);\r\n            backdrop-filter: blur(4px);\r\n    transition: all 0.3s ease;\n}\n.station-label:hover .label-box[data-v-4cc49487] {\r\n    transform: translateY(-2px);\r\n    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);\n}\n.station-name[data-v-4cc49487] {\r\n    font-size: 13px;\r\n    font-weight: 600;\r\n    color: #1a237e;\r\n    margin-bottom: 2px;\r\n    white-space: nowrap;\n}\n.station-distance[data-v-4cc49487] {\r\n    font-size: 11px;\r\n    color: #666;\r\n    font-weight: 500;\n}\n.progress-completed[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    height: 100%;\r\n    background: linear-gradient(90deg, rgba(33, 150, 243, 0.3), rgba(33, 150, 243, 0.2));\r\n    border-radius: 3px;\r\n    transition: width 0.3s ease;\r\n    z-index: 3;\n}\r\n\r\n/* Progress Info */\n.progress-info[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-top: 12px;\n}\n.current-location[data-v-4cc49487] {\r\n    font-size: 14px;\n}\n.current-location .label[data-v-4cc49487] {\r\n    color: #718096;\r\n    margin-right: 8px;\n}\n.current-location .location[data-v-4cc49487] {\r\n    font-weight: 600;\r\n    color: #2d3748;\n}\n.progress-percentage[data-v-4cc49487] {\r\n    font-size: 18px;\r\n    font-weight: 700;\r\n    color: #2196f3;\n}\r\n\r\n/* ================= ANIMATIONS ================= */\n@keyframes pulse-4cc49487 {\n0% {\r\n        transform: translate(-50%, -50%) scale(1);\r\n        opacity: 0.5;\n}\n50% {\r\n        transform: translate(-50%, -50%) scale(1.2);\r\n        opacity: 0.2;\n}\n100% {\r\n        transform: translate(-50%, -50%) scale(1);\r\n        opacity: 0.5;\n}\n}\n@keyframes float-4cc49487 {\n0%, 100% {\r\n        transform: translate(-50%, -100%); /* Updated for new position */\n}\n50% {\r\n        transform: translate(-50%, calc(-100% - 5px)); /* Updated for new position */\n}\n}\r\n\r\n/* ================= RESPONSIVE DESIGN ================= */\n@media (max-width: 768px) {\n.journeys-section[data-v-4cc49487] {\r\n        padding: 20px;\n}\n.section-header[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        gap: 16px;\n}\n.transport-legends[data-v-4cc49487] {\r\n        width: 100%;\r\n        justify-content: flex-start;\n}\n.progress-container[data-v-4cc49487] {\r\n        margin: 50px 0 40px 0; /* Adjusted for mobile */\n}\n.label-box[data-v-4cc49487] {\r\n        min-width: 80px;\n}\n.journey-card[data-v-4cc49487] {\r\n        padding: 16px;\n}\n.journey-header[data-v-4cc49487] {\r\n        flex-wrap: wrap;\n}\n.journey-status[data-v-4cc49487] {\r\n        margin-top: 8px;\r\n        width: 100%;\n}\r\n    \r\n    /* Smaller vehicle images on mobile */\n.route-overview-section .vehicle-image[data-v-4cc49487] {\r\n        width: 80px;\r\n        height: 50px;\n}\n.journeys-list .vehicle-image[data-v-4cc49487] {\r\n        width: 60px;\r\n        height: 35px;\n}\n.progress-bar[data-v-4cc49487] {\r\n        margin: 35px 0 20px 0; /* Adjusted for mobile */\n}\n}\n@media (max-width: 576px) {\n.header-info h6[data-v-4cc49487] {\r\n        font-size: 14px;\n}\n.live-indicator[data-v-4cc49487] {\r\n        padding: 4px 10px;\r\n        font-size: 11px;\n}\n.station-name[data-v-4cc49487] {\r\n        font-size: 12px;\n}\n.label-box[data-v-4cc49487] {\r\n        min-width: 70px;\r\n        padding: 6px 10px;\n}\n.journey-meta[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        gap: 4px;\n}\n.meta-divider[data-v-4cc49487] {\r\n        display: none;\n}\n.progress-info[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        gap: 8px;\n}\n.progress-percentage[data-v-4cc49487] {\r\n        align-self: flex-end;\n}\r\n    \r\n    /* Even smaller vehicle images on very small screens */\n.route-overview-section .vehicle-image[data-v-4cc49487] {\r\n        width: 140px;\r\n        height: 80px;\n}\n.journeys-list .vehicle-image[data-v-4cc49487] {\r\n        width: 140px;\r\n        height: 80px;\n}\n.progress-container[data-v-4cc49487] {\r\n        margin: 45px 0 35px 0;\n}\n.progress-bar[data-v-4cc49487] {\r\n        margin: 30px 0 15px 0;\n}\n}\r\n", ""]);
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