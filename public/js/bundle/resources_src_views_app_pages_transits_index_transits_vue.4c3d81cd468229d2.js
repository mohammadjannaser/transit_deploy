"use strict";
(self["webpackChunk"] = self["webpackChunk"] || []).push([["resources_src_views_app_pages_transits_index_transits_vue"],{

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js":
/*!***************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js ***!
  \***************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _localeConfigs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../localeConfigs */ "./resources/src/views/app/pages/localeConfigs.js");
/* harmony import */ var _store_constants_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./../../../../store/constants.js */ "./resources/src/store/constants.js");
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  props: {
    transit: {
      type: Object,
      required: true
    },
    // incoming model
    editmode: {
      type: Boolean,
      required: true
    },
    stations: {
      type: Array,
      required: true
    }
  },
  data: function data() {
    return {
      SubmitProcessing: false,
      localeConfigs: _localeConfigs__WEBPACK_IMPORTED_MODULE_0__.localeConfigs,
      styles: _localeConfigs__WEBPACK_IMPORTED_MODULE_0__.styles,
      // Local, editable clone of the prop
      form: {
        transit_id: "",
        date_time: new Date().toISOString().slice(0, 10),
        station_id: null,
        status: "pending",
        description: null
      }
    };
  },
  watch: {
    transit: {
      immediate: true,
      handler: function handler(newTransit) {
        if (newTransit) {
          console.log("Initializing form with JourneyLog:", newTransit);
          this.form.transit_id = newTransit.id;
        }
      }
    }
  },
  mounted: function mounted() {
    if (this.transit) {
      this.form.transit_id = this.transit.id;
    }
    console.log("Create JourneyLog Model:", this.transit);
  },
  computed: _objectSpread(_objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapGetters)("transits", ["isLoading", "serverParams"])), (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapGetters)(["currentUserPermissions", "currentUser", "dateFormat", "setting"])), {}, {
    CONSTANTS: function CONSTANTS() {
      return _store_constants_js__WEBPACK_IMPORTED_MODULE_1__;
    }
  }),
  methods: {
    onSubmit: function onSubmit(validate) {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var ok, payload;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.next = 2;
              return validate();
            case 2:
              ok = _context.sent;
              if (ok) {
                _context.next = 5;
                break;
              }
              return _context.abrupt("return");
            case 5:
              try {
                _this.SubmitProcessing = true;
                payload = _this.form;
                if (_this.editmode) {
                  _this.$emit("submit", {
                    journeyLog: payload,
                    editmode: true
                  });
                } else {
                  _this.$emit("submit", {
                    journeyLog: payload,
                    editmode: false
                  });
                }
                _this.$bvModal.hide("CreateJourneyLogModel");
              } catch (error) {
                console.error("Error during submission:", error);
              } finally {
                _this.SubmitProcessing = false;
              }
            case 6:
            case "end":
              return _context.stop();
          }
        }, _callee);
      }))();
    },
    getValidationState: function getValidationState(_ref) {
      var dirty = _ref.dirty,
        validated = _ref.validated,
        _ref$valid = _ref.valid,
        valid = _ref$valid === void 0 ? null : _ref$valid;
      return dirty || validated ? valid : null;
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js":
/*!***********************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js ***!
  \***********************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _localeConfigs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../localeConfigs */ "./resources/src/views/app/pages/localeConfigs.js");
/* harmony import */ var _store_constants_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./../../../../store/constants.js */ "./resources/src/store/constants.js");
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  props: {
    transit: {
      type: Object,
      required: true
    },
    // incoming model
    editmode: {
      type: Boolean,
      required: true
    }
  },
  data: function data() {
    return {
      SubmitProcessing: false,
      localeConfigs: _localeConfigs__WEBPACK_IMPORTED_MODULE_0__.localeConfigs,
      styles: _localeConfigs__WEBPACK_IMPORTED_MODULE_0__.styles,
      // Local, editable clone of the prop
      form: {
        estimated_arrival_date: "",
        start_date: new Date().toISOString().slice(0, 10),
        arrival_date: null,
        importer: null,
        exporter: null,
        quantity: 1,
        description: null,
        serial_number: null,
        track_number: null,
        invoice_number: null,
        status: "pending"
      }
    };
  },
  watch: {
    transit: {
      immediate: true,
      handler: function handler(newTransit) {
        if (newTransit) {
          console.log("Initializing form with cargo:", newTransit);
          this.form = _objectSpread({}, newTransit);
        }
      }
    }
  },
  mounted: function mounted() {
    if (this.transit) {
      this.form = this.transit;
    }
    console.log("Create Transit Model:", this.transit);
  },
  computed: _objectSpread(_objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapGetters)("transits", ["transits", "isLoading", "serverParams"])), (0,vuex__WEBPACK_IMPORTED_MODULE_2__.mapGetters)(["currentUserPermissions", "currentUser", "dateFormat", "setting"])), {}, {
    CONSTANTS: function CONSTANTS() {
      return _store_constants_js__WEBPACK_IMPORTED_MODULE_1__;
    }
  }),
  methods: {
    onSubmit: function onSubmit(validate) {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var ok, payload;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.next = 2;
              return validate();
            case 2:
              ok = _context.sent;
              if (ok) {
                _context.next = 5;
                break;
              }
              return _context.abrupt("return");
            case 5:
              try {
                _this.SubmitProcessing = true;
                payload = _this.form;
                if (_this.editmode) {
                  _this.$emit("submit", {
                    transit: payload,
                    editmode: true
                  });
                } else {
                  _this.$emit("submit", {
                    transit: payload,
                    editmode: false
                  });
                }
                _this.$bvModal.hide("CreateTransitModel");
              } catch (error) {
                console.error("Error during submission:", error);
              } finally {
                _this.SubmitProcessing = false;
              }
            case 6:
            case "end":
              return _context.stop();
          }
        }, _callee);
      }))();
    },
    getValidationState: function getValidationState(_ref) {
      var dirty = _ref.dirty,
        validated = _ref.validated,
        _ref$valid = _ref.valid,
        valid = _ref$valid === void 0 ? null : _ref$valid;
      return dirty || validated ? valid : null;
    },
    onSupplierSelected: function onSupplierSelected(value) {
      // Fire an event if the parent needs to react to selection
      this.$emit("supplier-selected", value);
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js":
/*!***********************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js ***!
  \***********************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
/* harmony import */ var _create_transit_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./create_transit.vue */ "./resources/src/views/app/pages/transits/create_transit.vue");
/* harmony import */ var _create_journey_log_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./create_journey_log.vue */ "./resources/src/views/app/pages/transits/create_journey_log.vue");
/* harmony import */ var _store_constants_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./../../../../store/constants.js */ "./resources/src/store/constants.js");
/* harmony import */ var _show_journey_logs_vue__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./show_journey_logs.vue */ "./resources/src/views/app/pages/transits/show_journey_logs.vue");
/* harmony import */ var _print_transit_vue__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./print_transit.vue */ "./resources/src/views/app/pages/transits/print_transit.vue");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }




 // Add this import


/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  metaInfo: {
    title: "Transits List"
  },
  components: {
    CreateTransit: _create_transit_vue__WEBPACK_IMPORTED_MODULE_0__["default"],
    CreateJourneyLog: _create_journey_log_vue__WEBPACK_IMPORTED_MODULE_1__["default"],
    ShowJourneyLogs: _show_journey_logs_vue__WEBPACK_IMPORTED_MODULE_3__["default"],
    PrintTransit: _print_transit_vue__WEBPACK_IMPORTED_MODULE_4__["default"]
  },
  data: function data() {
    return {
      columns: [{
        label: this.$t("start_date"),
        field: "start_date_display"
      }, {
        label: this.$t("exporter"),
        field: "exporter"
      }, {
        label: this.$t("importer"),
        field: "importer"
      }, {
        label: this.$t("serial_number"),
        field: "serial_number"
      }, {
        label: this.$t("track_number"),
        field: "track_number"
      }, {
        label: this.$t("Status"),
        field: "status"
      }, {
        label: this.$t("arrival_date"),
        field: "arrival_date_display"
      }, {
        label: this.$t("Action"),
        field: "actions",
        width: "100px"
      }],
      // Add this data property
      printModalVisible: false,
      transitToPrint: null,
      journeyLogsToPrint: [],
      editmode: false,
      transit: null,
      journeyLog: null,
      selectedTransit: null,
      selectedJourneyLog: null,
      journeyLogEditMode: false,
      filter: {
        start_date: '',
        arrival_date: '',
        status: ''
      },
      selectedIds: []
    };
  },
  computed: _objectSpread(_objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_5__.mapGetters)("transits", ["transits", "stations", "isLoading", "serverParams", "total_items", "total_completed", "total_pending"])), (0,vuex__WEBPACK_IMPORTED_MODULE_5__.mapGetters)(["currentUserPermissions", "currentUser", "dateFormat", "setting"])), {}, {
    CONSTANTS: function CONSTANTS() {
      return _store_constants_js__WEBPACK_IMPORTED_MODULE_2__;
    }
  }),
  methods: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_5__.mapActions)("transits", ["fetchJourneyLog", "addJourneyLog", "editJourneyLog", "deleteJourneyLog", "fetchTransits", "addTransit", "editTransit", "deleteTransit", "setTransit", "clearJourneyLog", "updateServerParams", "deleteTransitBySelection", "fetchJourneyLogsForTransit"])), {}, {
    selectionChanged: function selectionChanged(_ref) {
      var _this = this;
      var selectedRows = _ref.selectedRows;
      this.selectedIds = [];
      selectedRows.forEach(function (row, index) {
        _this.selectedIds.push(row.id);
      });
    },
    // Add this method
    printTransit: function printTransit(transit) {
      var _this2 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var response;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.prev = 0;
              _this2.isLoading = true;
              _this2.transitToPrint = _objectSpread({}, transit);

              // Fetch journey logs for this transit
              _context.next = 5;
              return _this2.fetchJourneyLogsForTransit(transit.id);
            case 5:
              response = _context.sent;
              console.log("Journey Logs Response:", response);
              _this2.journeyLogsToPrint = response.data.journey_logs || [];
              _this2.transitToPrint = response.data.transit;

              // Show print modal
              _this2.$bvModal.show("PrintTransitModal");
              _context.next = 16;
              break;
            case 12:
              _context.prev = 12;
              _context.t0 = _context["catch"](0);
              console.error("Error fetching journey logs:", _context.t0);
              _this2.makeToast("danger", _this2.$t("Failed_to_load_journey_logs"), _this2.$t("Error"));
            case 16:
              _context.prev = 16;
              _this2.isLoading = false;
              return _context.finish(16);
            case 19:
            case "end":
              return _context.stop();
          }
        }, _callee, null, [[0, 12, 16, 19]]);
      }))();
    },
    Reset_Filter: function Reset_Filter() {
      // Reset all filters to their default values
      this.serverParams.columnFilters = {
        start_date: null,
        arrival_date: null,
        status: null
      };

      // Fetch transits with the reset filters
      this.fetchTransits();
    },
    createTransit: function createTransit() {
      this.editmode = false;
      this.$bvModal.show("CreateTransitModel");
    },
    createJourneyLog: function createJourneyLog(updatedTransit) {
      this.editmode = false;
      this.transit = _objectSpread({}, updatedTransit);
      this.$bvModal.show("CreateJourneyLogModel");
    },
    // Update the showJourneyLog method
    showJourneyLog: function showJourneyLog(updatedTransit) {
      var _this3 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee2() {
        return _regeneratorRuntime().wrap(function _callee2$(_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              _this3.transit = _objectSpread({}, updatedTransit);

              // IMPORTANT: set active transit in Vuex
              _context2.next = 3;
              return _this3.setTransit(_this3.transit);
            case 3:
              _context2.next = 5;
              return _this3.clearJourneyLog();
            case 5:
              // Open modal AFTER transit is set
              _this3.$bvModal.show("ShowJourneyLogsModel");
            case 6:
            case "end":
              return _context2.stop();
          }
        }, _callee2);
      }))();
    },
    Update_Transit: function Update_Transit(updatedTransit) {
      this.editmode = true;
      this.transit = _objectSpread({}, updatedTransit);
      console.log("Passing transit to CreateTransit:", this.transit);
      this.$bvModal.show("CreateTransitModel");
    },
    handleTransitSubmit: function handleTransitSubmit(_ref2) {
      var _this4 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee3() {
        var transit, editmode;
        return _regeneratorRuntime().wrap(function _callee3$(_context3) {
          while (1) switch (_context3.prev = _context3.next) {
            case 0:
              transit = _ref2.transit, editmode = _ref2.editmode;
              _context3.prev = 1;
              if (!editmode) {
                _context3.next = 8;
                break;
              }
              _context3.next = 5;
              return _this4.editTransit(transit);
            case 5:
              _this4.makeToast("success", _this4.$t("Transit Updated Successfully"), _this4.$t("Success"));
              _context3.next = 12;
              break;
            case 8:
              _context3.next = 10;
              return _this4.addTransit(transit);
            case 10:
              _this4.makeToast("success", _this4.$t("Transit Added Successfully"), _this4.$t("Success"));
              _this4.transit = {
                'status': 'pending',
                'start_date': new Date().toISOString().slice(0, 10)
              };
            case 12:
              _this4.$bvModal.hide("CreateTransitModel");
              _context3.next = 19;
              break;
            case 15:
              _context3.prev = 15;
              _context3.t0 = _context3["catch"](1);
              console.error("Error handling transit submission:", _context3.t0);
              _this4.makeToast("danger", _this4.$t("An error occurred. Please try again."), _this4.$t("Failed"));
            case 19:
            case "end":
              return _context3.stop();
          }
        }, _callee3, null, [[1, 15]]);
      }))();
    },
    handleJourneyLogSubmit: function handleJourneyLogSubmit(_ref3) {
      var _this5 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee4() {
        var journeyLog, editmode;
        return _regeneratorRuntime().wrap(function _callee4$(_context4) {
          while (1) switch (_context4.prev = _context4.next) {
            case 0:
              journeyLog = _ref3.journeyLog, editmode = _ref3.editmode;
              _context4.prev = 1;
              if (!editmode) {
                _context4.next = 8;
                break;
              }
              _context4.next = 5;
              return _this5.editJourneyLog(journeyLog);
            case 5:
              _this5.makeToast("success", _this5.$t("Transit Updated Successfully"), _this5.$t("Success"));
              _context4.next = 12;
              break;
            case 8:
              _context4.next = 10;
              return _this5.addJourneyLog(journeyLog);
            case 10:
              _this5.makeToast("success", _this5.$t("Transit Added Successfully"), _this5.$t("Success"));
              _this5.journeyLog = {};
            case 12:
              _this5.$bvModal.hide("CreateTransitModel");
              _context4.next = 19;
              break;
            case 15:
              _context4.prev = 15;
              _context4.t0 = _context4["catch"](1);
              console.error("Error handling transit submission:", _context4.t0);
              _this5.makeToast("danger", _this5.$t("An error occurred. Please try again."), _this5.$t("Failed"));
            case 19:
            case "end":
              return _context4.stop();
          }
        }, _callee4, null, [[1, 15]]);
      }))();
    },
    Remove_Transit: function Remove_Transit(id) {
      var _this6 = this;
      this.$swal({
        title: this.$t("Delete.Title"),
        text: this.$t("Delete.Text"),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: this.$t("Delete.cancelButtonText"),
        confirmButtonText: this.$t("Delete.confirmButtonText")
      }).then(function (result) {
        if (result.value) {
          _this6.deleteTransit(id).then(function () {
            _this6.makeToast("success", _this6.$t("Delete.Deleted"), _this6.$t("Delete.TransitDeleted"));
            _this6.fetchTransits();
          })["catch"](function () {
            _this6.makeToast("danger", _this6.$t("Delete.Failed"), "this Transit already linked with other operation");
          });
        }
      });
    },
    onPageChange: function onPageChange(_ref4) {
      var currentPage = _ref4.currentPage;
      if (this.serverParams.page !== currentPage) {
        this.updateServerParams({
          page: currentPage
        });
        this.fetchTransits();
      }
    },
    onPerPageChange: function onPerPageChange(_ref5) {
      var currentPerPage = _ref5.currentPerPage;
      if (this.serverParams.perPage !== currentPerPage) {
        this.updateServerParams({
          perPage: currentPerPage,
          page: 1
        });
        this.fetchTransits();
      }
    },
    onSearch: function onSearch(value) {
      this.updateServerParams({
        search: value.searchTerm
      });
      this.fetchTransits();
    },
    //------ Toast
    makeToast: function makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },
    //---- Delete transits by selection
    delete_by_selected: function delete_by_selected() {
      var _this7 = this;
      this.$swal({
        title: this.$t("Delete.Title"),
        text: this.$t("Delete.Text"),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: this.$t("Delete.cancelButtonText"),
        confirmButtonText: this.$t("Delete.confirmButtonText")
      }).then(function (result) {
        if (result.value) {
          _this7.deleteTransitBySelection(_this7.selectedIds).then(function () {
            _this7.makeToast("success", _this7.$t("Delete.Deleted"), _this7.$t("Delete.TransitDeleted"));
            _this7.fetchTransits();
          })["catch"](function () {
            _this7.makeToast("danger", _this7.$t("Delete.Failed"), "this Transit already linked with other operation");
          });
        }
      });
    },
    getStatusBadgeClass: function getStatusBadgeClass(status) {
      var classes = {
        pending: 'badge-warning',
        departured: 'badge-info',
        arrived: 'badge-success',
        delayed: 'badge-danger',
        cancelled: 'badge-secondary',
        completed: 'badge-primary'
      };
      return classes[status] || 'badge-secondary';
    },
    getStatusText: function getStatusText(status) {
      var statusMap = {
        pending: this.$t('Pending'),
        departured: this.$t('Departured'),
        arrived: this.$t('Arrived'),
        delayed: this.$t('Delayed'),
        cancelled: this.$t('Cancelled'),
        completed: this.$t('Completed')
      };
      return statusMap[status] || status;
    }
  }),
  created: function created() {
    this.fetchTransits();
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js":
/*!**********************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js ***!
  \**********************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  name: 'PrintTransit',
  props: {
    transit: {
      type: Object,
      required: true,
      "default": function _default() {
        return {};
      }
    },
    journeyLogs: {
      type: Array,
      "default": function _default() {
        return [];
      }
    }
  },
  computed: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_0__.mapGetters)(["currentUser", "setting"])), {}, {
    currentDate: function currentDate() {
      var now = new Date();
      return now.toLocaleDateString() + ' ' + now.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
      });
    }
  }),
  methods: {
    getStatusClass: function getStatusClass(status) {
      var classes = {
        pending: 'status-pending',
        departured: 'status-departured',
        arrived: 'status-arrived',
        delayed: 'status-delayed',
        cancelled: 'status-cancelled',
        completed: 'status-completed'
      };
      return classes[status] || 'status-default';
    },
    getStatusText: function getStatusText(status) {
      var statusMap = {
        pending: this.$t('Pending'),
        departured: this.$t('Departured'),
        arrived: this.$t('Arrived'),
        delayed: this.$t('Delayed'),
        cancelled: this.$t('Cancelled'),
        completed: this.$t('Completed')
      };
      return statusMap[status] || status;
    },
    printDocument: function printDocument() {
      var _this = this;
      // Create a clean HTML string for printing
      var printHTML = "\n    <!DOCTYPE html>\n    <html>\n    <head>\n      <title>Transit Information - ".concat(this.transit.track_number, "</title>\n      <meta charset=\"UTF-8\">\n      <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n      <style>\n        /* RESET EVERYTHING FIRST */\n        * {\n          margin: 0;\n          padding: 0;\n          box-sizing: border-box;\n          -webkit-print-color-adjust: exact !important;\n          print-color-adjust: exact !important;\n        }\n        \n        /* FORCE WHITE BACKGROUND */\n        html, body {\n          background: white !important;\n          color: black !important;\n          font-family: Arial, sans-serif !important;\n          font-size: 12pt !important;\n          line-height: 1.4 !important;\n          margin: 0 !important;\n          padding: 15mm !important;\n          width: 210mm !important;\n          min-height: 297mm !important;\n        }\n        \n        /* COMPANY HEADER */\n        .print-company-header {\n          text-align: center;\n          margin-bottom: 20px;\n          border-bottom: 2px solid #000;\n          padding-bottom: 10px;\n        }\n        \n        .print-company-name {\n          font-size: 24pt;\n          font-weight: bold;\n          color: #000 !important;\n          margin-bottom: 5px;\n        }\n        \n        .print-company-slogan {\n          font-size: 12pt;\n          color: #666 !important;\n          font-style: italic;\n          margin-bottom: 10px;\n        }\n        \n        .print-info {\n          font-size: 10pt;\n          color: #000 !important;\n          margin-top: 10px;\n        }\n        \n        /* DOCUMENT TITLE */\n        .print-document-title {\n          text-align: center;\n          margin: 20px 0;\n        }\n        \n        .print-document-title h2 {\n          font-size: 18pt;\n          color: #000 !important;\n          margin-bottom: 10px;\n        }\n        \n        /* SECTIONS */\n        .print-section {\n          margin: 15px 0;\n          padding: 10px;\n          border: 1px solid #000 !important;\n          page-break-inside: avoid;\n        }\n        \n        .print-section h3 {\n          font-size: 14pt;\n          color: #000 !important;\n          margin-bottom: 10px;\n          padding-bottom: 5px;\n          border-bottom: 1px solid #000 !important;\n        }\n        \n        /* DETAILS GRID */\n        .print-details-grid {\n          display: grid;\n          grid-template-columns: 1fr 1fr;\n          gap: 20px; /* Increased gap between columns */\n          margin: 15px 0;\n        }\n        \n        .print-detail-column {\n          display: flex;\n          flex-direction: column;\n          gap: 12px; /* Increased gap between rows */\n        }\n        \n        .print-detail-row {\n          display: flex;\n          justify-content: space-between;\n          align-items: flex-start;\n          padding: 8px 0;\n          border-bottom: 1px dotted #ccc !important;\n          min-height: 24px;\n        }\n        \n        .print-detail-row strong {\n          flex: 0 0 140px; /* Fixed width for labels */\n          color: #000 !important;\n          font-weight: bold;\n          text-align: left;\n        }\n        \n        .print-detail-row strong::after {\n          content: \":\";\n          margin-right: 15px; /* Space after colon */\n        }\n        \n        .print-detail-value {\n          flex: 1;\n          text-align: left;\n          color: #000 !important;\n          padding-left: 10px;\n        }\n        \n        /* Alternatively, you can use this simpler approach */\n        /* .print-detail-row {\n          padding: 8px 0;\n          border-bottom: 1px dotted #ccc !important;\n          display: block;\n        }\n        \n        .print-detail-row strong {\n          display: inline-block;\n          min-width: 140px;\n          color: #000 !important;\n          margin-right: 20px; /* Space between label and value */\n        } */\n        \n        /* STATUS BADGES */\n        .print-status-badge {\n          display: inline-block;\n          padding: 4px 12px;\n          font-size: 11pt;\n          border-radius: 4px;\n          border: 1px solid #000 !important;\n          font-weight: bold;\n          margin-left: 10px;\n        }\n        \n        .print-status-pending { background: #ffc107 !important; color: #000 !important; }\n        .print-status-departured { background: #17a2b8 !important; color: white !important; }\n        .print-status-arrived { background: #28a745 !important; color: white !important; }\n        .print-status-delayed { background: #dc3545 !important; color: white !important; }\n        .print-status-cancelled { background: #6c757d !important; color: white !important; }\n        .print-status-completed { background: #007bff !important; color: white !important; }\n        .print-status-default { background: #ccc !important; color: #000 !important; }\n        \n        /* DESCRIPTION AND CREATOR */\n        .print-description {\n          margin-top: 20px;\n          padding-top: 15px;\n          border-top: 1px solid #ccc !important;\n        }\n        \n        .print-description strong {\n          display: block;\n          margin-bottom: 8px;\n          font-size: 12pt;\n        }\n        \n        .print-description p {\n          margin-top: 5px;\n          padding-left: 10px;\n        }\n        \n        .print-creator {\n          margin-top: 15px;\n          padding-top: 15px;\n          border-top: 1px solid #ccc !important;\n          font-size: 11pt;\n        }\n        \n        .print-creator strong {\n          margin-right: 10px;\n        }\n        \n        /* TABLE */\n        .print-table {\n          width: 100%;\n          border-collapse: collapse;\n          margin: 15px 0;\n        }\n        \n        .print-table th {\n          background: #f0f0f0 !important;\n          color: #000 !important;\n          font-weight: bold;\n          padding: 8px 10px;\n          border: 1px solid #000 !important;\n          text-align: left;\n        }\n        \n        .print-table td {\n          padding: 8px 10px;\n          border: 1px solid #000 !important;\n          color: #000 !important;\n        }\n        \n        /* PAGE SETUP */\n        @page {\n          size: A4;\n          margin: 15mm;\n        }\n        \n        @media print {\n          body {\n            background: white !important;\n            color: black !important;\n          }\n          \n          /* Hide everything except print content */\n          body * {\n            visibility: hidden;\n          }\n          \n          .print-content, .print-content * {\n            visibility: visible !important;\n          }\n          \n          .print-content {\n            position: absolute;\n            left: 0;\n            top: 0;\n            width: 100%;\n          }\n        }\n      </style>\n    </head>\n    <body>\n      <div class=\"print-content\">\n        <!-- Company Header -->\n        <div class=\"print-company-header\">\n          <div class=\"print-company-name\">").concat(this.setting.CompanyName, "</div>\n          <div class=\"print-company-slogan\">").concat(this.setting.footer, "</div>\n        </div>\n        \n        <!-- Document Title -->\n        <div class=\"print-document-title\">\n          <h2>").concat(this.$t('Transit_Information'), "</h2>\n        </div>\n        \n        <!-- Transit Details -->\n        <div class=\"print-section\">\n          <h3>").concat(this.$t('Transit_Details'), "</h3>\n          <div class=\"print-details-grid\">\n            <div class=\"print-detail-column\">\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Start_Date'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.start_date_display || '', "</span>\n              </div>\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Exporter'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.exporter || '', "</span>\n              </div>\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Importer'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.importer || '', "</span>\n              </div>\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Serial_Number'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.serial_number || '', "</span>\n              </div>\n            </div>\n            <div class=\"print-detail-column\">\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Track_Number'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.track_number || '', "</span>\n              </div>\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Invoice_Number'), "</strong>\n                <span class=\"print-detail-value\">").concat(this.transit.invoice_number || '', "</span>\n              </div>\n              <div class=\"print-detail-row\">\n                <strong>").concat(this.$t('Status'), "</strong>\n                <span class=\"print-detail-value\">\n                  <span class=\"print-status-badge print-").concat(this.getStatusClass(this.transit.status), "\">\n                    ").concat(this.getStatusText(this.transit.status), "\n                  </span>\n                </span>\n              </div>\n            </div>\n          </div>\n          \n          ").concat(this.transit.description ? "\n          <div class=\"print-description\">\n            <strong>".concat(this.$t('Description'), "</strong>\n            <p>").concat(this.transit.description, "</p>\n          </div>\n          ") : '', "\n          \n          <div class=\"print-creator\">\n            <strong>").concat(this.$t('Created_By'), "</strong> ").concat(this.transit.created_by || '', "\n          </div>\n        </div>\n        \n        <!-- Journey Logs -->\n        ").concat(this.journeyLogs && this.journeyLogs.length > 0 ? "\n        <div class=\"print-section\">\n          <h3>".concat(this.$t('Journey_Logs'), "</h3>\n          <table class=\"print-table\">\n            <thead>\n              <tr>\n                <th>").concat(this.$t('Date_Time'), "</th>\n                <th>").concat(this.$t('Status'), "</th>\n                <th>").concat(this.$t('Station'), "</th>\n              </tr>\n            </thead>\n            <tbody>\n              ").concat(this.journeyLogs.map(function (log) {
        return "\n              <tr>\n                <td>".concat(log.date_time_display || '', "</td>\n                <td>\n                  <span class=\"print-status-badge print-").concat(_this.getStatusClass(log.status), "\">\n                    ").concat(_this.getStatusText(log.status), "\n                  </span>\n                </td>\n                <td>").concat(log.station || '', "</td>\n              </tr>\n              ");
      }).join(''), "\n            </tbody>\n          </table>\n        </div>\n        ") : "\n        <div class=\"print-section\">\n          <p>".concat(this.$t('No_Journey_Logs_Available'), "</p>\n        </div>\n        "), "\n      </div>\n    </body>\n    </html>\n  ");

      // Create print window
      var printWindow = window.open('', '_blank');
      if (!printWindow) {
        alert('Please allow pop-ups to print this document.');
        return;
      }

      // Write the HTML and print
      printWindow.document.open();
      printWindow.document.write(printHTML);
      printWindow.document.close();

      // Wait for content to load, then print
      printWindow.onload = function () {
        setTimeout(function () {
          printWindow.focus();
          printWindow.print();

          // Close window after printing
          printWindow.onafterprint = function () {
            printWindow.close();
          };
        }, 250);
      };
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js":
/*!**************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js ***!
  \**************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  name: 'ShowJourneyLogs',
  props: {
    transit: {
      type: Object,
      required: true
    },
    stations: {
      type: Array,
      required: true
    }
  },
  data: function data() {
    return {
      isLoadingJourneyLogs: false
    };
  },
  computed: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_0__.mapGetters)("transits", ["journeyLogs", "isLoading", "serverParams"])), {}, {
    // Create station map for quick lookup
    stationMap: function stationMap() {
      var map = {};
      this.stations.forEach(function (station) {
        map[station.id] = station;
      });
      return map;
    }
  }),
  mounted: function mounted() {
    this.fetchJourneyLogs();
  },
  watch: {
    transit: {
      immediate: true,
      handler: function handler(newTransit) {
        if (newTransit && newTransit.id) {
          this.fetchJourneyLogs();
        }
      }
    }
  },
  methods: _objectSpread(_objectSpread({}, (0,vuex__WEBPACK_IMPORTED_MODULE_0__.mapActions)("transits", ["fetchJourneyLogs", "deletejourneyLog"])), {}, {
    fetchJourneyLogs: function fetchJourneyLogs() {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _this.isLoadingJourneyLogs = true;
              _context.prev = 1;
              _context.next = 4;
              return _this.$store.dispatch("transits/fetchJourneyLogs");
            case 4:
              _context.prev = 4;
              _this.isLoadingJourneyLogs = false;
              return _context.finish(4);
            case 7:
            case "end":
              return _context.stop();
          }
        }, _callee, null, [[1,, 4, 7]]);
      }))();
    },
    // Status styling methods
    getStatusClass: function getStatusClass(status) {
      var classes = {
        pending: 'timeline-dot-warning',
        departured: 'timeline-dot-info',
        arrived: 'timeline-dot-success',
        delayed: 'timeline-dot-danger',
        cancelled: 'timeline-dot-secondary'
      };
      return classes[status] || 'timeline-dot-secondary';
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
    // Edit journey log
    editJourneyLog: function editJourneyLog(journeyLog) {
      this.$emit('edit-journey-log', journeyLog);
      this.$bvModal.hide('ShowJourneyLogsModel');
    },
    // Delete journey log
    deleteJourneyLog: function deleteJourneyLog(journeyLog) {
      var _this2 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee2() {
        var result;
        return _regeneratorRuntime().wrap(function _callee2$(_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              _context2.next = 2;
              return _this2.$swal({
                title: _this2.$t('Delete.Title'),
                text: _this2.$t('Delete.JourneyLogText'),
                type: 'warning',
                showCancelButton: true
              });
            case 2:
              result = _context2.sent;
              if (!result.value) {
                _context2.next = 13;
                break;
              }
              _context2.prev = 4;
              _context2.next = 7;
              return _this2.deletejourneyLog(journeyLog.id);
            case 7:
              _this2.$swal(_this2.$t('Delete.Deleted'), _this2.$t('Delete.JourneyLogDeleted'), 'success');
              _context2.next = 13;
              break;
            case 10:
              _context2.prev = 10;
              _context2.t0 = _context2["catch"](4);
              _this2.$swal(_this2.$t('Delete.Failed'), _this2.$t('Delete.JourneyLogFailed'), 'error');
            case 13:
            case "end":
              return _context2.stop();
          }
        }, _callee2, null, [[4, 10]]);
      }))();
    },
    // Add new journey log
    addNewJourneyLog: function addNewJourneyLog() {
      this.$emit('add-journey-log');
      this.$bvModal.hide('ShowJourneyLogsModel');
    }
  })
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8 ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* binding */ render),
/* harmony export */   "staticRenderFns": () => (/* binding */ staticRenderFns)
/* harmony export */ });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("validation-observer", {
    ref: "CreateJourneyLogRef",
    scopedSlots: _vm._u([{
      key: "default",
      fn: function fn(_ref) {
        var validate = _ref.validate;
        return [_c("b-modal", {
          attrs: {
            "hide-footer": "",
            size: "lg",
            id: "CreateJourneyLogModel",
            title: _vm.editmode ? _vm.$t("Edit") : _vm.$t("Add")
          }
        }, [_c("b-form", {
          attrs: {
            enctype: "multipart/form-data"
          },
          on: {
            submit: function submit($event) {
              $event.preventDefault();
              return _vm.onSubmit(validate);
            }
          }
        }, [_c("b-row", [_c("b-col", {
          attrs: {
            lg: "6",
            md: "6",
            sm: "12"
          }
        }, [_c("validation-provider", {
          attrs: {
            name: "date_time",
            rules: {
              required: true
            }
          },
          scopedSlots: _vm._u([{
            key: "default",
            fn: function fn(vc) {
              return [_c("b-form-group", {
                attrs: {
                  label: _vm.$t("date_time") + " *"
                }
              }, [_vm.dateFormat === _vm.CONSTANTS.GREGORIAN ? _c("b-form-input", {
                attrs: {
                  state: _vm.getValidationState(vc),
                  "aria-describedby": "date-feedback",
                  type: "date"
                },
                model: {
                  value: _vm.form.date_time,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "date_time", $$v);
                  },
                  expression: "form.date_time"
                }
              }) : !_vm.isLoading && _vm.dateFormat === _vm.CONSTANTS.HIJRI_SHAMSI ? _c("shamsi-date-picker", {
                attrs: {
                  mode: "single",
                  column: 1,
                  styles: _vm.styles,
                  locale: "fa",
                  "locale-config": _vm.localeConfigs
                },
                model: {
                  value: _vm.form.date_time,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "date_time", $$v);
                  },
                  expression: "form.date_time"
                }
              }) : _vm._e(), _vm._v(" "), _c("b-form-invalid-feedback", {
                attrs: {
                  id: "date-feedback"
                }
              }, [_vm._v("\n                " + _vm._s(vc.errors[0]) + "\n              ")])], 1)];
            }
          }], null, true)
        })], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("Status") + " *"
          }
        }, [_c("v-select", {
          attrs: {
            reduce: function reduce(label) {
              return label.value;
            },
            placeholder: _vm.$t("location"),
            options: [{
              label: "Pending",
              value: "pending"
            }, {
              label: "departured",
              value: "departured"
            }, {
              label: "Arrived",
              value: "arrived"
            }, {
              label: "Delayed",
              value: "delayed"
            }, {
              label: "Canceled",
              value: "cancelled"
            }, {
              label: "Completed",
              value: "completed"
            }]
          },
          model: {
            value: _vm.form.status,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "status", $$v);
            },
            expression: "form.status"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("Station") + " *"
          }
        }, [_c("v-select", {
          attrs: {
            reduce: function reduce(label) {
              return label.value;
            },
            placeholder: _vm.$t("Station"),
            options: _vm.stations.map(function (station) {
              return {
                label: station.name,
                value: station.id
              };
            })
          },
          model: {
            value: _vm.form.station_id,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "station_id", $$v);
            },
            expression: "form.station_id"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("Description")
          }
        }, [_c("textarea", {
          directives: [{
            name: "model",
            rawName: "v-model",
            value: _vm.form.description,
            expression: "form.description"
          }],
          staticClass: "form-control",
          attrs: {
            rows: "4",
            placeholder: _vm.$t("Afewwords")
          },
          domProps: {
            value: _vm.form.description
          },
          on: {
            input: function input($event) {
              if ($event.target.composing) return;
              _vm.$set(_vm.form, "description", $event.target.value);
            }
          }
        })])], 1), _vm._v(" "), _c("b-col", {
          staticClass: "mt-3",
          attrs: {
            md: "12"
          }
        }, [_c("b-button", {
          attrs: {
            variant: "primary",
            type: "submit",
            disabled: _vm.SubmitProcessing
          }
        }, [_vm._v("\n            " + _vm._s(_vm.$t("submit")) + "\n          ")]), _vm._v(" "), _vm.SubmitProcessing ? _vm._m(0) : _vm._e()], 1)], 1)], 1)], 1)];
      }
    }])
  });
};
var staticRenderFns = [function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "typo__p"
  }, [_c("div", {
    staticClass: "spinner sm spinner-primary mt-3"
  })]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2 ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* binding */ render),
/* harmony export */   "staticRenderFns": () => (/* binding */ staticRenderFns)
/* harmony export */ });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("validation-observer", {
    ref: "CreateTransitRef",
    scopedSlots: _vm._u([{
      key: "default",
      fn: function fn(_ref) {
        var validate = _ref.validate;
        return [_c("b-modal", {
          attrs: {
            "hide-footer": "",
            size: "lg",
            id: "CreateTransitModel",
            title: _vm.editmode ? _vm.$t("Edit") : _vm.$t("Add")
          }
        }, [_c("b-form", {
          attrs: {
            enctype: "multipart/form-data"
          },
          on: {
            submit: function submit($event) {
              $event.preventDefault();
              return _vm.onSubmit(validate);
            }
          }
        }, [_c("b-row", [_c("b-col", {
          attrs: {
            lg: "6",
            md: "6",
            sm: "12"
          }
        }, [_c("validation-provider", {
          attrs: {
            name: "date",
            rules: {
              required: true
            }
          },
          scopedSlots: _vm._u([{
            key: "default",
            fn: function fn(vc) {
              return [_c("b-form-group", {
                attrs: {
                  label: _vm.$t("start_date") + " *"
                }
              }, [_vm.dateFormat === _vm.CONSTANTS.GREGORIAN ? _c("b-form-input", {
                attrs: {
                  state: _vm.getValidationState(vc),
                  "aria-describedby": "date-feedback",
                  type: "date"
                },
                model: {
                  value: _vm.form.start_date,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "start_date", $$v);
                  },
                  expression: "form.start_date"
                }
              }) : !_vm.isLoading && _vm.dateFormat === _vm.CONSTANTS.HIJRI_SHAMSI ? _c("shamsi-date-picker", {
                attrs: {
                  mode: "single",
                  column: 1,
                  styles: _vm.styles,
                  locale: "fa",
                  "locale-config": _vm.localeConfigs
                },
                model: {
                  value: _vm.form.start_date,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "start_date", $$v);
                  },
                  expression: "form.start_date"
                }
              }) : _vm._e(), _vm._v(" "), _c("b-form-invalid-feedback", {
                attrs: {
                  id: "date-feedback"
                }
              }, [_vm._v("\n                " + _vm._s(vc.errors[0]) + "\n              ")])], 1)];
            }
          }], null, true)
        })], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            lg: "6",
            md: "6",
            sm: "12"
          }
        }, [_c("validation-provider", {
          attrs: {
            name: "date"
          },
          scopedSlots: _vm._u([{
            key: "default",
            fn: function fn(vc) {
              return [_c("b-form-group", {
                attrs: {
                  label: _vm.$t("estimated_arrival_date")
                }
              }, [_vm.dateFormat === _vm.CONSTANTS.GREGORIAN ? _c("b-form-input", {
                attrs: {
                  state: _vm.getValidationState(vc),
                  "aria-describedby": "date-feedback",
                  type: "date"
                },
                model: {
                  value: _vm.form.estimated_arrival_date,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "estimated_arrival_date", $$v);
                  },
                  expression: "form.estimated_arrival_date"
                }
              }) : !_vm.isLoading && _vm.dateFormat === _vm.CONSTANTS.HIJRI_SHAMSI ? _c("shamsi-date-picker", {
                attrs: {
                  mode: "single",
                  column: 1,
                  styles: _vm.styles,
                  locale: "fa",
                  "locale-config": _vm.localeConfigs
                },
                model: {
                  value: _vm.form.estimated_arrival_date,
                  callback: function callback($$v) {
                    _vm.$set(_vm.form, "estimated_arrival_date", $$v);
                  },
                  expression: "form.estimated_arrival_date"
                }
              }) : _vm._e(), _vm._v(" "), _c("b-form-invalid-feedback", {
                attrs: {
                  id: "date-feedback"
                }
              }, [_vm._v("\n                " + _vm._s(vc.errors[0]) + "\n              ")])], 1)];
            }
          }], null, true)
        })], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("exporter") + " *"
          }
        }, [_c("b-form-input", {
          attrs: {
            label: "Exporter",
            placeholder: _vm.$t("exporter")
          },
          model: {
            value: _vm.form.exporter,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "exporter", $$v);
            },
            expression: "form.exporter"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("importer") + " *"
          }
        }, [_c("b-form-input", {
          attrs: {
            label: "Importer",
            placeholder: _vm.$t("importer")
          },
          model: {
            value: _vm.form.importer,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "importer", $$v);
            },
            expression: "form.importer"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("serial_number") + " *"
          }
        }, [_c("b-form-input", {
          attrs: {
            label: "Serial Number",
            placeholder: _vm.$t("serial_number") + " *"
          },
          model: {
            value: _vm.form.serial_number,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "serial_number", $$v);
            },
            expression: "form.serial_number"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("track_number") + " *"
          }
        }, [_c("b-form-input", {
          attrs: {
            label: "Track Number",
            placeholder: _vm.$t("track_number")
          },
          model: {
            value: _vm.form.track_number,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "track_number", $$v);
            },
            expression: "form.track_number"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "6",
            sm: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("invoice_number")
          }
        }, [_c("b-form-input", {
          attrs: {
            label: "Invoice Number",
            placeholder: _vm.$t("invoice_number")
          },
          model: {
            value: _vm.form.invoice_number,
            callback: function callback($$v) {
              _vm.$set(_vm.form, "invoice_number", $$v);
            },
            expression: "form.invoice_number"
          }
        })], 1)], 1), _vm._v(" "), _c("b-col", {
          attrs: {
            md: "12"
          }
        }, [_c("b-form-group", {
          attrs: {
            label: _vm.$t("Description")
          }
        }, [_c("textarea", {
          directives: [{
            name: "model",
            rawName: "v-model",
            value: _vm.form.description,
            expression: "form.description"
          }],
          staticClass: "form-control",
          attrs: {
            rows: "4",
            placeholder: _vm.$t("Afewwords")
          },
          domProps: {
            value: _vm.form.description
          },
          on: {
            input: function input($event) {
              if ($event.target.composing) return;
              _vm.$set(_vm.form, "description", $event.target.value);
            }
          }
        })])], 1), _vm._v(" "), _c("b-col", {
          staticClass: "mt-3",
          attrs: {
            md: "12"
          }
        }, [_c("b-button", {
          attrs: {
            variant: "primary",
            type: "submit",
            disabled: _vm.SubmitProcessing
          }
        }, [_vm._v("\n            " + _vm._s(_vm.$t("submit")) + "\n          ")]), _vm._v(" "), _vm.SubmitProcessing ? _vm._m(0) : _vm._e()], 1)], 1)], 1)], 1)];
      }
    }])
  });
};
var staticRenderFns = [function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "typo__p"
  }, [_c("div", {
    staticClass: "spinner sm spinner-primary mt-3"
  })]);
}];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22 ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************/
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
    staticClass: "main-content"
  }, [_c("div", {
    staticClass: "d-flex justify-content-between"
  }, [_c("breadcumb", {
    attrs: {
      page: _vm.$t("ListTransit"),
      folder: _vm.$t("Transits")
    }
  })], 1), _vm._v(" "), _vm.isLoading ? _c("div", {
    staticClass: "loading_page spinner spinner-primary mr-3"
  }) : _c("div", [_c("b-row", [_c("b-col", {
    attrs: {
      lg: "4",
      md: "6",
      sm: "12"
    }
  }, [_c("b-card", {
    staticClass: "card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
  }, [_c("i", {
    staticClass: "i-Full-Cart"
  }), _vm._v(" "), _c("div", {
    staticClass: "content"
  }, [_c("p", {
    staticClass: "text-muted mt-2 mb-0"
  }, [_vm._v(" " + _vm._s(_vm.$t("Total_Quantities")) + "  ")]), _vm._v(" "), _c("p", {
    staticClass: "text-primary text-24 line-height-1 mb-2"
  }, [_vm._v("  " + _vm._s(_vm.total_items) + "  ")])])])], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      lg: "4",
      md: "6",
      sm: "12"
    }
  }, [_c("b-card", {
    staticClass: "card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
  }, [_c("i", {
    staticClass: "i-Add-Cart"
  }), _vm._v(" "), _c("div", {
    staticClass: "content"
  }, [_c("p", {
    staticClass: "text-muted mt-2 mb-0"
  }, [_vm._v(" " + _vm._s(_vm.$t("Total_Completed")) + " ")]), _vm._v(" "), _c("p", {
    staticClass: "text-primary text-24 line-height-1 mb-2"
  }, [_vm._v(_vm._s(_vm.total_completed))])])])], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      lg: "4",
      md: "6",
      sm: "12"
    }
  }, [_c("b-card", {
    staticClass: "card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
  }, [_c("i", {
    staticClass: "i-Receipt"
  }), _vm._v(" "), _c("div", {
    staticClass: "content"
  }, [_c("p", {
    staticClass: "text-muted mt-2 mb-0"
  }, [_vm._v(" " + _vm._s(_vm.$t("Total_Pending")) + " ")]), _vm._v(" "), _c("p", {
    staticClass: "text-primary text-24 line-height-1 mb-2"
  }, [_vm._v(" " + _vm._s(_vm.total_pending) + " ")])])])], 1)], 1), _vm._v(" "), _c("vue-good-table", {
    attrs: {
      mode: "remote",
      columns: _vm.columns,
      totalRows: _vm.serverParams.totalRows,
      rows: _vm.transits,
      "select-options": {
        enabled: true,
        clearSelectionText: ""
      },
      "search-options": {
        enabled: true,
        placeholder: _vm.$t("Search_this_table")
      },
      "pagination-options": {
        enabled: true,
        mode: "records",
        nextLabel: "next",
        prevLabel: "prev"
      },
      styleClass: "table-hover tableOne vgt-table"
    },
    on: {
      "on-page-change": _vm.onPageChange,
      "on-per-page-change": _vm.onPerPageChange,
      "on-sort-change": _vm.onSortChange,
      "on-search": _vm.onSearch,
      "on-selected-rows-change": _vm.selectionChanged
    },
    scopedSlots: _vm._u([{
      key: "table-row",
      fn: function fn(props) {
        return [props.column.field == "actions" ? _c("span", [_c("div", [_c("b-dropdown", {
          attrs: {
            id: "dropdown-right",
            variant: "link",
            text: "right align",
            "toggle-class": "text-decoration-none",
            size: "lg",
            right: "",
            "no-caret": ""
          },
          scopedSlots: _vm._u([{
            key: "button-content",
            fn: function fn() {
              return [_c("span", {
                staticClass: "_dot _r_block-dot bg-dark"
              }), _vm._v(" "), _c("span", {
                staticClass: "_dot _r_block-dot bg-dark"
              }), _vm._v(" "), _c("span", {
                staticClass: "_dot _r_block-dot bg-dark"
              })];
            },
            proxy: true
          }], null, true)
        }, [_vm._v(" "), _c("b-dropdown-item", {
          on: {
            click: function click($event) {
              return _vm.createJourneyLog(props.row);
            }
          }
        }, [_c("i", {
          staticClass: "nav-icon i-Pen-2 font-weight-bold mr-2"
        }), _vm._v("\n                                " + _vm._s(_vm.$t("Add_Journey_Log")) + "\n                            ")]), _vm._v(" "), _c("b-dropdown-item", {
          on: {
            click: function click($event) {
              return _vm.showJourneyLog(props.row);
            }
          }
        }, [_c("i", {
          staticClass: "nav-icon i-Pen-2 font-weight-bold mr-2"
        }), _vm._v("\n                                " + _vm._s(_vm.$t("Show_Journey_Log")) + "\n                            ")]), _vm._v(" "), _c("b-dropdown-item", {
          on: {
            click: function click($event) {
              return _vm.printTransit(props.row);
            }
          }
        }, [_c("i", {
          staticClass: "nav-icon i-Printer font-weight-bold mr-2"
        }), _vm._v("\n                                " + _vm._s(_vm.$t("Print_Transit_Info")) + "\n                            ")]), _vm._v(" "), _c("b-dropdown-item", {
          on: {
            click: function click($event) {
              return _vm.Update_Transit(props.row);
            }
          }
        }, [_c("i", {
          staticClass: "nav-icon i-Pen-2 font-weight-bold mr-2"
        }), _vm._v("\n                                " + _vm._s(_vm.$t("Edit_Transit")) + "\n                            ")]), _vm._v(" "), _c("b-dropdown-item", {
          attrs: {
            title: "Delete"
          },
          on: {
            click: function click($event) {
              return _vm.Remove_Transit(props.row.id);
            }
          }
        }, [_c("i", {
          staticClass: "nav-icon i-Close-Window font-weight-bold mr-2"
        }), _vm._v("\n                                " + _vm._s(_vm.$t("Delete_Transit")) + "\n                            ")])], 1)], 1)]) : props.column.field == "status" ? _c("div", [_c("span", {
          staticClass: "badge",
          "class": _vm.getStatusBadgeClass(props.row.status)
        }, [_vm._v("\n                        " + _vm._s(_vm.getStatusText(props.row.status)) + "\n                    ")])]) : _vm._e()];
      }
    }])
  }, [_c("div", {
    attrs: {
      slot: "selected-row-actions"
    },
    slot: "selected-row-actions"
  }, [_c("button", {
    staticClass: "btn btn-danger",
    on: {
      click: function click($event) {
        return _vm.delete_by_selected();
      }
    }
  }, [_vm._v(" " + _vm._s(_vm.$t("Del")) + " ")])]), _vm._v(" "), _c("div", {
    staticClass: "mt-2 mb-3",
    attrs: {
      slot: "table-actions"
    },
    slot: "table-actions"
  }, [_c("b-button", {
    directives: [{
      name: "b-toggle",
      rawName: "v-b-toggle.sidebar-right",
      modifiers: {
        "sidebar-right": true
      }
    }],
    attrs: {
      variant: "outline-info ripple m-1",
      size: "sm"
    }
  }, [_c("i", {
    staticClass: "i-Filter-2"
  }), _vm._v("\n                    " + _vm._s(_vm.$t("Filter")) + "\n                ")]), _vm._v(" "), _c("b-button", {
    attrs: {
      size: "sm",
      variant: "btn btn-primary btn-icon m-1"
    },
    on: {
      click: function click($event) {
        return _vm.createTransit();
      }
    }
  }, [_c("i", {
    staticClass: "i-Add"
  }), _vm._v(" " + _vm._s(_vm.$t("Add")) + "\n                ")])], 1)])], 1), _vm._v(" "), _c("b-sidebar", {
    attrs: {
      id: "sidebar-right",
      title: _vm.$t("Filter"),
      "bg-variant": "white",
      right: "",
      shadow: ""
    }
  }, [_c("div", {
    staticClass: "px-3 py-2"
  }, [_c("b-row", [_c("b-col", {
    attrs: {
      md: "12"
    }
  }, [_c("b-form-group", {
    attrs: {
      label: _vm.$t("start_date")
    }
  }, [_vm.dateFormat === _vm.CONSTANTS.GREGORIAN ? _c("b-form-input", {
    attrs: {
      type: "date"
    },
    model: {
      value: _vm.serverParams.columnFilters.start_date,
      callback: function callback($$v) {
        _vm.$set(_vm.serverParams.columnFilters, "start_date", $$v);
      },
      expression: "serverParams.columnFilters.start_date"
    }
  }) : !_vm.isLoading && _vm.dateFormat === _vm.CONSTANTS.HIJRI_SHAMSI ? _c("shamsi-date-picker", {
    attrs: {
      mode: "single",
      column: 1,
      styles: _vm.styles,
      locale: "fa",
      "locale-config": _vm.localeConfigs
    },
    model: {
      value: _vm.serverParams.columnFilters.start_date,
      callback: function callback($$v) {
        _vm.$set(_vm.serverParams.columnFilters, "start_date", $$v);
      },
      expression: "serverParams.columnFilters.start_date"
    }
  }) : _vm._e()], 1)], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      md: "12"
    }
  }, [_c("b-form-group", {
    attrs: {
      label: _vm.$t("arrival_date")
    }
  }, [_vm.dateFormat === _vm.CONSTANTS.GREGORIAN ? _c("b-form-input", {
    attrs: {
      type: "date"
    },
    model: {
      value: _vm.serverParams.columnFilters.arrival_date,
      callback: function callback($$v) {
        _vm.$set(_vm.serverParams.columnFilters, "arrival_date", $$v);
      },
      expression: "serverParams.columnFilters.arrival_date"
    }
  }) : !_vm.isLoading && _vm.dateFormat === _vm.CONSTANTS.HIJRI_SHAMSI ? _c("shamsi-date-picker", {
    attrs: {
      mode: "single",
      column: 1,
      styles: _vm.styles,
      locale: "fa",
      "locale-config": _vm.localeConfigs
    },
    model: {
      value: _vm.serverParams.columnFilters.arrival_date,
      callback: function callback($$v) {
        _vm.$set(_vm.serverParams.columnFilters, "arrival_date", $$v);
      },
      expression: "serverParams.columnFilters.arrival_date"
    }
  }) : _vm._e()], 1)], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      md: "12"
    }
  }, [_c("b-form-group", {
    attrs: {
      label: _vm.$t("Choose_status")
    }
  }, [_c("v-select", {
    attrs: {
      reduce: function reduce(label) {
        return label.value;
      },
      placeholder: _vm.$t("Choose_Status"),
      options: [{
        label: "Pending",
        value: "pending"
      }, {
        label: "departured",
        value: "departured"
      }, {
        label: "Arrived",
        value: "arrived"
      }, {
        label: "Delayed",
        value: "delayed"
      }, {
        label: "Canceled",
        value: "cancelled"
      }, {
        label: "Completed",
        value: "completed"
      }]
    },
    model: {
      value: _vm.serverParams.columnFilters.status,
      callback: function callback($$v) {
        _vm.$set(_vm.serverParams.columnFilters, "status", $$v);
      },
      expression: "serverParams.columnFilters.status"
    }
  })], 1)], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      md: "6",
      sm: "12"
    }
  }, [_c("b-button", {
    attrs: {
      variant: "primary btn-block ripple m-1",
      size: "sm"
    },
    on: {
      click: function click($event) {
        return _vm.fetchTransits();
      }
    }
  }, [_c("i", {
    staticClass: "i-Filter-2"
  }), _vm._v("\n                        " + _vm._s(_vm.$t("Filter")) + "\n                    ")])], 1), _vm._v(" "), _c("b-col", {
    attrs: {
      md: "6",
      sm: "12"
    }
  }, [_c("b-button", {
    attrs: {
      variant: "danger ripple btn-block m-1",
      size: "sm"
    },
    on: {
      click: function click($event) {
        return _vm.Reset_Filter();
      }
    }
  }, [_c("i", {
    staticClass: "i-Power-2"
  }), _vm._v("\n                        " + _vm._s(_vm.$t("Reset")) + "\n                    ")])], 1)], 1)], 1)]), _vm._v(" "), _c("b-modal", {
    attrs: {
      id: "PrintTransitModal",
      size: "xl",
      "hide-footer": ""
    },
    scopedSlots: _vm._u([{
      key: "modal-header",
      fn: function fn(_ref) {
        var close = _ref.close;
        return [_c("h5", {
          staticClass: "modal-title"
        }, [_vm._v(_vm._s(_vm.$t("Print_Transit_Information")))]), _vm._v(" "), _c("button", {
          staticClass: "close",
          attrs: {
            type: "button",
            "aria-label": "Close"
          },
          on: {
            click: close
          }
        }, [_c("span", {
          attrs: {
            "aria-hidden": "true"
          }
        }, [_vm._v("×")])])];
      }
    }])
  }, [_vm._v(" "), _vm.transitToPrint ? _c("PrintTransit", {
    attrs: {
      transit: _vm.transitToPrint,
      journeyLogs: _vm.journeyLogsToPrint
    }
  }) : _vm._e()], 1), _vm._v(" "), _c("CreateJourneyLog", {
    attrs: {
      transit: _vm.transit,
      editmode: _vm.editmode,
      stations: _vm.stations
    },
    on: {
      submit: _vm.handleJourneyLogSubmit
    }
  }), _vm._v(" "), _c("ShowJourneyLogs", {
    attrs: {
      transit: _vm.transit,
      stations: _vm.stations
    },
    on: {
      "edit-journey-log": _vm.handleEditJourneyLog
    }
  }), _vm._v(" "), _c("CreateTransit", {
    attrs: {
      transit: _vm.transit,
      editmode: _vm.editmode
    },
    on: {
      submit: _vm.handleTransitSubmit
    }
  })], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true":
/*!*********************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true ***!
  \*********************************************************************************************************************************************************************************************************************************************************************************************************************/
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
    ref: "printContent",
    staticClass: "print-container"
  }, [_c("div", {
    staticClass: "company-header"
  }, [_c("h1", {
    staticClass: "company-name"
  }, [_vm._v(" " + _vm._s(_vm.setting.CompanyName) + " ")]), _vm._v(" "), _c("p", {
    staticClass: "company-slogan"
  }, [_vm._v(" " + _vm._s(_vm.setting.footer))])]), _vm._v(" "), _c("div", {
    staticClass: "document-title"
  }, [_c("h2", [_vm._v(_vm._s(_vm.$t("Transit_Information")))])]), _vm._v(" "), _c("div", {
    staticClass: "details-section"
  }, [_c("h3", [_vm._v(_vm._s(_vm.$t("Transit_Details")))]), _vm._v(" "), _c("div", {
    staticClass: "details-grid"
  }, [_c("div", {
    staticClass: "detail-column"
  }, [_c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Start_Date")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.start_date_display) + "\n        ")]), _vm._v(" "), _c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Exporter")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.exporter) + "\n        ")]), _vm._v(" "), _c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Importer")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.importer) + "\n        ")]), _vm._v(" "), _c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Serial_Number")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.serial_number) + "\n        ")])]), _vm._v(" "), _c("div", {
    staticClass: "detail-column"
  }, [_c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Track_Number")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.track_number) + "\n        ")]), _vm._v(" "), _c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Invoice_Number")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.invoice_number) + "\n        ")]), _vm._v(" "), _c("div", {
    staticClass: "detail-row"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Status")) + ":")]), _vm._v(" "), _c("span", {
    staticClass: "status-badge",
    "class": _vm.getStatusClass(_vm.transit.status)
  }, [_vm._v("\n            " + _vm._s(_vm.getStatusText(_vm.transit.status)) + "\n          ")])])])]), _vm._v(" "), _vm.transit.description ? _c("div", {
    staticClass: "description"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Description")) + ":")]), _vm._v(" "), _c("p", [_vm._v(_vm._s(_vm.transit.description))])]) : _vm._e(), _vm._v(" "), _c("div", {
    staticClass: "creator"
  }, [_c("strong", [_vm._v(_vm._s(_vm.$t("Created_By")) + ":")]), _vm._v(" " + _vm._s(_vm.transit.created_by) + "\n    ")])]), _vm._v(" "), _vm.journeyLogs && _vm.journeyLogs.length > 0 ? _c("div", {
    staticClass: "journey-logs-section"
  }, [_c("h3", [_vm._v(_vm._s(_vm.$t("Journey_Logs")))]), _vm._v(" "), _c("table", {
    staticClass: "journey-table"
  }, [_c("thead", [_c("tr", [_c("th", [_vm._v(_vm._s(_vm.$t("Date_Time")))]), _vm._v(" "), _c("th", [_vm._v(_vm._s(_vm.$t("Status")))]), _vm._v(" "), _c("th", [_vm._v(_vm._s(_vm.$t("Station")))])])]), _vm._v(" "), _c("tbody", _vm._l(_vm.journeyLogs, function (log) {
    return _c("tr", {
      key: log.id
    }, [_c("td", [_vm._v(_vm._s(log.date_time_display))]), _vm._v(" "), _c("td", [_c("span", {
      staticClass: "status-badge",
      "class": _vm.getStatusClass(log.status)
    }, [_vm._v("\n              " + _vm._s(_vm.getStatusText(log.status)) + "\n            ")])]), _vm._v(" "), _c("td", [_vm._v(_vm._s(log.station))])]);
  }), 0)])]) : _c("div", {
    staticClass: "no-logs"
  }, [_c("p", [_vm._v(_vm._s(_vm.$t("No_Journey_Logs_Available")))])]), _vm._v(" "), _c("div", {
    staticClass: "print-button-container d-print-none"
  }, [_c("button", {
    staticClass: "print-button",
    on: {
      click: _vm.printDocument
    }
  }, [_c("i", {
    staticClass: "i-Printer"
  }), _vm._v(" " + _vm._s(_vm.$t("Print")) + "\n    ")])])]);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true":
/*!*************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true ***!
  \*************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* binding */ render),
/* harmony export */   "staticRenderFns": () => (/* binding */ staticRenderFns)
/* harmony export */ });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("b-modal", {
    attrs: {
      id: "ShowJourneyLogsModel",
      size: "lg",
      title: _vm.$t("Journey_Logs"),
      "hide-footer": ""
    }
  }, [_vm.isLoadingJourneyLogs ? _c("div", {
    staticClass: "text-center py-4"
  }, [_c("div", {
    staticClass: "spinner spinner-primary"
  }), _vm._v(" "), _c("p", {
    staticClass: "mt-2"
  }, [_vm._v(_vm._s(_vm.$t("Loading")) + "...")])]) : _c("div", [_c("div", {
    staticClass: "table-responsive"
  }, [_c("table", {
    staticClass: "table table-hover table-bordered"
  }, [_c("thead", {
    staticClass: "thead-light"
  }, [_c("tr", [_c("th", [_vm._v(_vm._s(_vm.$t("Date_Time")))]), _vm._v(" "), _c("th", [_vm._v(_vm._s(_vm.$t("Station")))]), _vm._v(" "), _c("th", [_vm._v(_vm._s(_vm.$t("Status")))]), _vm._v(" "), _c("th", [_vm._v(_vm._s(_vm.$t("Description")))]), _vm._v(" "), _c("th", {
    attrs: {
      width: "100"
    }
  }, [_vm._v(_vm._s(_vm.$t("Actions")))])])]), _vm._v(" "), _c("tbody", _vm._l(_vm.journeyLogs, function (log, index) {
    return _c("tr", {
      key: log.id
    }, [_c("td", [_vm._v(_vm._s(log.date_time_display))]), _vm._v(" "), _c("td", [_c("strong", [_vm._v(_vm._s(log.station))])]), _vm._v(" "), _c("td", [_c("span", {
      staticClass: "badge",
      "class": _vm.getStatusBadgeClass(log.status)
    }, [_vm._v("\n                " + _vm._s(_vm.getStatusText(log.status)) + "\n              ")])]), _vm._v(" "), _c("td", [log.description ? _c("div", {
      staticClass: "text-wrap",
      staticStyle: {
        "max-width": "300px"
      }
    }, [_vm._v("\n                " + _vm._s(log.description) + "\n              ")]) : _c("span", {
      staticClass: "text-muted"
    }, [_vm._v("-")])]), _vm._v(" "), _c("td", [_c("div", {
      staticClass: "btn-group btn-group-sm"
    }, [_c("button", {
      staticClass: "btn btn-outline-danger btn-sm",
      attrs: {
        title: _vm.$t("Delete")
      },
      on: {
        click: function click($event) {
          return _vm.deleteJourneyLog(log);
        }
      }
    }, [_c("i", {
      staticClass: "i-Close-Window"
    })])])])]);
  }), 0)]), _vm._v(" "), _vm.journeyLogs.length === 0 ? _c("div", {
    staticClass: "text-center py-5"
  }, [_c("i", {
    staticClass: "i-Inbox-Empty text-muted",
    staticStyle: {
      "font-size": "48px"
    }
  }), _vm._v(" "), _c("h5", {
    staticClass: "mt-3"
  }, [_vm._v(_vm._s(_vm.$t("No_Journey_Logs")))]), _vm._v(" "), _c("p", {
    staticClass: "text-muted"
  }, [_vm._v(_vm._s(_vm.$t("No_Journey_Logs_Description")))])]) : _vm._e()])])]);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./resources/src/views/app/pages/localeConfigs.js":
/*!********************************************************!*\
  !*** ./resources/src/views/app/pages/localeConfigs.js ***!
  \********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "localeConfigs": () => (/* binding */ localeConfigs),
/* harmony export */   "styles": () => (/* binding */ styles)
/* harmony export */ });
var localeConfigs = {
  fa: {
    calendar: "jalali",
    // "jalali" | "gregorian"
    weekdays: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
    months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
    dir: {
      input: "rtl",
      picker: "rtl"
    },
    translations: {
      label: "شمسی",
      picker: "تقویم شمسی",
      prevMonth: "ماه قبل",
      nextMonth: "ماه بعد",
      now: "هم اکنون",
      submit: "تایید"
    },
    inputFormat: "jYYYY/jMM/jDD",
    displayFormat: "jD jMMMM"
  }
};
var styles = {
  "primary-color": "#a78bfb",
  "secondary-color": "#ddd6fe",
  "in-range-background": "#ddd6fe"
};

/***/ }),

/***/ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css":
/*!******************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css ***!
  \******************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../../../../node_modules/css-loader/dist/runtime/api.js */ "./node_modules/css-loader/dist/runtime/api.js");
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__);
// Imports

var ___CSS_LOADER_EXPORT___ = _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default()(function(i){return i[1]});
// Module
___CSS_LOADER_EXPORT___.push([module.id, "\r\n/* SCREEN STYLES ONLY - These won't affect print */\n.print-container[data-v-7748b78f] {\r\n  background: white;\r\n  padding: 20px;\r\n  max-width: 800px;\r\n  margin: 0 auto;\r\n  border: 1px solid #ddd;\r\n  border-radius: 5px;\n}\n.company-header[data-v-7748b78f] {\r\n  text-align: center;\r\n  padding-bottom: 15px;\r\n  border-bottom: 2px solid #007bff;\r\n  margin-bottom: 20px;\n}\n.company-name[data-v-7748b78f] {\r\n  font-size: 28px;\r\n  font-weight: bold;\r\n  color: #333;\r\n  margin-bottom: 5px;\n}\n.company-slogan[data-v-7748b78f] {\r\n  font-size: 16px;\r\n  color: #666;\r\n  font-style: italic;\r\n  margin-bottom: 15px;\n}\n.print-info[data-v-7748b78f] {\r\n  font-size: 14px;\r\n  color: #666;\n}\n.document-title[data-v-7748b78f] {\r\n  text-align: center;\r\n  margin: 20px 0;\n}\n.document-title h2[data-v-7748b78f] {\r\n  font-size: 24px;\r\n  color: #333;\n}\n.details-section[data-v-7748b78f] {\r\n  border: 1px solid #ddd;\r\n  padding: 15px;\r\n  margin-bottom: 20px;\r\n  border-radius: 5px;\n}\n.details-section h3[data-v-7748b78f] {\r\n  color: #007bff;\r\n  margin-bottom: 15px;\r\n  padding-bottom: 8px;\r\n  border-bottom: 1px solid #eee;\n}\n.details-grid[data-v-7748b78f] {\r\n  display: grid;\r\n  grid-template-columns: 1fr 1fr;\r\n  gap: 15px;\n}\n.detail-column[data-v-7748b78f] {\r\n  display: flex;\r\n  flex-direction: column;\r\n  gap: 8px;\n}\n.detail-row[data-v-7748b78f] {\r\n  padding: 5px 0;\r\n  border-bottom: 1px dotted #eee;\n}\n.description[data-v-7748b78f] {\r\n  margin-top: 15px;\r\n  padding-top: 15px;\r\n  border-top: 1px solid #eee;\n}\n.creator[data-v-7748b78f] {\r\n  margin-top: 15px;\r\n  padding-top: 15px;\r\n  border-top: 1px solid #eee;\n}\n.journey-logs-section[data-v-7748b78f] {\r\n  border: 1px solid #ddd;\r\n  padding: 15px;\r\n  margin-bottom: 20px;\r\n  border-radius: 5px;\n}\n.journey-logs-section h3[data-v-7748b78f] {\r\n  color: #17a2b8;\r\n  margin-bottom: 15px;\r\n  padding-bottom: 8px;\r\n  border-bottom: 1px solid #eee;\n}\n.journey-table[data-v-7748b78f] {\r\n  width: 100%;\r\n  border-collapse: collapse;\n}\n.journey-table th[data-v-7748b78f] {\r\n  background: #f8f9fa;\r\n  padding: 10px;\r\n  text-align: left;\r\n  border: 1px solid #dee2e6;\n}\n.journey-table td[data-v-7748b78f] {\r\n  padding: 8px 10px;\r\n  border: 1px solid #dee2e6;\n}\n.no-logs[data-v-7748b78f] {\r\n  text-align: center;\r\n  padding: 20px;\r\n  color: #666;\r\n  font-style: italic;\r\n  border: 1px dashed #ddd;\r\n  margin: 20px 0;\n}\r\n\r\n/* Status badges for screen */\n.status-badge[data-v-7748b78f] {\r\n  display: inline-block;\r\n  padding: 4px 10px;\r\n  font-size: 12px;\r\n  font-weight: bold;\r\n  border-radius: 4px;\r\n  margin-left: 8px;\n}\n.status-pending[data-v-7748b78f] { background: #ffc107; color: #000;\n}\n.status-departured[data-v-7748b78f] { background: #17a2b8; color: white;\n}\n.status-arrived[data-v-7748b78f] { background: #28a745; color: white;\n}\n.status-delayed[data-v-7748b78f] { background: #dc3545; color: white;\n}\n.status-cancelled[data-v-7748b78f] { background: #6c757d; color: white;\n}\n.status-completed[data-v-7748b78f] { background: #007bff; color: white;\n}\n.status-default[data-v-7748b78f] { background: #6c757d; color: white;\n}\r\n\r\n/* Print button */\n.print-button-container[data-v-7748b78f] {\r\n  text-align: center;\r\n  margin-top: 20px;\r\n  padding-top: 20px;\r\n  border-top: 1px solid #ddd;\n}\n.print-button[data-v-7748b78f] {\r\n  background: #007bff;\r\n  color: white;\r\n  border: none;\r\n  padding: 10px 20px;\r\n  border-radius: 4px;\r\n  cursor: pointer;\r\n  font-size: 16px;\n}\n.print-button[data-v-7748b78f]:hover {\r\n  background: #0056b3;\n}\r\n\r\n/* Hide print button when printing */\n@media print {\n.d-print-none[data-v-7748b78f] {\r\n    display: none !important;\n}\r\n  \r\n  /* This ensures our screen styles don't interfere with print */\n.print-container[data-v-7748b78f] {\r\n    border: none !important;\r\n    padding: 0 !important;\r\n    max-width: none !important;\n}\n}\r\n", ""]);
// Exports
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (___CSS_LOADER_EXPORT___);


/***/ }),

/***/ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../../../../node_modules/css-loader/dist/runtime/api.js */ "./node_modules/css-loader/dist/runtime/api.js");
/* harmony import */ var _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0__);
// Imports

var ___CSS_LOADER_EXPORT___ = _node_modules_css_loader_dist_runtime_api_js__WEBPACK_IMPORTED_MODULE_0___default()(function(i){return i[1]});
// Module
___CSS_LOADER_EXPORT___.push([module.id, "\r\n/* Timeline styling */\n.timeline-item[data-v-32da98c4] {\r\n  position: relative;\n}\n.timeline-item[data-v-32da98c4]:not(:last-child):after {\r\n  content: '';\r\n  position: absolute;\r\n  left: 16px;\r\n  top: 30px;\r\n  bottom: -20px;\r\n  width: 2px;\r\n  background-color: #e9ecef;\r\n  z-index: 1;\n}\n.timeline-dot[data-v-32da98c4] {\r\n  width: 32px;\r\n  height: 32px;\r\n  border-radius: 50%;\r\n  display: flex;\r\n  align-items: center;\r\n  justify-content: center;\r\n  color: white;\r\n  z-index: 2;\r\n  position: relative;\n}\n.timeline-dot-warning[data-v-32da98c4] {\r\n  background-color: #ffc107;\r\n  border: 2px solid #ffc107;\n}\n.timeline-dot-info[data-v-32da98c4] {\r\n  background-color: #17a2b8;\r\n  border: 2px solid #17a2b8;\n}\n.timeline-dot-success[data-v-32da98c4] {\r\n  background-color: #28a745;\r\n  border: 2px solid #28a745;\n}\n.timeline-dot-danger[data-v-32da98c4] {\r\n  background-color: #dc3545;\r\n  border: 2px solid #dc3545;\n}\n.timeline-dot-secondary[data-v-32da98c4] {\r\n  background-color: #6c757d;\r\n  border: 2px solid #6c757d;\n}\r\n\r\n/* Progress container */\n.journey-progress-container[data-v-32da98c4] {\r\n  background: #f8f9fa;\r\n  border-radius: 8px;\n}\r\n\r\n/* Table styling */\n.table th[data-v-32da98c4] {\r\n  background-color: #f8f9fa;\r\n  border-top: none;\n}\n.table td[data-v-32da98c4] {\r\n  vertical-align: middle;\n}\r\n\r\n/* Responsive adjustments */\n@media (max-width: 768px) {\n.table-responsive[data-v-32da98c4] {\r\n    font-size: 0.9rem;\n}\n.btn-group-sm .btn[data-v-32da98c4] {\r\n    padding: 0.25rem 0.5rem;\n}\n}\r\n", ""]);
// Exports
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (___CSS_LOADER_EXPORT___);


/***/ }),

/***/ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! !../../../../../../node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js */ "./node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js");
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_style_index_0_id_7748b78f_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! !!../../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css */ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css");

            

var options = {};

options.insert = "head";
options.singleton = false;

var update = _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default()(_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_style_index_0_id_7748b78f_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"], options);



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_style_index_0_id_7748b78f_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"].locals || {});

/***/ }),

/***/ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! !../../../../../../node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js */ "./node_modules/style-loader/dist/runtime/injectStylesIntoStyleTag.js");
/* harmony import */ var _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_style_index_0_id_32da98c4_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! !!../../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css */ "./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css");

            

var options = {};

options.insert = "head";
options.singleton = false;

var update = _node_modules_style_loader_dist_runtime_injectStylesIntoStyleTag_js__WEBPACK_IMPORTED_MODULE_0___default()(_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_style_index_0_id_32da98c4_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"], options);



/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_style_index_0_id_32da98c4_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_1__["default"].locals || {});

/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_journey_log.vue":
/*!***********************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_journey_log.vue ***!
  \***********************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./create_journey_log.vue?vue&type=template&id=f4fe00b8 */ "./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8");
/* harmony import */ var _create_journey_log_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./create_journey_log.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! !../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */
;
var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _create_journey_log_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__.render,
  _create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/transits/create_journey_log.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_transit.vue":
/*!*******************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_transit.vue ***!
  \*******************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./create_transit.vue?vue&type=template&id=2b3697b2 */ "./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2");
/* harmony import */ var _create_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./create_transit.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! !../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */
;
var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _create_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__.render,
  _create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/transits/create_transit.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/transits/index_transits.vue":
/*!*******************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/index_transits.vue ***!
  \*******************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./index_transits.vue?vue&type=template&id=6c876d22 */ "./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22");
/* harmony import */ var _index_transits_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./index_transits.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! !../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */
;
var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _index_transits_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__.render,
  _index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/transits/index_transits.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/transits/print_transit.vue":
/*!******************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/print_transit.vue ***!
  \******************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./print_transit.vue?vue&type=template&id=7748b78f&scoped=true */ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true");
/* harmony import */ var _print_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./print_transit.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js");
/* harmony import */ var _print_transit_vue_vue_type_style_index_0_id_7748b78f_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css */ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! !../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");



;


/* normalize component */

var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _print_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render,
  _print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  "7748b78f",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/transits/print_transit.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/transits/show_journey_logs.vue":
/*!**********************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/show_journey_logs.vue ***!
  \**********************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true */ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true");
/* harmony import */ var _show_journey_logs_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./show_journey_logs.vue?vue&type=script&lang=js */ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js");
/* harmony import */ var _show_journey_logs_vue_vue_type_style_index_0_id_32da98c4_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css */ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! !../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");



;


/* normalize component */

var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _show_journey_logs_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render,
  _show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  "32da98c4",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/src/views/app/pages/transits/show_journey_logs.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js":
/*!***********************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js ***!
  \***********************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_create_journey_log_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./create_journey_log.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_create_journey_log_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js":
/*!*******************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js ***!
  \*******************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_create_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./create_transit.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_create_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js":
/*!*******************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js ***!
  \*******************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_index_transits_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./index_transits.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_index_transits_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js":
/*!******************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js ***!
  \******************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./print_transit.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js":
/*!**********************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js ***!
  \**********************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./show_journey_logs.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8":
/*!*****************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8 ***!
  \*****************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_journey_log_vue_vue_type_template_id_f4fe00b8__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./create_journey_log.vue?vue&type=template&id=f4fe00b8 */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_journey_log.vue?vue&type=template&id=f4fe00b8");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2":
/*!*************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2 ***!
  \*************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_create_transit_vue_vue_type_template_id_2b3697b2__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./create_transit.vue?vue&type=template&id=2b3697b2 */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/create_transit.vue?vue&type=template&id=2b3697b2");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22":
/*!*************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22 ***!
  \*************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_index_transits_vue_vue_type_template_id_6c876d22__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./index_transits.vue?vue&type=template&id=6c876d22 */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/index_transits.vue?vue&type=template&id=6c876d22");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true":
/*!************************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true ***!
  \************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_template_id_7748b78f_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./print_transit.vue?vue&type=template&id=7748b78f&scoped=true */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=template&id=7748b78f&scoped=true");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true":
/*!****************************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true ***!
  \****************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_template_id_32da98c4_scoped_true__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=template&id=32da98c4&scoped=true");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css":
/*!**************************************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css ***!
  \**************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_dist_cjs_js_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_print_transit_vue_vue_type_style_index_0_id_7748b78f_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader/dist/cjs.js!../../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css */ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/print_transit.vue?vue&type=style&index=0&id=7748b78f&scoped=true&lang=css");


/***/ }),

/***/ "./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css":
/*!******************************************************************************************************************************!*\
  !*** ./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css ***!
  \******************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_dist_cjs_js_node_modules_css_loader_dist_cjs_js_clonedRuleSet_8_use_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_dist_cjs_js_clonedRuleSet_8_use_2_node_modules_vue_loader_lib_index_js_vue_loader_options_show_journey_logs_vue_vue_type_style_index_0_id_32da98c4_scoped_true_lang_css__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader/dist/cjs.js!../../../../../../node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!../../../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css */ "./node_modules/style-loader/dist/cjs.js!./node_modules/css-loader/dist/cjs.js??clonedRuleSet-8.use[1]!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/dist/cjs.js??clonedRuleSet-8.use[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/src/views/app/pages/transits/show_journey_logs.vue?vue&type=style&index=0&id=32da98c4&scoped=true&lang=css");


/***/ })

}]);