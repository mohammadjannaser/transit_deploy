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
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }


/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  metaInfo: {
    title: "Journey Dashboard"
  },
  data: function data() {
    return {
      isLoading: true,
      currentJourney: null,
      currentTime: '',
      vehicleSpeed: 65,
      wheelRotation: 0,
      isMoving: true,
      hoverStation: null,
      fuelLevel: 85,
      animationInterval: null,
      updateInterval: null
    };
  },
  computed: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_1__.mapGetters)(["currentUser"])), {}, {
    currentStation: function currentStation() {
      var _this$currentJourney,
        _this = this;
      if (!((_this$currentJourney = this.currentJourney) !== null && _this$currentJourney !== void 0 && _this$currentJourney.stations)) return {};
      return this.currentJourney.stations.find(function (s) {
        return s.order === _this.currentJourney.current_station_order;
      }) || this.currentJourney.stations[0];
    },
    nextStation: function nextStation() {
      var _this$currentJourney2;
      if (!((_this$currentJourney2 = this.currentJourney) !== null && _this$currentJourney2 !== void 0 && _this$currentJourney2.stations)) return {};
      var nextIndex = this.currentJourney.current_station_order;
      if (nextIndex < this.currentJourney.stations.length) {
        return this.currentJourney.stations[nextIndex];
      }
      return this.currentJourney.stations[this.currentJourney.stations.length - 1];
    }
  }),
  mounted: function mounted() {
    this.changeSidebarProperties();
    this.loadJourneyData();
    this.startAnimations();
    this.startLiveUpdates();
  },
  beforeDestroy: function beforeDestroy() {
    this.stopAnimations();
  },
  methods: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_1__.mapActions)(["changeSidebarProperties", "logout"])), {}, {
    // Status Methods
    getStatusBadgeClass: function getStatusBadgeClass(status) {
      var classes = {
        pending: 'status-pending',
        departured: 'status-departured',
        arrived: 'status-arrived',
        delayed: 'status-delayed',
        cancelled: 'status-cancelled'
      };
      return classes[status] || 'status-pending';
    },
    getStatusIcon: function getStatusIcon(status) {
      var icons = {
        pending: 'i-Clock',
        departured: 'i-Arrow-Right',
        arrived: 'i-Check',
        delayed: 'i-Clock-Warning',
        cancelled: 'i-Close-Circle'
      };
      return icons[status] || 'i-Clock';
    },
    getStatusText: function getStatusText(status) {
      var statusMap = {
        pending: 'Pending',
        departured: 'In Transit',
        arrived: 'Arrived',
        delayed: 'Delayed',
        cancelled: 'Cancelled'
      };
      return statusMap[status] || status;
    },
    // Station Methods
    getStationIcon: function getStationIcon(station) {
      var icons = {
        sea: 'i-Ship',
        road: 'i-Truck',
        air: 'i-Plane',
        rail: 'i-Train'
      };
      return icons[station.transport_mode] || 'i-Location';
    },
    getStationStatusClass: function getStationStatusClass(station) {
      if (station.order < this.currentJourney.current_station_order) return 'status-passed';
      if (station.order === this.currentJourney.current_station_order) return 'status-current';
      return 'status-upcoming';
    },
    getStationStatusText: function getStationStatusText(station) {
      if (station.order < this.currentJourney.current_station_order) return 'Passed';
      if (station.order === this.currentJourney.current_station_order) return 'Current';
      return 'Upcoming';
    },
    // Utility Methods
    formatTime: function formatTime(timeString) {
      if (!timeString) return "N/A";
      return new Date(timeString).toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
      });
    },
    calculateDistance: function calculateDistance(station) {
      var baseDistance = 1000;
      return Math.round(baseDistance * station.order);
    },
    // Get station position based on its order (even distribution)
    getStationPosition: function getStationPosition(station) {
      var _this$currentJourney3;
      if (!((_this$currentJourney3 = this.currentJourney) !== null && _this$currentJourney3 !== void 0 && _this$currentJourney3.stations) || this.currentJourney.stations.length === 0) return 0;
      var totalStations = this.currentJourney.stations.length;
      // Evenly distribute stations along the track
      return (station.order - 1) / (totalStations - 1) * 100;
    },
    // Calculate vehicle position based on current station and progress between stations
    getVehiclePosition: function getVehiclePosition() {
      var _this$currentJourney4;
      if (!((_this$currentJourney4 = this.currentJourney) !== null && _this$currentJourney4 !== void 0 && _this$currentJourney4.stations) || this.currentJourney.stations.length === 0) return 0;
      var currentStationOrder = this.currentJourney.current_station_order || 1;
      var betweenProgress = this.currentJourney.between_stations_percentage || 0;

      // Find current station
      var currentStation = this.currentJourney.stations.find(function (s) {
        return s.order === currentStationOrder;
      });
      if (!currentStation) return 0;

      // Calculate position of current station
      var currentStationPos = this.getStationPosition(currentStation);

      // If it's the first station, just show progress from start to first station
      if (currentStationOrder === 1) {
        return currentStationPos * betweenProgress;
      }

      // Find previous station
      var prevStation = this.currentJourney.stations.find(function (s) {
        return s.order === currentStationOrder - 1;
      });
      if (!prevStation) return currentStationPos;

      // Calculate position of previous station
      var prevStationPos = this.getStationPosition(prevStation);

      // Calculate position between previous and current station
      var distanceBetweenStations = currentStationPos - prevStationPos;
      return prevStationPos + distanceBetweenStations * betweenProgress;
    },
    // Animation Methods
    startAnimations: function startAnimations() {
      var _this2 = this;
      // Vehicle wheel rotation
      this.animationInterval = setInterval(function () {
        _this2.wheelRotation = (_this2.wheelRotation + 10) % 360;

        // Simulate vehicle movement
        if (_this2.isMoving) {
          var _this2$currentJourney;
          // Simulate small progress between stations
          if (((_this2$currentJourney = _this2.currentJourney) === null || _this2$currentJourney === void 0 ? void 0 : _this2$currentJourney.between_stations_percentage) !== undefined) {
            _this2.currentJourney.between_stations_percentage = Math.min(1, _this2.currentJourney.between_stations_percentage + 0.01);

            // When reaching the next station
            if (_this2.currentJourney.between_stations_percentage >= 1) {
              _this2.currentJourney.between_stations_percentage = 0;
              if (_this2.currentJourney.current_station_order < _this2.currentJourney.stations.length) {
                _this2.currentJourney.current_station_order++;
              }
            }
          }

          // Vary speed slightly for realism
          _this2.vehicleSpeed = 60 + Math.random() * 20;
          _this2.fuelLevel = Math.max(0, _this2.fuelLevel - 0.01);
        }
      }, 100);
    },
    startLiveUpdates: function startLiveUpdates() {
      var _this3 = this;
      this.updateInterval = setInterval(function () {
        _this3.updateCurrentTime();
      }, 5000);
    },
    stopAnimations: function stopAnimations() {
      if (this.animationInterval) clearInterval(this.animationInterval);
      if (this.updateInterval) clearInterval(this.updateInterval);
    },
    updateCurrentTime: function updateCurrentTime() {
      var now = new Date();
      this.currentTime = now.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
    },
    getParticleStyle: function getParticleStyle(index) {
      return {
        left: Math.random() * 100 + '%',
        top: Math.random() * 100 + '%',
        width: Math.random() * 4 + 2 + 'px',
        height: Math.random() * 4 + 2 + 'px',
        animationDelay: Math.random() * 5 + 's',
        animationDuration: Math.random() * 10 + 10 + 's'
      };
    },
    // Data Methods
    loadJourneyData: function loadJourneyData() {
      var _this4 = this;
      this.isLoading = true;
      axios.get("getScreenData").then(function (response) {
        if (response.data.data && response.data.data.length > 0) {
          // Take only the first journey
          _this4.currentJourney = response.data.data[0];

          // Initialize with first station if not set
          if (!_this4.currentJourney.current_station_order) {
            _this4.currentJourney.current_station_order = 1;
          }

          // Initialize progress tracking
          _this4.currentJourney.between_stations_percentage = 0.3;
        }
        _this4.isLoading = false;
        _this4.updateCurrentTime();
      })["catch"](function (error) {
        console.error("Error fetching data:", error);
        _this4.isLoading = false;
      });
    },
    refreshData: function refreshData() {
      this.loadJourneyData();
    },
    toggleFullScreen: function toggleFullScreen() {
      _utils__WEBPACK_IMPORTED_MODULE_0__["default"].toggleFullScreen();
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
    staticClass: "transit-dashboard"
  }, [_c("div", {
    staticClass: "container-fluid p-0 app-admin-wrap layout-sidebar-large clearfix"
  }, [_vm.isLoading ? _c("div", {
    staticClass: "loading-overlay"
  }, [_vm._m(0)]) : _vm._e(), _vm._v(" "), !_vm.isLoading && _vm.currentJourney ? _c("div", {
    staticClass: "dashboard-container"
  }, [_c("div", {
    staticClass: "dashboard-header"
  }, [_c("div", {
    staticClass: "header-left"
  }, [_c("div", {
    staticClass: "logo-container"
  }, [_c("router-link", {
    staticClass: "logo-link",
    attrs: {
      to: "/app/transits"
    }
  }, [_c("img", {
    staticClass: "company-logo",
    attrs: {
      src: "/images/" + _vm.currentUser.logo,
      alt: "Logo"
    }
  })])], 1), _vm._v(" "), _c("div", {
    staticClass: "journey-info-header"
  }, [_c("div", {
    staticClass: "journey-badge animate-pulse"
  }, [_c("i", {
    "class": _vm.currentJourney.icon + " journey-icon-sm"
  }), _vm._v(" "), _c("span", {
    staticClass: "journey-id"
  }, [_vm._v("Serial Number: " + _vm._s(_vm.currentJourney.serial_number))])]), _vm._v(" "), _c("h1", {
    staticClass: "journey-title animated-gradient"
  }, [_vm._v(_vm._s(_vm.currentJourney.title))]), _vm._v(" "), _c("div", {
    staticClass: "journey-meta"
  }, [_c("span", {
    staticClass: "meta-item"
  }, [_c("i", {
    staticClass: "i-Calendar"
  }), _vm._v("\n                                " + _vm._s(_vm.currentJourney.start_date_display) + "\n                            ")]), _vm._v(" "), _c("span", {
    staticClass: "meta-divider"
  }, [_vm._v("•")]), _vm._v(" "), _c("span", {
    staticClass: "meta-item"
  }, [_c("i", {
    staticClass: "i-Clock"
  }), _vm._v("\n                                " + _vm._s(_vm.currentJourney.days_in_transit) + "\n                            ")])])])]), _vm._v(" "), _c("div", {
    staticClass: "header-right"
  }, [_c("div", {
    staticClass: "control-panel"
  }, [_c("div", {
    staticClass: "live-status"
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "current-time animate-glow"
  }, [_c("i", {
    staticClass: "i-Clock"
  }), _vm._v("\n                                " + _vm._s(_vm.currentTime) + "\n                            ")])]), _vm._v(" "), _c("div", {
    staticClass: "header-actions"
  }, [_c("button", {
    staticClass: "action-btn refresh-btn",
    attrs: {
      title: "Refresh"
    },
    on: {
      click: _vm.refreshData
    }
  }, [_c("i", {
    staticClass: "i-Refresh"
  })]), _vm._v(" "), _c("button", {
    staticClass: "action-btn fullscreen-btn",
    attrs: {
      title: "Fullscreen"
    },
    on: {
      click: _vm.toggleFullScreen
    }
  }, [_c("i", {
    staticClass: "i-Full-Screen"
  })]), _vm._v(" "), _c("div", {
    staticClass: "status-display"
  }, [_c("span", {
    staticClass: "status-badge",
    "class": _vm.getStatusBadgeClass(_vm.currentJourney.status)
  }, [_c("i", {
    "class": _vm.getStatusIcon(_vm.currentJourney.status)
  }), _vm._v("\n                                    " + _vm._s(_vm.getStatusText(_vm.currentJourney.status)) + "\n                                ")])])])])])]), _vm._v(" "), _c("div", {
    staticClass: "dashboard-content"
  }, [_c("div", {
    staticClass: "journey-visualization"
  }, [_c("div", {
    staticClass: "visualization-background"
  }, [_c("div", {
    staticClass: "bg-layer bg-layer-1"
  }), _vm._v(" "), _c("div", {
    staticClass: "bg-layer bg-layer-2"
  }), _vm._v(" "), _c("div", {
    staticClass: "bg-layer bg-layer-3"
  }), _vm._v(" "), _c("div", {
    staticClass: "particles-container"
  }, _vm._l(30, function (i) {
    return _c("div", {
      key: i,
      staticClass: "particle",
      style: _vm.getParticleStyle(i)
    });
  }), 0)]), _vm._v(" "), _c("div", {
    staticClass: "progress-track-container"
  }, [_c("div", {
    staticClass: "progress-track-3d"
  }, [_c("div", {
    staticClass: "track-background"
  }), _vm._v(" "), _c("div", {
    staticClass: "track-glow"
  }), _vm._v(" "), _c("div", {
    staticClass: "track-progress",
    style: {
      width: _vm.getVehiclePosition() + "%"
    }
  }, [_c("div", {
    staticClass: "progress-glow"
  }), _vm._v(" "), _c("div", {
    staticClass: "progress-shine"
  })]), _vm._v(" "), _c("div", {
    staticClass: "vehicle-container",
    style: {
      left: _vm.getVehiclePosition() + "%"
    }
  }, [_c("div", {
    staticClass: "vehicle-3d"
  }, [_c("div", {
    staticClass: "vehicle-body"
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "vehicle-wheels"
  }, [_c("div", {
    staticClass: "wheel wheel-front",
    style: {
      transform: "rotate(".concat(_vm.wheelRotation, "deg)")
    }
  }), _vm._v(" "), _c("div", {
    staticClass: "wheel wheel-rear",
    style: {
      transform: "rotate(".concat(_vm.wheelRotation, "deg)")
    }
  })]), _vm._v(" "), _vm._m(3), _vm._v(" "), _vm.isMoving ? _c("div", {
    staticClass: "vehicle-exhaust"
  }) : _vm._e()]), _vm._v(" "), _c("div", {
    staticClass: "vehicle-shadow"
  }), _vm._v(" "), _vm.isMoving ? _c("div", {
    staticClass: "vehicle-trail"
  }) : _vm._e()])]), _vm._v(" "), _c("div", {
    staticClass: "stations-container"
  }, _vm._l(_vm.currentJourney.stations, function (station) {
    return _c("div", {
      key: station.order,
      staticClass: "station-marker",
      "class": {
        passed: station.order < _vm.currentJourney.current_station_order,
        current: station.order === _vm.currentJourney.current_station_order,
        upcoming: station.order > _vm.currentJourney.current_station_order,
        first: station.order === 1,
        last: station.order === _vm.currentJourney.stations.length
      },
      style: {
        left: _vm.getStationPosition(station) + "%"
      },
      on: {
        mouseenter: function mouseenter($event) {
          _vm.hoverStation = station.order;
        },
        mouseleave: function mouseleave($event) {
          _vm.hoverStation = null;
        }
      }
    }, [_c("div", {
      staticClass: "station-pin"
    }, [_c("div", {
      staticClass: "pin-outer"
    }), _vm._v(" "), _c("div", {
      staticClass: "pin-inner"
    }, [_c("i", {
      "class": _vm.getStationIcon(station)
    })]), _vm._v(" "), station.order === _vm.currentJourney.current_station_order ? _c("div", {
      staticClass: "pin-pulse"
    }) : _vm._e()]), _vm._v(" "), _c("div", {
      staticClass: "station-info-card",
      "class": {
        active: _vm.hoverStation === station.order
      }
    }, [_c("div", {
      staticClass: "info-header"
    }, [_c("h4", {
      staticClass: "station-name"
    }, [_vm._v(_vm._s(station.name))]), _vm._v(" "), _c("span", {
      staticClass: "station-order"
    }, [_vm._v("#" + _vm._s(station.order))])]), _vm._v(" "), _c("div", {
      staticClass: "info-body"
    }, [_c("div", {
      staticClass: "info-row"
    }, [_c("span", {
      staticClass: "label"
    }, [_vm._v("Status:")]), _vm._v(" "), _c("span", {
      staticClass: "value",
      "class": _vm.getStationStatusClass(station)
    }, [_vm._v("\n                                                    " + _vm._s(_vm.getStationStatusText(station)) + "\n                                                ")])]), _vm._v(" "), _c("div", {
      staticClass: "info-row"
    }, [_c("span", {
      staticClass: "label"
    }, [_vm._v("ETA:")]), _vm._v(" "), _c("span", {
      staticClass: "value"
    }, [_vm._v(_vm._s(_vm.formatTime(station.estimated_time)))])]), _vm._v(" "), _c("div", {
      staticClass: "info-row"
    }, [_c("span", {
      staticClass: "label"
    }, [_vm._v("Distance:")]), _vm._v(" "), _c("span", {
      staticClass: "value"
    }, [_vm._v(_vm._s(_vm.calculateDistance(station)) + " km")])])])])]);
  }), 0), _vm._v(" "), _c("div", {
    staticClass: "station-name-markers"
  }, _vm._l(_vm.currentJourney.stations, function (station) {
    return _c("div", {
      key: "name-" + station.order,
      staticClass: "station-name-marker",
      style: {
        left: _vm.getStationPosition(station) + "%"
      }
    }, [_c("span", {
      staticClass: "marker-line"
    }), _vm._v(" "), _c("span", {
      staticClass: "marker-text"
    }, [_vm._v(_vm._s(station.name))])]);
  }), 0)])])])])]) : _vm._e(), _vm._v(" "), !_vm.isLoading && !_vm.currentJourney ? _c("div", {
    staticClass: "no-data-state"
  }, [_c("div", {
    staticClass: "empty-state"
  }, [_c("i", {
    staticClass: "i-Ship empty-icon"
  }), _vm._v(" "), _c("h3", [_vm._v("No Active Journeys")]), _vm._v(" "), _c("p", [_vm._v("There are currently no journeys in transit.")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-primary",
    on: {
      click: _vm.refreshData
    }
  }, [_c("i", {
    staticClass: "i-Refresh"
  }), _vm._v("\n                    Refresh\n                ")])])]) : _vm._e()])]);
};
var staticRenderFns = [function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "spinner-container"
  }, [_c("div", {
    staticClass: "spinner spinner-primary"
  }), _vm._v(" "), _c("p", {
    staticClass: "loading-text"
  }, [_vm._v("Loading Journey Data...")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "live-indicator"
  }, [_c("span", {
    staticClass: "live-dot"
  }), _vm._v(" "), _c("span", {
    staticClass: "live-text"
  }, [_vm._v("LIVE")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "vehicle-cabin"
  }, [_c("div", {
    staticClass: "cabin-window"
  }), _vm._v(" "), _c("div", {
    staticClass: "cabin-light"
  })]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "vehicle-lights"
  }, [_c("div", {
    staticClass: "light headlight"
  }), _vm._v(" "), _c("div", {
    staticClass: "light taillight"
  })]);
}];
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
___CSS_LOADER_EXPORT___.push([module.id, "\n.transit-dashboard[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);\r\n    min-height: 100vh;\r\n    overflow: hidden;\n}\r\n\r\n/* Loading State */\n.loading-overlay[data-v-4cc49487] {\r\n    position: fixed;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: rgba(15, 32, 39, 0.95);\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    z-index: 9999;\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\n}\n.spinner-container[data-v-4cc49487] {\r\n    text-align: center;\n}\n.spinner-primary[data-v-4cc49487] {\r\n    width: 60px;\r\n    height: 60px;\r\n    border-width: 4px;\n}\n.loading-text[data-v-4cc49487] {\r\n    color: white;\r\n    margin-top: 1rem;\r\n    font-size: 1rem;\r\n    letter-spacing: 1px;\r\n    animation: pulse-4cc49487 2s infinite;\n}\r\n\r\n/* Dashboard Container */\n.dashboard-container[data-v-4cc49487] {\r\n    min-height: 100vh;\r\n    display: flex;\r\n    flex-direction: column;\r\n    padding: 1.5rem;\r\n    background: rgba(15, 32, 39, 0.95);\r\n    -webkit-backdrop-filter: blur(20px);\r\n            backdrop-filter: blur(20px);\n}\r\n\r\n/* Header */\n.dashboard-header[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 15px;\r\n    padding: 1.5rem;\r\n    margin-bottom: 1.5rem;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);\r\n    animation: slideDown-4cc49487 0.8s ease;\r\n    z-index: 100;\r\n    position: relative;\n}\n.header-left[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 2rem;\n}\n.logo-container[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\n}\n.logo-link[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.75rem;\r\n    text-decoration: none;\r\n    transition: transform 0.3s ease;\n}\n.logo-link[data-v-4cc49487]:hover {\r\n    transform: translateY(-2px);\n}\n.company-logo[data-v-4cc49487] {\r\n    width: 50px;\r\n    height: 50px;\r\n    border-radius: 10px;\r\n    border: 2px solid rgba(52, 152, 219, 0.3);\r\n    box-shadow: 0 0 20px rgba(52, 152, 219, 0.2);\r\n    transition: all 0.3s ease;\n}\n.company-logo[data-v-4cc49487]:hover {\r\n    transform: scale(1.05);\r\n    box-shadow: 0 0 30px rgba(52, 152, 219, 0.4);\n}\n.company-name[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 1.1rem;\r\n    font-weight: 600;\r\n    opacity: 0.9;\n}\n.journey-info-header[data-v-4cc49487] {\r\n    flex: 1;\n}\n.journey-badge[data-v-4cc49487] {\r\n    display: inline-flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    background: rgba(52, 152, 219, 0.2);\r\n    padding: 0.5rem 1rem;\r\n    border-radius: 25px;\r\n    margin-bottom: 0.75rem;\r\n    animation: float-4cc49487 3s ease-in-out infinite;\n}\n.journey-icon-sm[data-v-4cc49487] {\r\n    color: #3498db;\r\n    font-size: 1rem;\n}\n.journey-id[data-v-4cc49487] {\r\n    color: white;\r\n    font-weight: 600;\r\n    font-size: 0.9rem;\n}\n.journey-title[data-v-4cc49487] {\r\n    font-size: 2.5rem;\r\n    font-weight: 800;\r\n    color: transparent;\r\n    background: linear-gradient(45deg, #3498db, #2ecc71, #3498db);\r\n    -webkit-background-clip: text;\r\n    background-clip: text;\r\n    margin: 0 0 0.5rem 0;\r\n    text-shadow: 0 2px 20px rgba(52, 152, 219, 0.3);\r\n    letter-spacing: 0.5px;\n}\n.journey-meta[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1rem;\n}\n.meta-item[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    color: rgba(255, 255, 255, 0.8);\r\n    font-size: 0.9rem;\n}\n.meta-divider[data-v-4cc49487] {\r\n    color: rgba(255, 255, 255, 0.3);\n}\r\n\r\n/* Header Right */\n.header-right[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\n}\n.control-panel[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 1rem;\n}\n.live-status[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1rem;\n}\n.live-indicator[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    background: rgba(231, 76, 60, 0.2);\r\n    padding: 0.4rem 0.8rem;\r\n    border-radius: 20px;\n}\n.live-dot[data-v-4cc49487] {\r\n    width: 8px;\r\n    height: 8px;\r\n    background: #e74c3c;\r\n    border-radius: 50%;\r\n    animation: livePulse-4cc49487 1.5s infinite;\n}\n.live-text[data-v-4cc49487] {\r\n    color: #e74c3c;\r\n    font-weight: 600;\r\n    font-size: 0.8rem;\n}\n.current-time[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.1);\r\n    padding: 0.4rem 0.8rem;\r\n    border-radius: 20px;\r\n    color: white;\r\n    font-weight: 600;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    animation: timeGlow-4cc49487 2s ease-in-out infinite alternate;\n}\n.header-actions[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.75rem;\n}\n.action-btn[data-v-4cc49487] {\r\n    width: 40px;\r\n    height: 40px;\r\n    border-radius: 50%;\r\n    border: none;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    color: white;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    font-size: 1.2rem;\n}\n.action-btn[data-v-4cc49487]:hover {\r\n    background: rgba(255, 255, 255, 0.2);\r\n    transform: scale(1.1) rotate(10deg);\n}\n.status-badge[data-v-4cc49487] {\r\n    padding: 0.5rem 1rem;\r\n    border-radius: 20px;\r\n    font-weight: 600;\r\n    font-size: 0.9rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    animation: badgePulse-4cc49487 2s infinite;\n}\n.status-pending[data-v-4cc49487] { background: rgba(243, 156, 18, 0.2); color: #f39c12;\n}\n.status-departured[data-v-4cc49487] { background: rgba(52, 152, 219, 0.2); color: #3498db;\n}\n.status-arrived[data-v-4cc49487] { background: rgba(46, 204, 113, 0.2); color: #2ecc71;\n}\n.status-delayed[data-v-4cc49487] { background: rgba(231, 76, 60, 0.2); color: #e74c3c;\n}\n.status-cancelled[data-v-4cc49487] { background: rgba(149, 165, 166, 0.2); color: #95a5a6;\n}\r\n\r\n/* Main Content */\n.dashboard-content[data-v-4cc49487] {\r\n    flex: 1;\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 1.5rem;\n}\r\n\r\n/* Journey Visualization */\n.journey-visualization[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.03);\r\n    border-radius: 15px;\r\n    padding: 2rem;\r\n    border: 1px solid rgba(255, 255, 255, 0.05);\r\n    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);\r\n    position: relative;\r\n    overflow: hidden;\r\n    animation: fadeIn-4cc49487 1s ease;\n}\n.visualization-background[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    z-index: 1;\r\n    overflow: hidden;\n}\n.bg-layer[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: radial-gradient(circle at 50% 50%, transparent 30%, rgba(0,0,0,0.1) 100%);\n}\n.bg-layer-1[data-v-4cc49487] {\r\n    animation: bgFloat-4cc49487 20s ease-in-out infinite;\n}\n.bg-layer-2[data-v-4cc49487] {\r\n    animation: bgFloat-4cc49487 25s ease-in-out infinite reverse;\n}\n.bg-layer-3[data-v-4cc49487] {\r\n    animation: bgFloat-4cc49487 30s ease-in-out infinite;\n}\n.particles-container[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\n}\n.particle[data-v-4cc49487] {\r\n    position: absolute;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 50%;\r\n    animation: particleFloat-4cc49487 linear infinite;\n}\r\n\r\n/* Progress Track */\n.progress-track-container[data-v-4cc49487] {\r\n    position: relative;\r\n    z-index: 2;\r\n    padding: 2rem 0;\n}\n.progress-track-3d[data-v-4cc49487] {\r\n    position: relative;\r\n    height: 120px;\r\n    margin: 0 auto;\r\n    max-width: 90%;\n}\n.track-background[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 0;\r\n    right: 0;\r\n    height: 8px;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 4px;\r\n    transform: translateY(-50%);\r\n    box-shadow: inset 0 2px 10px rgba(0,0,0,0.3);\n}\n.track-glow[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 0;\r\n    right: 0;\r\n    height: 20px;\r\n    background: radial-gradient(ellipse at center, rgba(52,152,219,0.1) 0%, transparent 70%);\r\n    transform: translateY(-50%);\r\n    filter: blur(10px);\n}\n.track-progress[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 0;\r\n    height: 8px;\r\n    background: linear-gradient(90deg, #3498db, #2ecc71, #3498db);\r\n    background-size: 200% 100%;\r\n    border-radius: 4px;\r\n    transform: translateY(-50%);\r\n    z-index: 3;\r\n    transition: width 0.5s ease;\r\n    box-shadow: 0 0 20px rgba(52, 152, 219, 0.5);\r\n    animation: progressShine-4cc49487 2s linear infinite;\n}\n.progress-glow[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    width: 30px;\r\n    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);\r\n    filter: blur(5px);\r\n    animation: glowMove-4cc49487 2s linear infinite;\n}\n.progress-shine[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);\r\n    animation: shineMove-4cc49487 3s linear infinite;\n}\r\n\r\n/* Vehicle */\n.vehicle-container[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    transform: translate(-50%, -50%);\r\n    z-index: 5;\r\n    transition: left 0.8s cubic-bezier(0.4, 0, 0.2, 1);\r\n    animation: vehicleFloat-4cc49487 3s ease-in-out infinite;\n}\n.vehicle-3d[data-v-4cc49487] {\r\n    position: relative;\r\n    width: 150px;\r\n    height: 80px;\n}\n.vehicle-body[data-v-4cc49487] {\r\n    width: 140px;\r\n    height: 50px;\r\n    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);\r\n    border-radius: 10px 10px 5px 5px;\r\n    position: relative;\r\n    transform: perspective(200px) rotateY(-5deg);\r\n    box-shadow: 0 10px 30px rgba(231, 76, 60, 0.3);\n}\n.vehicle-cabin[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: -20px;\r\n    left: 15px;\r\n    width: 60px;\r\n    height: 30px;\r\n    background: rgba(255, 255, 255, 0.9);\r\n    border-radius: 5px;\r\n    box-shadow: 0 3px 10px rgba(0,0,0,0.2);\n}\n.cabin-window[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 5px;\r\n    left: 5px;\r\n    right: 5px;\r\n    height: 15px;\r\n    background: rgba(52, 152, 219, 0.8);\r\n    border-radius: 3px;\n}\n.cabin-light[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: -5px;\r\n    left: 10px;\r\n    width: 10px;\r\n    height: 10px;\r\n    background: #f1c40f;\r\n    border-radius: 50%;\r\n    animation: lightBlink-4cc49487 1s infinite alternate;\n}\n.vehicle-wheels[data-v-4cc49487] {\r\n    position: absolute;\r\n    bottom: -10px;\r\n    left: 15px;\r\n    right: 15px;\r\n    display: flex;\r\n    justify-content: space-between;\n}\n.wheel[data-v-4cc49487] {\r\n    width: 25px;\r\n    height: 25px;\r\n    background: #2c3e50;\r\n    border-radius: 50%;\r\n    border: 3px solid #000;\r\n    box-shadow: 0 3px 10px rgba(0,0,0,0.3);\r\n    transition: transform 0.1s linear;\n}\n.vehicle-lights[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 10px;\r\n    left: 0;\r\n    right: 0;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    padding: 0 10px;\n}\n.light[data-v-4cc49487] {\r\n    width: 12px;\r\n    height: 12px;\r\n    border-radius: 50%;\n}\n.headlight[data-v-4cc49487] {\r\n    background: #f1c40f;\r\n    box-shadow: 0 0 20px #f1c40f;\r\n    animation: headlightPulse-4cc49487 1s infinite alternate;\n}\n.taillight[data-v-4cc49487] {\r\n    background: #e74c3c;\r\n    box-shadow: 0 0 20px #e74c3c;\n}\n.vehicle-exhaust[data-v-4cc49487] {\r\n    position: absolute;\r\n    right: -20px;\r\n    top: 50%;\r\n    transform: translateY(-50%);\r\n    width: 20px;\r\n    height: 10px;\r\n    background: linear-gradient(90deg, #95a5a6, transparent);\r\n    border-radius: 5px;\r\n    animation: exhaustPuff-4cc49487 0.5s infinite;\n}\n.vehicle-shadow[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 100%;\r\n    left: 50%;\r\n    transform: translateX(-50%) perspective(100px) rotateX(75deg);\r\n    width: 100px;\r\n    height: 20px;\r\n    background: rgba(0, 0, 0, 0.4);\r\n    border-radius: 50%;\r\n    filter: blur(10px);\n}\n.vehicle-trail[data-v-4cc49487] {\r\n    position: absolute;\r\n    left: -30px;\r\n    top: 50%;\r\n    transform: translateY(-50%);\r\n    width: 30px;\r\n    height: 3px;\r\n    background: linear-gradient(90deg, rgba(52,152,219,0.3), transparent);\r\n    border-radius: 2px;\r\n    animation: trailStretch-4cc49487 0.5s linear infinite;\n}\r\n\r\n/* Stations */\n.stations-container[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    z-index: 4;\n}\n.station-marker[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    transform: translate(-50%, -50%);\r\n    cursor: pointer;\r\n    z-index: 10;\r\n    transition: all 0.3s ease;\n}\n.station-marker[data-v-4cc49487]:hover {\r\n    transform: translate(-50%, -50%) scale(1.1);\n}\n.station-pin[data-v-4cc49487] {\r\n    position: relative;\r\n    width: 50px;\r\n    height: 50px;\n}\n.pin-outer[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 50%;\r\n    animation: pinPulse-4cc49487 2s infinite;\n}\n.pin-inner[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 50%;\r\n    transform: translate(-50%, -50%);\r\n    width: 30px;\r\n    height: 30px;\r\n    background: white;\r\n    border-radius: 50%;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    box-shadow: 0 5px 15px rgba(0,0,0,0.3);\r\n    transition: all 0.3s ease;\n}\n.station-marker.passed .pin-inner[data-v-4cc49487] {\r\n    background: #2ecc71;\r\n    transform: translate(-50%, -50%) scale(0.9);\n}\n.station-marker.current .pin-inner[data-v-4cc49487] {\r\n    background: #3498db;\r\n    transform: translate(-50%, -50%) scale(1.2);\r\n    animation: currentPinPulse-4cc49487 1.5s infinite;\n}\n.station-marker.upcoming .pin-inner[data-v-4cc49487] {\r\n    background: #95a5a6;\r\n    transform: translate(-50%, -50%) scale(0.8);\n}\n.pin-inner i[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 1rem;\n}\n.pin-pulse[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 50%;\r\n    left: 50%;\r\n    transform: translate(-50%, -50%);\r\n    width: 60px;\r\n    height: 60px;\r\n    border-radius: 50%;\r\n    background: rgba(52, 152, 219, 0.3);\r\n    animation: pulseRing-4cc49487 2s infinite;\n}\n.station-info-card[data-v-4cc49487] {\r\n    position: absolute;\r\n    bottom: 60px;\r\n    left: 50%;\r\n    transform: translateX(-50%) scale(0.95);\r\n    width: 250px;\r\n    background: rgba(15, 32, 39, 0.98);\r\n    -webkit-backdrop-filter: blur(20px);\r\n            backdrop-filter: blur(20px);\r\n    border-radius: 12px;\r\n    padding: 1.2rem;\r\n    box-shadow: 0 15px 35px rgba(0,0,0,0.5);\r\n    opacity: 0;\r\n    visibility: hidden;\r\n    transition: all 0.3s ease;\r\n    z-index: 10000;\r\n    border: 1px solid rgba(52, 152, 219, 0.3);\n}\n.station-info-card.active[data-v-4cc49487] {\r\n    opacity: 1;\r\n    visibility: visible;\r\n    transform: translateX(-50%) scale(1);\n}\n.info-header[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-bottom: 0.75rem;\r\n    padding-bottom: 0.5rem;\r\n    border-bottom: 1px solid rgba(255, 255, 255, 0.1);\n}\n.station-name[data-v-4cc49487] {\r\n    margin: 0;\r\n    font-size: 1rem;\r\n    font-weight: 600;\r\n    color: white;\n}\n.station-order[data-v-4cc49487] {\r\n    background: #3498db;\r\n    color: white;\r\n    padding: 0.25rem 0.5rem;\r\n    border-radius: 12px;\r\n    font-size: 0.8rem;\r\n    font-weight: 600;\n}\n.info-body[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 0.5rem;\n}\n.info-row[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    font-size: 0.9rem;\n}\n.info-row .label[data-v-4cc49487] {\r\n    color: rgba(255, 255, 255, 0.7);\n}\n.info-row .value[data-v-4cc49487] {\r\n    color: white;\r\n    font-weight: 600;\n}\n.status-passed[data-v-4cc49487] { color: #27ae60;\n}\n.status-current[data-v-4cc49487] { \r\n    color: #3498db; \r\n    animation: textPulse-4cc49487 1.5s infinite;\n}\n.status-upcoming[data-v-4cc49487] { color: #95a5a6;\n}\r\n\r\n/* Station Name Markers */\n.station-name-markers[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 70%;\r\n    left: 0;\r\n    right: 0;\r\n    z-index: 5;\n}\n.station-name-marker[data-v-4cc49487] {\r\n    position: absolute;\r\n    transform: translateX(-50%);\n}\n.station-name-marker .marker-line[data-v-4cc49487] {\r\n    display: block;\r\n    width: 1px;\r\n    height: 12px;\r\n    background: rgba(255, 255, 255, 0.3);\r\n    margin: 0 auto;\n}\n.station-name-marker .marker-text[data-v-4cc49487] {\r\n    display: block;\r\n    margin-top: 5px;\r\n    color: rgba(255, 255, 255, 0.6);\r\n    font-size: 0.75rem;\r\n    white-space: nowrap;\r\n    font-weight: 500;\r\n    max-width: 80px;\r\n    overflow: hidden;\r\n    text-overflow: ellipsis;\n}\r\n\r\n/* No Data State */\n.no-data-state[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    min-height: 80vh;\r\n    padding: 2rem;\n}\n.empty-state[data-v-4cc49487] {\r\n    text-align: center;\r\n    max-width: 400px;\r\n    padding: 3rem;\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 20px;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    animation: fadeIn-4cc49487 1s ease;\n}\n.empty-icon[data-v-4cc49487] {\r\n    font-size: 4rem;\r\n    color: rgba(255, 255, 255, 0.2);\r\n    margin-bottom: 1.5rem;\r\n    animation: float-4cc49487 3s ease-in-out infinite;\n}\n.empty-state h3[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 1.5rem;\r\n    margin-bottom: 0.5rem;\n}\n.empty-state p[data-v-4cc49487] {\r\n    color: rgba(255, 255, 255, 0.7);\r\n    margin-bottom: 1.5rem;\n}\r\n\r\n/* Animations */\n@keyframes slideDown-4cc49487 {\nfrom {\r\n        opacity: 0;\r\n        transform: translateY(-30px);\n}\nto {\r\n        opacity: 1;\r\n        transform: translateY(0);\n}\n}\n@keyframes fadeIn-4cc49487 {\nfrom {\r\n        opacity: 0;\n}\nto {\r\n        opacity: 1;\n}\n}\n@keyframes float-4cc49487 {\n0%, 100% {\r\n        transform: translateY(0);\n}\n50% {\r\n        transform: translateY(-10px);\n}\n}\n@keyframes pulse-4cc49487 {\n0%, 100% {\r\n        opacity: 1;\n}\n50% {\r\n        opacity: 0.5;\n}\n}\n@keyframes animated-gradient-4cc49487 {\n0% {\r\n        background-position: 0% 50%;\n}\n50% {\r\n        background-position: 100% 50%;\n}\n100% {\r\n        background-position: 0% 50%;\n}\n}\n@keyframes livePulse-4cc49487 {\n0%, 100% {\r\n        opacity: 1;\r\n        transform: scale(1);\n}\n50% {\r\n        opacity: 0.5;\r\n        transform: scale(1.2);\n}\n}\n@keyframes timeGlow-4cc49487 {\nfrom {\r\n        box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);\n}\nto {\r\n        box-shadow: 0 0 20px rgba(52, 152, 219, 0.8);\n}\n}\n@keyframes badgePulse-4cc49487 {\n0%, 100% {\r\n        opacity: 1;\r\n        transform: scale(1);\n}\n50% {\r\n        opacity: 0.7;\r\n        transform: scale(1.05);\n}\n}\n@keyframes bgFloat-4cc49487 {\n0%, 100% {\r\n        transform: translate(0, 0) scale(1);\n}\n33% {\r\n        transform: translate(10px, -5px) scale(1.02);\n}\n66% {\r\n        transform: translate(-5px, 10px) scale(0.98);\n}\n}\n@keyframes particleFloat-4cc49487 {\nfrom {\r\n        transform: translateY(100vh);\n}\nto {\r\n        transform: translateY(-100px);\n}\n}\n@keyframes progressShine-4cc49487 {\n0% {\r\n        background-position: 200% 0;\n}\n100% {\r\n        background-position: -200% 0;\n}\n}\n@keyframes glowMove-4cc49487 {\n0% {\r\n        transform: translateX(-100%);\n}\n100% {\r\n        transform: translateX(100%);\n}\n}\n@keyframes shineMove-4cc49487 {\n0% {\r\n        transform: translateX(-100%);\n}\n100% {\r\n        transform: translateX(100%);\n}\n}\n@keyframes vehicleFloat-4cc49487 {\n0%, 100% {\r\n        transform: translate(-50%, calc(-50% - 5px));\n}\n50% {\r\n        transform: translate(-50%, calc(-50% + 5px));\n}\n}\n@keyframes lightBlink-4cc49487 {\nfrom {\r\n        opacity: 0.3;\n}\nto {\r\n        opacity: 1;\n}\n}\n@keyframes headlightPulse-4cc49487 {\nfrom {\r\n        box-shadow: 0 0 10px #f1c40f;\n}\nto {\r\n        box-shadow: 0 0 30px #f1c40f;\n}\n}\n@keyframes exhaustPuff-4cc49487 {\n0% {\r\n        opacity: 0;\r\n        transform: translateY(-50%) scale(0.5);\n}\n50% {\r\n        opacity: 1;\r\n        transform: translateY(-50%) scale(1);\n}\n100% {\r\n        opacity: 0;\r\n        transform: translateY(-50%) scale(1.5);\n}\n}\n@keyframes trailStretch-4cc49487 {\nfrom {\r\n        width: 0;\r\n        opacity: 1;\n}\nto {\r\n        width: 30px;\r\n        opacity: 0;\n}\n}\n@keyframes pinPulse-4cc49487 {\n0%, 100% {\r\n        transform: scale(1);\r\n        opacity: 0.5;\n}\n50% {\r\n        transform: scale(1.2);\r\n        opacity: 0.2;\n}\n}\n@keyframes currentPinPulse-4cc49487 {\n0%, 100% {\r\n        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0.4);\n}\n70% {\r\n        box-shadow: 0 0 0 15px rgba(52, 152, 219, 0);\n}\n100% {\r\n        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0);\n}\n}\n@keyframes pulseRing-4cc49487 {\n0% {\r\n        transform: translate(-50%, -50%) scale(0.8);\r\n        opacity: 0.5;\n}\n100% {\r\n        transform: translate(-50%, -50%) scale(1.5);\r\n        opacity: 0;\n}\n}\n@keyframes textPulse-4cc49487 {\n0%, 100% {\r\n        opacity: 1;\n}\n50% {\r\n        opacity: 0.5;\n}\n}\r\n\r\n/* Animated Gradient Text */\n.animated-gradient[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #3498db, #2ecc71, #3498db, #e74c3c, #9b59b6);\r\n    background-size: 400% 400%;\r\n    -webkit-background-clip: text;\r\n    background-clip: text;\r\n    animation: animated-gradient-4cc49487 8s ease infinite;\n}\r\n\r\n/* Custom Scrollbar */\n[data-v-4cc49487]::-webkit-scrollbar {\r\n    width: 8px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-track {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 4px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-thumb {\r\n    background: rgba(52, 152, 219, 0.5);\r\n    border-radius: 4px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-thumb:hover {\r\n    background: rgba(52, 152, 219, 0.8);\n}\r\n\r\n/* Responsive Design */\n@media (max-width: 992px) {\n.dashboard-header[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        gap: 1.5rem;\r\n        text-align: center;\n}\n.header-left[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        gap: 1rem;\n}\n.journey-title[data-v-4cc49487] {\r\n        font-size: 2rem;\n}\n.progress-track-3d[data-v-4cc49487] {\r\n        max-width: 95%;\n}\n.vehicle-3d[data-v-4cc49487] {\r\n        transform: scale(0.9);\n}\n}\n@media (max-width: 768px) {\n.dashboard-container[data-v-4cc49487] {\r\n        padding: 1rem;\n}\n.journey-visualization[data-v-4cc49487] {\r\n        padding: 1rem;\n}\n.progress-track-3d[data-v-4cc49487] {\r\n        height: 100px;\n}\n.vehicle-3d[data-v-4cc49487] {\r\n        transform: scale(0.8);\n}\n.station-pin[data-v-4cc49487] {\r\n        width: 40px;\r\n        height: 40px;\n}\n.pin-inner[data-v-4cc49487] {\r\n        width: 25px;\r\n        height: 25px;\n}\n.station-info-card[data-v-4cc49487] {\r\n        width: 200px;\r\n        font-size: 0.9rem;\n}\n}\n@media (max-width: 576px) {\n.journey-title[data-v-4cc49487] {\r\n        font-size: 1.5rem;\n}\n.header-actions[data-v-4cc49487] {\r\n        flex-wrap: wrap;\r\n        justify-content: center;\n}\n.progress-track-3d[data-v-4cc49487] {\r\n        height: 80px;\n}\n.vehicle-3d[data-v-4cc49487] {\r\n        transform: scale(0.7);\n}\n.station-info-card[data-v-4cc49487] {\r\n        width: 180px;\r\n        padding: 1rem;\n}\n.station-name-markers .marker-text[data-v-4cc49487] {\r\n        max-width: 60px;\r\n        font-size: 0.7rem;\n}\n}\r\n", ""]);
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