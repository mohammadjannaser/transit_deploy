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
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/controls/OrbitControls'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/loaders/GLTFLoader'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/EffectComposer'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/RenderPass'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/UnrealBloomPass'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
/* harmony import */ var axios__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! axios */ "./node_modules/axios/index.js");
/* harmony import */ var axios__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(axios__WEBPACK_IMPORTED_MODULE_1__);
Object(function webpackMissingModule() { var e = new Error("Cannot find module 'chart.js/auto'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());








/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  metaInfo: {
    title: "3D Transit Dashboard"
  },
  data: function data() {
    return {
      currentLang: "",
      isLoading: true,
      currentUser: {
        logo: "logo.png"
      },
      // View Settings
      viewMode: '3d',
      animationsPaused: false,
      labelsVisible: true,
      selectedJourney: null,
      // Time
      currentTime: '',
      lastUpdated: '',
      // Three.js
      scene: null,
      camera: null,
      renderer: null,
      controls: null,
      composer: null,
      vehicles: new Map(),
      routes: new Map(),
      // Statistics
      statistics: [{
        title: 'Active Journeys',
        value: '24',
        icon: 'fas fa-truck-moving',
        change: '+12%',
        trend: 'positive',
        "class": 'stat-primary'
      }, {
        title: 'On-Time Rate',
        value: '96.5%',
        icon: 'fas fa-clock',
        change: '+2.3%',
        trend: 'positive',
        "class": 'stat-success'
      }, {
        title: 'Avg Speed',
        value: '68 km/h',
        icon: 'fas fa-tachometer-alt',
        change: '-1.2%',
        trend: 'negative',
        "class": 'stat-warning'
      }, {
        title: 'Fuel Efficiency',
        value: '8.2 L/100km',
        icon: 'fas fa-gas-pump',
        change: '+5.7%',
        trend: 'positive',
        "class": 'stat-info'
      }],
      activities: [{
        id: 1,
        title: 'Journey #TRK-789 departed from Warehouse A',
        time: '2 min ago',
        type: 'departure',
        icon: 'fas fa-play'
      }, {
        id: 2,
        title: 'Vehicle #VH-456 arrived at Distribution Center',
        time: '5 min ago',
        type: 'arrival',
        icon: 'fas fa-flag-checkered'
      }, {
        id: 3,
        title: 'Route optimization completed for Journey #TRK-123',
        time: '12 min ago',
        type: 'optimization',
        icon: 'fas fa-route'
      }, {
        id: 4,
        title: 'Weather alert: Fog expected on Route B',
        time: '25 min ago',
        type: 'alert',
        icon: 'fas fa-exclamation-triangle'
      }],
      metrics: [{
        name: 'Route Efficiency',
        value: '94%',
        percentage: 94
      }, {
        name: 'Load Utilization',
        value: '87%',
        percentage: 87
      }, {
        name: 'Fuel Consumption',
        value: '8.2 L/km',
        percentage: 82
      }, {
        name: 'Driver Safety',
        value: '98%',
        percentage: 98
      }],
      // Journey Data
      journeys: [],
      // System
      connectionStatus: 'connected',
      activeVehicles: 0,
      metricsChart: null
    };
  },
  computed: {
    // Add computed properties if needed
  },
  mounted: function mounted() {
    this.initTime();
    this.GetElementsPos();
    this.setupEventListeners();
  },
  beforeDestroy: function beforeDestroy() {
    this.cleanupThreeJS();
    if (this.metricsChart) {
      this.metricsChart.destroy();
    }
  },
  methods: {
    // ================= TIME & INITIALIZATION =================
    initTime: function initTime() {
      var _this = this;
      var now = new Date();
      this.currentTime = now.toLocaleTimeString();
      this.lastUpdated = now.toLocaleString();

      // Update time every second
      setInterval(function () {
        var now = new Date();
        _this.currentTime = now.toLocaleTimeString();
      }, 1000);
    },
    setupEventListeners: function setupEventListeners() {
      window.addEventListener('resize', this.onWindowResize);
    },
    // ================= JOURNEY METHODS =================
    getJourneyIcon: function getJourneyIcon(type) {
      var icons = {
        'truck': 'fas fa-truck',
        'ship': 'fas fa-ship',
        'plane': 'fas fa-plane',
        'train': 'fas fa-train',
        'default': 'fas fa-route'
      };
      return icons[type] || icons["default"];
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
        pending: 'Pending',
        departured: 'In Transit',
        arrived: 'Arrived',
        delayed: 'Delayed',
        cancelled: 'Cancelled'
      };
      return statusMap[status] || status;
    },
    getProgressBarClass: function getProgressBarClass(status) {
      var classes = {
        pending: 'bg-warning',
        departured: 'bg-info',
        arrived: 'bg-success',
        delayed: 'bg-danger',
        cancelled: 'bg-secondary'
      };
      return classes[status] || 'bg-secondary';
    },
    getJourneyProgress: function getJourneyProgress(journey) {
      if (!journey.stations || journey.stations.length === 0) return 0;
      var totalStations = journey.stations.length;
      var currentStation = journey.current_station_order || 0;
      return currentStation / totalStations * 100;
    },
    getSelectedJourneyData: function getSelectedJourneyData() {
      var _this2 = this;
      return this.journeys.find(function (j) {
        return j.id === _this2.selectedJourney;
      });
    },
    calculateETA: function calculateETA(journey) {
      // Simple ETA calculation
      var now = new Date();
      var eta = new Date(now.getTime() + 2 * 60 * 60 * 1000); // Add 2 hours
      return eta.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
      });
    },
    getTimelineIcon: function getTimelineIcon(order, journey) {
      if (order < journey.current_station_order) return 'fas fa-check-circle';
      if (order === journey.current_station_order) return 'fas fa-play-circle';
      return 'fas fa-clock';
    },
    // ================= 3D VISUALIZATION METHODS =================
    init3DScene: function init3DScene() {
      // Create scene
      this.scene = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())();
      this.scene.fog = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0x000022, 10, 100);

      // Create camera
      this.camera = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(60, this.$refs.threeContainer.clientWidth / this.$refs.threeContainer.clientHeight, 0.1, 1000);
      this.camera.position.set(20, 15, 20);

      // Create renderer
      this.renderer = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        antialias: true,
        alpha: true,
        powerPreference: "high-performance"
      });
      this.renderer.setSize(this.$refs.threeContainer.clientWidth, this.$refs.threeContainer.clientHeight);
      this.renderer.shadowMap.enabled = true;
      this.renderer.shadowMap.type = Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
      this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

      // Add renderer to DOM
      this.$refs.threeContainer.appendChild(this.renderer.domElement);

      // Add OrbitControls
      this.controls = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/controls/OrbitControls'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(this.camera, this.renderer.domElement);
      this.controls.enableDamping = true;
      this.controls.dampingFactor = 0.05;
      this.controls.minDistance = 10;
      this.controls.maxDistance = 100;
      this.controls.maxPolarAngle = Math.PI / 2;

      // Setup lighting
      this.setupLighting();

      // Create ground plane
      this.createGround();

      // Setup post-processing
      this.setupPostProcessing();

      // Create routes and vehicles
      this.createRoutes();
      this.createVehicles();

      // Start animation loop
      this.animate();
    },
    setupLighting: function setupLighting() {
      // Ambient light
      var ambientLight = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0x404040, 0.6);
      this.scene.add(ambientLight);

      // Directional light (sun)
      var directionalLight = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0xffffff, 1);
      directionalLight.position.set(50, 50, 50);
      directionalLight.castShadow = true;
      directionalLight.shadow.mapSize.width = 2048;
      directionalLight.shadow.mapSize.height = 2048;
      directionalLight.shadow.camera.near = 0.5;
      directionalLight.shadow.camera.far = 500;
      directionalLight.shadow.camera.left = -100;
      directionalLight.shadow.camera.right = 100;
      directionalLight.shadow.camera.top = 100;
      directionalLight.shadow.camera.bottom = -100;
      this.scene.add(directionalLight);

      // Hemisphere light for sky/ground color
      var hemisphereLight = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0x87CEEB, 0x228B22, 0.3);
      this.scene.add(hemisphereLight);

      // Add some point lights for interest
      var pointLight1 = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0xff6600, 0.5, 100);
      pointLight1.position.set(20, 10, 0);
      this.scene.add(pointLight1);
      var pointLight2 = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0x0066ff, 0.5, 100);
      pointLight2.position.set(-20, 10, 20);
      this.scene.add(pointLight2);
    },
    createGround: function createGround() {
      // Create terrain geometry
      var geometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(200, 200, 64, 64);

      // Create a simple height variation
      var vertices = geometry.attributes.position.array;
      for (var i = 0; i < vertices.length; i += 3) {
        var x = vertices[i];
        var z = vertices[i + 2];
        // Add some hills
        vertices[i + 1] = Math.sin(x * 0.05) * Math.cos(z * 0.05) * 3;
      }
      geometry.computeVertexNormals();

      // Create material with gradient texture
      var material = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: 0x3a7c3a,
        roughness: 0.8,
        metalness: 0.2
      });
      var ground = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(geometry, material);
      ground.rotation.x = -Math.PI / 2;
      ground.receiveShadow = true;
      this.scene.add(ground);

      // Add a grid helper for reference
      var gridHelper = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(200, 20, 0x444444, 0x222222);
      gridHelper.position.y = 0.1;
      this.scene.add(gridHelper);
    },
    createRoutes: function createRoutes() {
      var _this3 = this;
      this.journeys.forEach(function (journey, index) {
        if (!journey.stations || journey.stations.length < 2) return;

        // Create curve through stations
        var points = [];
        var numStations = journey.stations.length;
        journey.stations.forEach(function (stop, i) {
          // Distribute stations in a circular pattern
          var angle = i / numStations * Math.PI * 2;
          var radius = 30 + index * 10;
          var x = Math.cos(angle) * radius;
          var z = Math.sin(angle) * radius;
          var y = Math.sin(angle * 2) * 5 + 2; // Add some elevation

          points.push(new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(x, y, z));

          // Create station marker
          _this3.createStationMarker(x, y, z, stop.name);
        });

        // Create CatmullRom curve for smooth path
        var curve = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(points);
        curve.closed = false;

        // Create tube geometry for the route
        var tubeGeometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(curve, 64, 0.5, 8, false);
        var material = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
          color: _this3.getRouteColor(journey.status),
          emissive: _this3.getRouteColor(journey.status),
          emissiveIntensity: 0.2,
          transparent: true,
          opacity: 0.8,
          side: Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())
        });
        var tube = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(tubeGeometry, material);
        _this3.scene.add(tube);

        // Store curve for vehicle movement
        _this3.routes.set(journey.id, {
          curve: curve,
          tube: tube,
          progress: (journey.current_station_order || 0) / numStations
        });
      });
    },
    createStationMarker: function createStationMarker(x, y, z, name) {
      // Create station building
      var geometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(2, 4, 2);
      var material = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: 0x4a90e2,
        metalness: 0.3,
        roughness: 0.4
      });
      var building = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(geometry, material);
      building.position.set(x, y + 2, z);
      building.castShadow = true;
      building.receiveShadow = true;
      this.scene.add(building);

      // Add a light on top
      var light = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0xffaa00, 0.5, 10);
      light.position.set(x, y + 4, z);
      this.scene.add(light);

      // Create label (if labels are visible)
      if (this.labelsVisible) {
        this.createLabel(x, y + 5, z, name);
      }
    },
    createLabel: function createLabel(x, y, z, text) {
      // Create a canvas for the label
      var canvas = document.createElement('canvas');
      var context = canvas.getContext('2d');
      canvas.width = 256;
      canvas.height = 128;

      // Draw label background
      context.fillStyle = 'rgba(0, 0, 0, 0.7)';
      context.fillRect(0, 0, canvas.width, canvas.height);

      // Draw text
      context.font = 'bold 24px Arial';
      context.fillStyle = 'white';
      context.textAlign = 'center';
      context.textBaseline = 'middle';
      context.fillText(text, canvas.width / 2, canvas.height / 2);

      // Create texture from canvas
      var texture = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(canvas);
      var material = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        map: texture,
        transparent: true
      });
      var sprite = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(material);
      sprite.position.set(x, y, z);
      sprite.scale.set(10, 5, 1);
      this.scene.add(sprite);
    },
    createVehicles: function createVehicles() {
      var _this4 = this;
      this.journeys.forEach(function (journey) {
        var route = _this4.routes.get(journey.id);
        if (!route) return;

        // Create vehicle based on journey type
        _this4.createVehicle(journey, route);
      });
    },
    createVehicle: function createVehicle(journey, route) {
      // For now, create a simple 3D vehicle
      // In production, you would load a GLTF model

      var color = this.getVehicleColor(journey.status);

      // Create vehicle body
      var bodyGeometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(1.5, 0.8, 3);
      var bodyMaterial = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: color,
        metalness: 0.5,
        roughness: 0.3
      });
      var body = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(bodyGeometry, bodyMaterial);

      // Create vehicle cabin
      var cabinGeometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(1.2, 0.8, 1.5);
      var cabinMaterial = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: 0x333333,
        metalness: 0.8,
        roughness: 0.2
      });
      var cabin = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(cabinGeometry, cabinMaterial);
      cabin.position.y = 0.8;
      cabin.position.z = -0.5;

      // Create wheels
      var wheelGeometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0.3, 0.3, 0.2, 8);
      var wheelMaterial = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: 0x111111,
        metalness: 0.9,
        roughness: 0.1
      });
      var wheels = [];
      var wheelPositions = [{
        x: -0.6,
        y: -0.4,
        z: 1
      }, {
        x: 0.6,
        y: -0.4,
        z: 1
      }, {
        x: -0.6,
        y: -0.4,
        z: -1
      }, {
        x: 0.6,
        y: -0.4,
        z: -1
      }];
      wheelPositions.forEach(function (pos) {
        var wheel = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(wheelGeometry, wheelMaterial);
        wheel.rotation.z = Math.PI / 2;
        wheel.position.set(pos.x, pos.y, pos.z);
        wheels.push(wheel);
      });

      // Group all parts together
      var vehicle = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())();
      vehicle.add(body);
      vehicle.add(cabin);
      wheels.forEach(function (wheel) {
        return vehicle.add(wheel);
      });

      // Position vehicle on route
      var progress = route.progress;
      var point = route.curve.getPoint(progress);
      var tangent = route.curve.getTangent(progress);
      vehicle.position.copy(point);
      vehicle.lookAt(point.clone().add(tangent));

      // Add glow effect
      var glowGeometry = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(0.8, 16, 16);
      var glowMaterial = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())({
        color: color,
        transparent: true,
        opacity: 0.3
      });
      var glow = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(glowGeometry, glowMaterial);
      glow.position.y = 0.5;
      vehicle.add(glow);
      this.scene.add(vehicle);

      // Store vehicle reference
      this.vehicles.set(journey.id, {
        object: vehicle,
        route: route,
        progress: progress,
        wheels: wheels
      });
    },
    getRouteColor: function getRouteColor(status) {
      var colors = {
        pending: 0xff9900,
        departured: 0x0066ff,
        arrived: 0x00cc00,
        delayed: 0xff3300,
        cancelled: 0x666666
      };
      return colors[status] || 0x0066ff;
    },
    getVehicleColor: function getVehicleColor(status) {
      var colors = {
        pending: 0xffaa00,
        departured: 0x0088ff,
        arrived: 0x00aa00,
        delayed: 0xff5500,
        cancelled: 0x888888
      };
      return colors[status] || 0x0088ff;
    },
    setupPostProcessing: function setupPostProcessing() {
      this.composer = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/EffectComposer'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(this.renderer);
      var renderPass = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/RenderPass'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(this.scene, this.camera);
      this.composer.addPass(renderPass);

      // Add bloom effect for glowing elements
      var bloomPass = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three/examples/jsm/postprocessing/UnrealBloomPass'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(window.innerWidth, window.innerHeight), 1.5,
      // strength
      0.4,
      // radius
      0.85 // threshold
      );

      this.composer.addPass(bloomPass);
    },
    animate: function animate() {
      requestAnimationFrame(this.animate);
      if (!this.animationsPaused) {
        // Update vehicle positions
        this.updateVehicles();

        // Rotate wheels
        this.rotateWheels();

        // Update controls
        if (this.controls) {
          this.controls.update();
        }
      }

      // Render scene
      if (this.composer) {
        this.composer.render();
      } else if (this.renderer && this.scene && this.camera) {
        this.renderer.render(this.scene, this.camera);
      }
    },
    updateVehicles: function updateVehicles() {
      var _this5 = this;
      this.vehicles.forEach(function (vehicleData, journeyId) {
        if (!_this5.animationsPaused) {
          // Increment progress
          vehicleData.progress += 0.001;
          if (vehicleData.progress > 1) vehicleData.progress = 0;

          // Get new position on curve
          var point = vehicleData.route.curve.getPoint(vehicleData.progress);
          var tangent = vehicleData.route.curve.getTangent(vehicleData.progress);

          // Update vehicle position and rotation
          vehicleData.object.position.copy(point);
          vehicleData.object.lookAt(point.clone().add(tangent));
        }
      });
    },
    rotateWheels: function rotateWheels() {
      var _this6 = this;
      this.vehicles.forEach(function (vehicleData) {
        if (!_this6.animationsPaused && vehicleData.wheels) {
          vehicleData.wheels.forEach(function (wheel) {
            wheel.rotation.x += 0.1;
          });
        }
      });
    },
    // ================= UI CONTROLS =================
    toggleViewMode: function toggleViewMode() {
      var _this7 = this;
      this.viewMode = this.viewMode === '3d' ? '2d' : '3d';
      if (this.viewMode === '3d') {
        this.$nextTick(function () {
          _this7.init3DScene();
          _this7.initMetricsChart();
        });
      }
    },
    toggleAnimation: function toggleAnimation() {
      this.animationsPaused = !this.animationsPaused;
    },
    toggleLabels: function toggleLabels() {
      this.labelsVisible = !this.labelsVisible;
      // Update all labels in scene
      // Implementation depends on how you manage labels
    },
    rotateView: function rotateView(direction) {
      if (this.controls) {
        var angle = direction === 'left' ? Math.PI / 8 : -Math.PI / 8;
        this.controls.rotateLeft(angle);
      }
    },
    resetView: function resetView() {
      if (this.camera && this.controls) {
        this.camera.position.set(20, 15, 20);
        this.camera.lookAt(0, 0, 0);
        this.controls.update();
      }
    },
    selectJourney: function selectJourney(journeyId) {
      this.selectedJourney = journeyId;

      // Focus camera on selected journey
      if (this.viewMode === '3d' && this.vehicles.has(journeyId)) {
        var vehicle = this.vehicles.get(journeyId).object;
        this.camera.position.copy(vehicle.position).add(new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'three'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(10, 10, 10));
        this.controls.target.copy(vehicle.position);
      }
    },
    // ================= CHART METHODS =================
    initMetricsChart: function initMetricsChart() {
      if (this.metricsChart) {
        this.metricsChart.destroy();
      }
      var ctx = this.$refs.metricsChart;
      if (!ctx) return;
      this.metricsChart = new Object(function webpackMissingModule() { var e = new Error("Cannot find module 'chart.js/auto'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())(ctx, {
        type: 'doughnut',
        data: {
          labels: ['On Time', 'Delayed', 'In Transit', 'Completed'],
          datasets: [{
            data: [65, 10, 20, 5],
            backgroundColor: ['#00cc00', '#ff3300', '#0066ff', '#9933ff'],
            borderWidth: 2,
            borderColor: '#1a1a2e'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: '#ffffff',
                font: {
                  size: 11
                }
              }
            }
          },
          cutout: '70%'
        }
      });
    },
    // ================= UTILITY METHODS =================
    onWindowResize: function onWindowResize() {
      if (this.camera && this.renderer && this.$refs.threeContainer) {
        this.camera.aspect = this.$refs.threeContainer.clientWidth / this.$refs.threeContainer.clientHeight;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(this.$refs.threeContainer.clientWidth, this.$refs.threeContainer.clientHeight);
        if (this.composer) {
          this.composer.setSize(this.$refs.threeContainer.clientWidth, this.$refs.threeContainer.clientHeight);
        }
      }
    },
    cleanupThreeJS: function cleanupThreeJS() {
      if (this.renderer) {
        this.renderer.dispose();
        this.renderer.forceContextLoss();
        if (this.$refs.threeContainer && this.renderer.domElement) {
          this.$refs.threeContainer.removeChild(this.renderer.domElement);
        }
      }
      if (this.scene) {
        this.scene.traverse(function (object) {
          if (object.geometry) object.geometry.dispose();
          if (object.material) {
            if (Array.isArray(object.material)) {
              object.material.forEach(function (material) {
                return material.dispose();
              });
            } else {
              object.material.dispose();
            }
          }
        });
      }
      window.removeEventListener('resize', this.onWindowResize);
    },
    // ================= API METHODS =================
    GetElementsPos: function GetElementsPos() {
      var _this8 = this;
      axios__WEBPACK_IMPORTED_MODULE_1___default().get("getScreenData").then(function (response) {
        console.log("Response data:", response.data);
        _this8.journeys = response.data.data || [];
        _this8.activeVehicles = _this8.journeys.filter(function (j) {
          return j.status === 'departured';
        }).length;

        // Initialize 3D scene after data loads
        _this8.$nextTick(function () {
          if (_this8.viewMode === '3d') {
            _this8.init3DScene();
          }
          _this8.initMetricsChart();
        });
        _this8.isLoading = false;
      })["catch"](function (error) {
        console.error("Error fetching data:", error);
        _this8.isLoading = false;
      });
    }
  }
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
    staticClass: "pos-page"
  }, [_c("div", {
    staticClass: "container-fluid app-admin-wrap",
    attrs: {
      id: "pos"
    }
  }, [_vm.isLoading ? _c("div", {
    staticClass: "loading-overlay"
  }, [_vm._m(0)]) : _vm._e(), _vm._v(" "), !_vm.isLoading ? _c("div", {
    staticClass: "content-wrapper"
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
      alt: "Logo",
      width: "60",
      height: "60"
    }
  })])], 1), _vm._v(" "), _c("div", {
    staticClass: "header-controls"
  }, [_vm._m(1), _vm._v(" "), _c("div", {
    staticClass: "control-buttons"
  }, [_c("button", {
    staticClass: "btn-control",
    on: {
      click: _vm.toggleViewMode
    }
  }, [_c("i", {
    "class": _vm.viewMode === "3d" ? "fas fa-map" : "fas fa-cube"
  }), _vm._v("\n                            " + _vm._s(_vm.viewMode === "3d" ? "2D View" : "3D View") + "\n                        ")]), _vm._v(" "), _c("button", {
    staticClass: "btn-control",
    on: {
      click: _vm.toggleAnimation
    }
  }, [_c("i", {
    "class": _vm.animationsPaused ? "fas fa-play" : "fas fa-pause"
  }), _vm._v("\n                            " + _vm._s(_vm.animationsPaused ? "Play" : "Pause") + "\n                        ")]), _vm._v(" "), _c("div", {
    staticClass: "clock-display"
  }, [_c("i", {
    staticClass: "fas fa-clock"
  }), _vm._v("\n                            " + _vm._s(_vm.currentTime) + "\n                        ")])])])]), _vm._v(" "), _c("div", {
    staticClass: "dashboard-container"
  }, [_c("div", {
    staticClass: "stats-panel"
  }, [_vm._m(2), _vm._v(" "), _c("div", {
    staticClass: "stats-grid"
  }, _vm._l(_vm.statistics, function (stat) {
    return _c("div", {
      key: stat.title,
      staticClass: "stat-card"
    }, [_c("div", {
      staticClass: "stat-icon",
      "class": stat["class"]
    }, [_c("i", {
      "class": stat.icon
    })]), _vm._v(" "), _c("div", {
      staticClass: "stat-content"
    }, [_c("div", {
      staticClass: "stat-value"
    }, [_vm._v(_vm._s(stat.value))]), _vm._v(" "), _c("div", {
      staticClass: "stat-title"
    }, [_vm._v(_vm._s(stat.title))]), _vm._v(" "), _c("div", {
      staticClass: "stat-change",
      "class": stat.trend
    }, [_c("i", {
      "class": stat.trend === "positive" ? "fas fa-arrow-up" : "fas fa-arrow-down"
    }), _vm._v("\n                                    " + _vm._s(stat.change) + "\n                                ")])])]);
  }), 0), _vm._v(" "), _c("div", {
    staticClass: "activity-feed"
  }, [_vm._m(3), _vm._v(" "), _c("div", {
    staticClass: "feed-content"
  }, _vm._l(_vm.activities, function (activity) {
    return _c("div", {
      key: activity.id,
      staticClass: "activity-item",
      "class": activity.type
    }, [_c("div", {
      staticClass: "activity-icon"
    }, [_c("i", {
      "class": activity.icon
    })]), _vm._v(" "), _c("div", {
      staticClass: "activity-details"
    }, [_c("div", {
      staticClass: "activity-title"
    }, [_vm._v(_vm._s(activity.title))]), _vm._v(" "), _c("div", {
      staticClass: "activity-time"
    }, [_vm._v(_vm._s(activity.time))])])]);
  }), 0)])]), _vm._v(" "), _c("div", {
    staticClass: "visualization-container"
  }, [_vm.viewMode === "3d" ? _c("div", {
    ref: "threeContainer",
    staticClass: "threejs-canvas"
  }) : _c("div", {
    staticClass: "map-container"
  }, [_vm._m(4), _vm._v(" "), _c("div", {
    staticClass: "map-content"
  }, [_c("div", {
    ref: "mapContainer",
    staticClass: "map"
  })])]), _vm._v(" "), _c("div", {
    staticClass: "map-overlay"
  }, [_c("div", {
    staticClass: "overlay-controls"
  }, [_c("button", {
    staticClass: "btn-overlay",
    on: {
      click: function click($event) {
        return _vm.rotateView("left");
      }
    }
  }, [_c("i", {
    staticClass: "fas fa-undo"
  })]), _vm._v(" "), _c("button", {
    staticClass: "btn-overlay",
    on: {
      click: _vm.resetView
    }
  }, [_c("i", {
    staticClass: "fas fa-home"
  })]), _vm._v(" "), _c("button", {
    staticClass: "btn-overlay",
    on: {
      click: function click($event) {
        return _vm.rotateView("right");
      }
    }
  }, [_c("i", {
    staticClass: "fas fa-redo"
  })]), _vm._v(" "), _c("button", {
    staticClass: "btn-overlay",
    on: {
      click: _vm.toggleLabels
    }
  }, [_c("i", {
    "class": _vm.labelsVisible ? "fas fa-eye-slash" : "fas fa-eye"
  })])]), _vm._v(" "), _c("div", {
    staticClass: "journey-selector"
  }, [_c("div", {
    staticClass: "selector-header"
  }, [_c("h5", [_vm._v("Active Journeys")]), _vm._v(" "), _c("span", {
    staticClass: "badge badge-pill badge-primary"
  }, [_vm._v(_vm._s(_vm.journeys.length))])]), _vm._v(" "), _c("div", {
    staticClass: "journey-list"
  }, _vm._l(_vm.journeys, function (journey) {
    return _c("div", {
      key: journey.id,
      staticClass: "journey-item",
      "class": {
        active: _vm.selectedJourney === journey.id
      },
      on: {
        click: function click($event) {
          return _vm.selectJourney(journey.id);
        }
      }
    }, [_c("div", {
      staticClass: "journey-item-icon"
    }, [_c("i", {
      "class": _vm.getJourneyIcon(journey.type)
    })]), _vm._v(" "), _c("div", {
      staticClass: "journey-item-info"
    }, [_c("div", {
      staticClass: "journey-item-title"
    }, [_vm._v(_vm._s(journey.title))]), _vm._v(" "), _c("div", {
      staticClass: "journey-item-status"
    }, [_c("span", {
      staticClass: "badge",
      "class": _vm.getStatusBadgeClass(journey.status)
    }, [_vm._v("\n                                                " + _vm._s(_vm.getStatusText(journey.status)) + "\n                                            ")])])]), _vm._v(" "), _c("div", {
      staticClass: "journey-item-progress"
    }, [_c("div", {
      staticClass: "progress"
    }, [_c("div", {
      staticClass: "progress-bar",
      "class": _vm.getProgressBarClass(journey.status),
      style: {
        width: _vm.getJourneyProgress(journey) + "%"
      }
    })]), _vm._v(" "), _c("div", {
      staticClass: "progress-text"
    }, [_vm._v(_vm._s(Math.round(_vm.getJourneyProgress(journey))) + "%")])])]);
  }), 0)])])]), _vm._v(" "), _c("div", {
    staticClass: "info-panel"
  }, [_vm.selectedJourney ? _c("div", {
    staticClass: "detail-card"
  }, [_c("div", {
    staticClass: "detail-header"
  }, [_c("h4", [_vm._v("Journey Details")]), _vm._v(" "), _c("button", {
    staticClass: "btn-close",
    on: {
      click: function click($event) {
        _vm.selectedJourney = null;
      }
    }
  }, [_c("i", {
    staticClass: "fas fa-times"
  })])]), _vm._v(" "), _vm.getSelectedJourneyData() ? _c("div", {
    staticClass: "detail-content"
  }, [_c("div", {
    staticClass: "journey-header"
  }, [_c("div", {
    staticClass: "journey-icon-lg"
  }, [_c("i", {
    "class": _vm.getJourneyIcon(_vm.getSelectedJourneyData().type)
  })]), _vm._v(" "), _c("div", {
    staticClass: "journey-title-lg"
  }, [_c("h5", [_vm._v(_vm._s(_vm.getSelectedJourneyData().title))]), _vm._v(" "), _c("div", {
    staticClass: "journey-meta"
  }, [_c("span", [_c("i", {
    staticClass: "fas fa-hashtag"
  }), _vm._v(" " + _vm._s(_vm.getSelectedJourneyData().id))]), _vm._v(" "), _c("span", [_c("i", {
    staticClass: "fas fa-calendar"
  }), _vm._v(" " + _vm._s(_vm.getSelectedJourneyData().start_date_display))]), _vm._v(" "), _c("span", [_c("i", {
    staticClass: "fas fa-clock"
  }), _vm._v(" " + _vm._s(_vm.getSelectedJourneyData().days_in_transit))])])])]), _vm._v(" "), _c("div", {
    staticClass: "status-display"
  }, [_c("div", {
    staticClass: "status-badge",
    "class": _vm.getStatusBadgeClass(_vm.getSelectedJourneyData().status)
  }, [_vm._v("\n                                    " + _vm._s(_vm.getStatusText(_vm.getSelectedJourneyData().status)) + "\n                                ")]), _vm._v(" "), _c("div", {
    staticClass: "eta-display"
  }, [_c("i", {
    staticClass: "fas fa-flag-checkered"
  }), _vm._v("\n                                    ETA: " + _vm._s(_vm.calculateETA(_vm.getSelectedJourneyData())) + "\n                                ")])]), _vm._v(" "), _c("div", {
    staticClass: "timeline"
  }, _vm._l(_vm.getSelectedJourneyData().stations, function (stop, index) {
    return _c("div", {
      key: stop.order,
      staticClass: "timeline-item",
      "class": {
        completed: stop.order <= _vm.getSelectedJourneyData().current_station_order,
        current: stop.order === _vm.getSelectedJourneyData().current_station_order,
        upcoming: stop.order > _vm.getSelectedJourneyData().current_station_order
      }
    }, [_c("div", {
      staticClass: "timeline-marker"
    }, [_c("i", {
      "class": _vm.getTimelineIcon(stop.order, _vm.getSelectedJourneyData())
    })]), _vm._v(" "), _c("div", {
      staticClass: "timeline-content"
    }, [_c("div", {
      staticClass: "stop-name"
    }, [_vm._v(_vm._s(stop.name))]), _vm._v(" "), stop.estimated_arrival ? _c("div", {
      staticClass: "stop-time"
    }, [_vm._v("\n                                            " + _vm._s(stop.estimated_arrival) + "\n                                        ")]) : _vm._e()])]);
  }), 0), _vm._v(" "), _vm._m(5)]) : _vm._e()]) : _vm._e(), _vm._v(" "), _c("div", {
    staticClass: "metrics-card"
  }, [_vm._m(6), _vm._v(" "), _c("div", {
    staticClass: "metrics-content"
  }, [_c("div", {
    staticClass: "metric-chart"
  }, [_c("canvas", {
    ref: "metricsChart"
  })]), _vm._v(" "), _c("div", {
    staticClass: "metric-list"
  }, _vm._l(_vm.metrics, function (metric) {
    return _c("div", {
      key: metric.name,
      staticClass: "metric-item"
    }, [_c("div", {
      staticClass: "metric-info"
    }, [_c("div", {
      staticClass: "metric-name"
    }, [_vm._v(_vm._s(metric.name))]), _vm._v(" "), _c("div", {
      staticClass: "metric-value"
    }, [_vm._v(_vm._s(metric.value))])]), _vm._v(" "), _c("div", {
      staticClass: "metric-bar"
    }, [_c("div", {
      staticClass: "bar-bg"
    }, [_c("div", {
      staticClass: "bar-fill",
      style: {
        width: metric.percentage + "%"
      }
    })])])]);
  }), 0)])])])]), _vm._v(" "), _c("div", {
    staticClass: "footer"
  }, [_c("div", {
    staticClass: "footer-left"
  }, [_c("span", [_c("i", {
    staticClass: "fas fa-sync-alt"
  }), _vm._v(" Last Updated: " + _vm._s(_vm.lastUpdated))])]), _vm._v(" "), _c("div", {
    staticClass: "footer-center"
  }, [_c("div", {
    staticClass: "connection-status",
    "class": _vm.connectionStatus
  }, [_c("i", {
    staticClass: "fas fa-signal"
  }), _vm._v("\n                        " + _vm._s(_vm.connectionStatus === "connected" ? "Live Connection" : "Offline Mode") + "\n                    ")])]), _vm._v(" "), _c("div", {
    staticClass: "footer-right"
  }, [_c("span", [_c("i", {
    staticClass: "fas fa-map-marker-alt"
  }), _vm._v(" Tracking " + _vm._s(_vm.activeVehicles) + " Active Vehicles")])])])]) : _vm._e()])]);
};
var staticRenderFns = [function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "spinner-border text-primary",
    attrs: {
      role: "status"
    }
  }, [_c("span", {
    staticClass: "sr-only"
  }, [_vm._v("Loading...")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "screen-title"
  }, [_c("h1", [_vm._v("Live Transit Operations")]), _vm._v(" "), _c("p", {
    staticClass: "subtitle"
  }, [_vm._v("Real-time Journey Tracking")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "stats-header"
  }, [_c("h3", [_c("i", {
    staticClass: "fas fa-chart-line"
  }), _vm._v(" Operations Summary")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "feed-header"
  }, [_c("h4", [_c("i", {
    staticClass: "fas fa-bolt"
  }), _vm._v(" Live Activity")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "map-header"
  }, [_c("h4", [_c("i", {
    staticClass: "fas fa-map-marked-alt"
  }), _vm._v(" Route Map Overview")])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "vehicle-stats"
  }, [_c("h6", [_c("i", {
    staticClass: "fas fa-tachometer-alt"
  }), _vm._v(" Vehicle Statistics")]), _vm._v(" "), _c("div", {
    staticClass: "stats-grid-small"
  }, [_c("div", {
    staticClass: "stat-item"
  }, [_c("div", {
    staticClass: "stat-label"
  }, [_vm._v("Speed")]), _vm._v(" "), _c("div", {
    staticClass: "stat-value"
  }, [_vm._v("65 "), _c("small", [_vm._v("km/h")])])]), _vm._v(" "), _c("div", {
    staticClass: "stat-item"
  }, [_c("div", {
    staticClass: "stat-label"
  }, [_vm._v("Distance")]), _vm._v(" "), _c("div", {
    staticClass: "stat-value"
  }, [_vm._v("240 "), _c("small", [_vm._v("km")])])]), _vm._v(" "), _c("div", {
    staticClass: "stat-item"
  }, [_c("div", {
    staticClass: "stat-label"
  }, [_vm._v("Fuel")]), _vm._v(" "), _c("div", {
    staticClass: "stat-value"
  }, [_vm._v("78%")])]), _vm._v(" "), _c("div", {
    staticClass: "stat-item"
  }, [_c("div", {
    staticClass: "stat-label"
  }, [_vm._v("Temp")]), _vm._v(" "), _c("div", {
    staticClass: "stat-value"
  }, [_vm._v("22°C")])])])]);
}, function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "metrics-header"
  }, [_c("h4", [_c("i", {
    staticClass: "fas fa-chart-pie"
  }), _vm._v(" Performance Metrics")])]);
}];
render._withStripped = true;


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
___CSS_LOADER_EXPORT___.push([module.id, "\r\n/* Main Container */\n.pos-page[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);\r\n    min-height: 100vh;\r\n    overflow: hidden;\r\n    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;\n}\n.app-admin-wrap[data-v-4cc49487] {\r\n    padding: 0;\n}\n.loading-overlay[data-v-4cc49487] {\r\n    position: fixed;\r\n    top: 0;\r\n    left: 0;\r\n    right: 0;\r\n    bottom: 0;\r\n    background: rgba(0, 0, 0, 0.9);\r\n    display: flex;\r\n    justify-content: center;\r\n    align-items: center;\r\n    z-index: 9999;\n}\n.spinner-border[data-v-4cc49487] {\r\n    width: 4rem;\r\n    height: 4rem;\n}\r\n\r\n/* Header Styles */\n.main-header[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.9);\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\r\n    padding: 1rem 2rem;\r\n    border-bottom: 1px solid rgba(255, 255, 255, 0.1);\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: space-between;\r\n    position: relative;\r\n    z-index: 100;\n}\n.logo img[data-v-4cc49487] {\r\n    border-radius: 12px;\r\n    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);\r\n    transition: transform 0.3s ease;\n}\n.logo img[data-v-4cc49487]:hover {\r\n    transform: scale(1.05);\n}\n.header-controls[data-v-4cc49487] {\r\n    flex: 1;\r\n    margin: 0 2rem;\n}\n.screen-title h1[data-v-4cc49487] {\r\n    color: #ffffff;\r\n    font-size: 1.8rem;\r\n    font-weight: 700;\r\n    margin: 0;\r\n    background: linear-gradient(45deg, #00d4ff, #0088ff);\r\n    -webkit-background-clip: text;\r\n    -webkit-text-fill-color: transparent;\r\n    text-shadow: 0 2px 10px rgba(0, 212, 255, 0.3);\n}\n.subtitle[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.9rem;\r\n    margin: 0.2rem 0 0 0;\n}\n.control-buttons[data-v-4cc49487] {\r\n    display: flex;\r\n    gap: 1rem;\r\n    align-items: center;\n}\n.btn-control[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #0066ff, #00ccff);\r\n    border: none;\r\n    color: white;\r\n    padding: 0.5rem 1.2rem;\r\n    border-radius: 25px;\r\n    font-size: 0.9rem;\r\n    font-weight: 600;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\r\n    box-shadow: 0 4px 15px rgba(0, 102, 255, 0.3);\n}\n.btn-control[data-v-4cc49487]:hover {\r\n    transform: translateY(-2px);\r\n    box-shadow: 0 6px 20px rgba(0, 102, 255, 0.4);\n}\n.clock-display[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.1);\r\n    padding: 0.5rem 1rem;\r\n    border-radius: 20px;\r\n    color: #ffffff;\r\n    font-size: 0.9rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\r\n\r\n/* Dashboard Layout */\n.dashboard-container[data-v-4cc49487] {\r\n    display: grid;\r\n    grid-template-columns: 280px 1fr 320px;\r\n    gap: 1.5rem;\r\n    padding: 1.5rem;\r\n    height: calc(100vh - 120px);\n}\r\n\r\n/* Stats Panel */\n.stats-panel[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.8);\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\r\n    border-radius: 20px;\r\n    padding: 1.5rem;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);\r\n    overflow-y: auto;\n}\n.stats-header[data-v-4cc49487] {\r\n    color: #ffffff;\r\n    margin-bottom: 1.5rem;\n}\n.stats-header h3[data-v-4cc49487] {\r\n    font-size: 1.2rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.stats-grid[data-v-4cc49487] {\r\n    display: grid;\r\n    gap: 1rem;\r\n    margin-bottom: 2rem;\n}\n.stat-card[data-v-4cc49487] {\r\n    background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));\r\n    border-radius: 15px;\r\n    padding: 1rem;\r\n    border: 1px solid rgba(255, 255, 255, 0.05);\r\n    transition: all 0.3s ease;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1rem;\n}\n.stat-card[data-v-4cc49487]:hover {\r\n    transform: translateY(-3px);\r\n    border-color: rgba(0, 212, 255, 0.3);\r\n    box-shadow: 0 5px 15px rgba(0, 212, 255, 0.2);\n}\n.stat-icon[data-v-4cc49487] {\r\n    width: 50px;\r\n    height: 50px;\r\n    border-radius: 12px;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    font-size: 1.2rem;\n}\n.stat-primary[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #0066ff, #00ccff);\n}\n.stat-success[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #00cc66, #00ff88);\n}\n.stat-warning[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #ff9900, #ffcc00);\n}\n.stat-info[data-v-4cc49487] {\r\n    background: linear-gradient(45deg, #9933ff, #cc66ff);\n}\n.stat-content[data-v-4cc49487] {\r\n    flex: 1;\n}\n.stat-value[data-v-4cc49487] {\r\n    color: #ffffff;\r\n    font-size: 1.5rem;\r\n    font-weight: 700;\r\n    line-height: 1;\n}\n.stat-title[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.8rem;\r\n    margin: 0.2rem 0;\n}\n.stat-change[data-v-4cc49487] {\r\n    font-size: 0.75rem;\r\n    font-weight: 600;\n}\n.stat-change.positive[data-v-4cc49487] {\r\n    color: #00ff88;\n}\n.stat-change.negative[data-v-4cc49487] {\r\n    color: #ff5555;\n}\r\n\r\n/* Activity Feed */\n.activity-feed[data-v-4cc49487] {\r\n    margin-top: 2rem;\n}\n.feed-header[data-v-4cc49487] {\r\n    color: #ffffff;\r\n    margin-bottom: 1rem;\n}\n.feed-header h4[data-v-4cc49487] {\r\n    font-size: 1rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.feed-content[data-v-4cc49487] {\r\n    max-height: 300px;\r\n    overflow-y: auto;\n}\n.activity-item[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 12px;\r\n    padding: 0.8rem;\r\n    margin-bottom: 0.8rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.8rem;\r\n    transition: all 0.3s ease;\n}\n.activity-item[data-v-4cc49487]:hover {\r\n    background: rgba(255, 255, 255, 0.1);\r\n    transform: translateX(5px);\n}\n.activity-icon[data-v-4cc49487] {\r\n    width: 36px;\r\n    height: 36px;\r\n    border-radius: 10px;\r\n    background: rgba(0, 212, 255, 0.1);\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    color: #00d4ff;\n}\n.activity-details[data-v-4cc49487] {\r\n    flex: 1;\n}\n.activity-title[data-v-4cc49487] {\r\n    color: #ffffff;\r\n    font-size: 0.85rem;\r\n    line-height: 1.3;\n}\n.activity-time[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.75rem;\r\n    margin-top: 0.2rem;\n}\r\n\r\n/* Visualization Container */\n.visualization-container[data-v-4cc49487] {\r\n    position: relative;\r\n    background: rgba(10, 10, 20, 0.9);\r\n    border-radius: 20px;\r\n    overflow: hidden;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);\n}\n.threejs-canvas[data-v-4cc49487] {\r\n    width: 100%;\r\n    height: 100%;\r\n    position: absolute;\r\n    top: 0;\r\n    left: 0;\n}\n.map-container[data-v-4cc49487] {\r\n    width: 100%;\r\n    height: 100%;\r\n    background: #1a1a2e;\n}\n.map-header[data-v-4cc49487] {\r\n    background: rgba(0, 0, 0, 0.3);\r\n    padding: 1rem;\r\n    color: white;\n}\n.map-content[data-v-4cc49487] {\r\n    width: 100%;\r\n    height: calc(100% - 60px);\n}\n.map[data-v-4cc49487] {\r\n    width: 100%;\r\n    height: 100%;\r\n    background: linear-gradient(45deg, #1a1a2e, #16213e);\n}\r\n\r\n/* Map Overlay */\n.map-overlay[data-v-4cc49487] {\r\n    position: absolute;\r\n    top: 1rem;\r\n    left: 1rem;\r\n    right: 1rem;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    pointer-events: none;\n}\n.overlay-controls[data-v-4cc49487] {\r\n    display: flex;\r\n    gap: 0.5rem;\r\n    pointer-events: auto;\n}\n.btn-overlay[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.9);\r\n    border: 1px solid rgba(255, 255, 255, 0.2);\r\n    color: white;\r\n    width: 40px;\r\n    height: 40px;\r\n    border-radius: 50%;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\n}\n.btn-overlay[data-v-4cc49487]:hover {\r\n    background: rgba(0, 102, 255, 0.9);\r\n    transform: scale(1.1);\n}\n.journey-selector[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.95);\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\r\n    border-radius: 15px;\r\n    padding: 1rem;\r\n    width: 300px;\r\n    max-height: 400px;\r\n    overflow-y: auto;\r\n    pointer-events: auto;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);\n}\n.selector-header[data-v-4cc49487] {\r\n    color: white;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-bottom: 1rem;\n}\n.selector-header h5[data-v-4cc49487] {\r\n    margin: 0;\r\n    font-size: 1rem;\n}\n.badge[data-v-4cc49487] {\r\n    font-size: 0.7rem;\r\n    padding: 0.3em 0.8em;\n}\n.journey-list[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 0.5rem;\n}\n.journey-item[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 10px;\r\n    padding: 0.8rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.8rem;\r\n    cursor: pointer;\r\n    transition: all 0.3s ease;\r\n    border: 1px solid transparent;\n}\n.journey-item[data-v-4cc49487]:hover {\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-color: rgba(0, 212, 255, 0.3);\n}\n.journey-item.active[data-v-4cc49487] {\r\n    background: rgba(0, 102, 255, 0.2);\r\n    border-color: rgba(0, 102, 255, 0.5);\n}\n.journey-item-icon[data-v-4cc49487] {\r\n    width: 36px;\r\n    height: 36px;\r\n    border-radius: 8px;\r\n    background: linear-gradient(45deg, #0066ff, #00ccff);\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    color: white;\n}\n.journey-item-info[data-v-4cc49487] {\r\n    flex: 1;\n}\n.journey-item-title[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 0.9rem;\r\n    font-weight: 600;\r\n    line-height: 1.2;\n}\n.journey-item-status[data-v-4cc49487] {\r\n    margin-top: 0.2rem;\n}\n.journey-item-progress[data-v-4cc49487] {\r\n    width: 80px;\n}\n.progress[data-v-4cc49487] {\r\n    height: 4px;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 2px;\r\n    overflow: hidden;\r\n    margin-bottom: 0.2rem;\n}\n.progress-bar[data-v-4cc49487] {\r\n    height: 100%;\r\n    transition: width 0.3s ease;\n}\n.progress-text[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.7rem;\r\n    text-align: center;\n}\r\n\r\n/* Info Panel */\n.info-panel[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 1.5rem;\n}\n.detail-card[data-v-4cc49487], .metrics-card[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.9);\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\r\n    border-radius: 20px;\r\n    padding: 1.5rem;\r\n    border: 1px solid rgba(255, 255, 255, 0.1);\r\n    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);\n}\n.detail-header[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-bottom: 1.5rem;\n}\n.detail-header h4[data-v-4cc49487] {\r\n    color: white;\r\n    margin: 0;\n}\n.btn-close[data-v-4cc49487] {\r\n    background: none;\r\n    border: none;\r\n    color: #a0a0c0;\r\n    font-size: 1.2rem;\r\n    cursor: pointer;\r\n    transition: color 0.3s ease;\n}\n.btn-close[data-v-4cc49487]:hover {\r\n    color: #ff5555;\n}\n.journey-header[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1rem;\r\n    margin-bottom: 1.5rem;\n}\n.journey-icon-lg[data-v-4cc49487] {\r\n    width: 60px;\r\n    height: 60px;\r\n    border-radius: 15px;\r\n    background: linear-gradient(45deg, #0066ff, #00ccff);\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    font-size: 1.5rem;\r\n    color: white;\n}\n.journey-title-lg h5[data-v-4cc49487] {\r\n    color: white;\r\n    margin: 0 0 0.5rem 0;\r\n    font-size: 1.1rem;\n}\n.journey-meta[data-v-4cc49487] {\r\n    display: flex;\r\n    gap: 1rem;\r\n    color: #a0a0c0;\r\n    font-size: 0.8rem;\n}\n.status-display[data-v-4cc49487] {\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    margin-bottom: 1.5rem;\n}\n.status-badge[data-v-4cc49487] {\r\n    padding: 0.5rem 1rem;\r\n    border-radius: 20px;\r\n    font-size: 0.85rem;\r\n    font-weight: 600;\n}\n.badge-warning[data-v-4cc49487] { background: linear-gradient(45deg, #ff9900, #ffcc00); color: #000;\n}\n.badge-info[data-v-4cc49487] { background: linear-gradient(45deg, #0066ff, #00ccff); color: white;\n}\n.badge-success[data-v-4cc49487] { background: linear-gradient(45deg, #00cc66, #00ff88); color: white;\n}\n.badge-danger[data-v-4cc49487] { background: linear-gradient(45deg, #ff3300, #ff6600); color: white;\n}\n.badge-secondary[data-v-4cc49487] { background: linear-gradient(45deg, #666666, #999999); color: white;\n}\n.eta-display[data-v-4cc49487] {\r\n    color: #00d4ff;\r\n    font-size: 0.9rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.timeline[data-v-4cc49487] {\r\n    margin: 1.5rem 0;\n}\n.timeline-item[data-v-4cc49487] {\r\n    display: flex;\r\n    gap: 1rem;\r\n    margin-bottom: 1rem;\r\n    padding-left: 1rem;\r\n    position: relative;\n}\n.timeline-item[data-v-4cc49487]:before {\r\n    content: '';\r\n    position: absolute;\r\n    left: 0;\r\n    top: 0;\r\n    bottom: -1rem;\r\n    width: 2px;\r\n    background: rgba(255, 255, 255, 0.1);\n}\n.timeline-item[data-v-4cc49487]:last-child:before {\r\n    bottom: 0;\n}\n.timeline-marker[data-v-4cc49487] {\r\n    width: 24px;\r\n    height: 24px;\r\n    border-radius: 50%;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: center;\r\n    z-index: 1;\r\n    position: relative;\n}\n.timeline-item.completed .timeline-marker[data-v-4cc49487] {\r\n    background: #00cc66;\r\n    color: white;\n}\n.timeline-item.current .timeline-marker[data-v-4cc49487] {\r\n    background: #0066ff;\r\n    color: white;\r\n    animation: pulse-4cc49487 2s infinite;\n}\n.timeline-item.upcoming .timeline-marker[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.1);\r\n    color: #a0a0c0;\n}\n.timeline-content[data-v-4cc49487] {\r\n    flex: 1;\r\n    padding-bottom: 1rem;\r\n    border-bottom: 1px solid rgba(255, 255, 255, 0.05);\n}\n.timeline-item:last-child .timeline-content[data-v-4cc49487] {\r\n    border-bottom: none;\n}\n.stop-name[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 0.9rem;\r\n    font-weight: 500;\n}\n.stop-time[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.8rem;\r\n    margin-top: 0.2rem;\n}\n.vehicle-stats[data-v-4cc49487] {\r\n    margin-top: 1.5rem;\n}\n.vehicle-stats h6[data-v-4cc49487] {\r\n    color: white;\r\n    margin-bottom: 1rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.stats-grid-small[data-v-4cc49487] {\r\n    display: grid;\r\n    grid-template-columns: repeat(2, 1fr);\r\n    gap: 1rem;\n}\n.stat-item[data-v-4cc49487] {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 10px;\r\n    padding: 0.8rem;\r\n    text-align: center;\n}\n.stat-label[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.75rem;\r\n    margin-bottom: 0.3rem;\n}\n.stat-value[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 1.2rem;\r\n    font-weight: 700;\n}\n.metrics-header[data-v-4cc49487] {\r\n    color: white;\r\n    margin-bottom: 1.5rem;\n}\n.metrics-header h4[data-v-4cc49487] {\r\n    font-size: 1.2rem;\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.metric-chart[data-v-4cc49487] {\r\n    height: 200px;\r\n    margin-bottom: 1.5rem;\n}\n.metric-list[data-v-4cc49487] {\r\n    display: flex;\r\n    flex-direction: column;\r\n    gap: 1rem;\n}\n.metric-item[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 1rem;\n}\n.metric-info[data-v-4cc49487] {\r\n    flex: 1;\n}\n.metric-name[data-v-4cc49487] {\r\n    color: #a0a0c0;\r\n    font-size: 0.85rem;\r\n    margin-bottom: 0.2rem;\n}\n.metric-value[data-v-4cc49487] {\r\n    color: white;\r\n    font-size: 1rem;\r\n    font-weight: 600;\n}\n.metric-bar[data-v-4cc49487] {\r\n    width: 150px;\n}\n.bar-bg[data-v-4cc49487] {\r\n    height: 6px;\r\n    background: rgba(255, 255, 255, 0.1);\r\n    border-radius: 3px;\r\n    overflow: hidden;\n}\n.bar-fill[data-v-4cc49487] {\r\n    height: 100%;\r\n    background: linear-gradient(90deg, #0066ff, #00ccff);\r\n    border-radius: 3px;\r\n    transition: width 1s ease;\n}\r\n\r\n/* Footer */\n.footer[data-v-4cc49487] {\r\n    background: rgba(26, 26, 46, 0.9);\r\n    -webkit-backdrop-filter: blur(10px);\r\n            backdrop-filter: blur(10px);\r\n    padding: 1rem 2rem;\r\n    border-top: 1px solid rgba(255, 255, 255, 0.1);\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    color: #a0a0c0;\r\n    font-size: 0.85rem;\n}\n.footer-left[data-v-4cc49487], .footer-center[data-v-4cc49487], .footer-right[data-v-4cc49487] {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 0.5rem;\n}\n.connection-status[data-v-4cc49487] {\r\n    padding: 0.3rem 0.8rem;\r\n    border-radius: 15px;\r\n    font-size: 0.8rem;\r\n    font-weight: 600;\n}\n.connection-status.connected[data-v-4cc49487] {\r\n    background: rgba(0, 204, 102, 0.2);\r\n    color: #00cc66;\r\n    border: 1px solid rgba(0, 204, 102, 0.3);\n}\n.connection-status.disconnected[data-v-4cc49487] {\r\n    background: rgba(255, 51, 0, 0.2);\r\n    color: #ff3300;\r\n    border: 1px solid rgba(255, 51, 0, 0.3);\n}\r\n\r\n/* Animations */\n@keyframes pulse-4cc49487 {\n0%, 100% {\r\n        box-shadow: 0 0 0 0 rgba(0, 102, 255, 0.4);\n}\n50% {\r\n        box-shadow: 0 0 0 10px rgba(0, 102, 255, 0);\n}\n}\r\n\r\n/* Responsive Design */\n@media (max-width: 1600px) {\n.dashboard-container[data-v-4cc49487] {\r\n        grid-template-columns: 250px 1fr 300px;\n}\n}\n@media (max-width: 1400px) {\n.dashboard-container[data-v-4cc49487] {\r\n        grid-template-columns: 220px 1fr 280px;\n}\n.journey-selector[data-v-4cc49487] {\r\n        width: 250px;\n}\n}\n@media (max-width: 1200px) {\n.dashboard-container[data-v-4cc49487] {\r\n        grid-template-columns: 1fr;\r\n        grid-template-rows: auto 1fr auto;\r\n        height: auto;\n}\n.stats-panel[data-v-4cc49487], .info-panel[data-v-4cc49487] {\r\n        display: grid;\r\n        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));\r\n        gap: 1rem;\n}\n.visualization-container[data-v-4cc49487] {\r\n        min-height: 500px;\n}\n}\n@media (max-width: 768px) {\n.dashboard-container[data-v-4cc49487] {\r\n        padding: 1rem;\n}\n.main-header[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        gap: 1rem;\r\n        padding: 1rem;\n}\n.header-controls[data-v-4cc49487] {\r\n        margin: 0;\r\n        width: 100%;\n}\n.control-buttons[data-v-4cc49487] {\r\n        flex-wrap: wrap;\r\n        justify-content: center;\n}\n.map-overlay[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        gap: 1rem;\n}\n.journey-selector[data-v-4cc49487] {\r\n        width: 100%;\r\n        max-width: none;\n}\n}\n@media (max-width: 480px) {\n.stats-panel[data-v-4cc49487], .info-panel[data-v-4cc49487] {\r\n        grid-template-columns: 1fr;\n}\n.stats-grid[data-v-4cc49487] {\r\n        grid-template-columns: 1fr;\n}\n.footer[data-v-4cc49487] {\r\n        flex-direction: column;\r\n        gap: 1rem;\r\n        text-align: center;\n}\n}\r\n\r\n/* Custom Scrollbar */\n[data-v-4cc49487]::-webkit-scrollbar {\r\n    width: 8px;\r\n    height: 8px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-track {\r\n    background: rgba(255, 255, 255, 0.05);\r\n    border-radius: 4px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-thumb {\r\n    background: linear-gradient(45deg, #0066ff, #00ccff);\r\n    border-radius: 4px;\n}\n[data-v-4cc49487]::-webkit-scrollbar-thumb:hover {\r\n    background: linear-gradient(45deg, #0055dd, #00aadd);\n}\r\n\r\n/* Selection Styling */\n[data-v-4cc49487]::-moz-selection {\r\n    background: rgba(0, 102, 255, 0.5);\r\n    color: white;\n}\n[data-v-4cc49487]::selection {\r\n    background: rgba(0, 102, 255, 0.5);\r\n    color: white;\n}\r\n", ""]);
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