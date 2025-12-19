<template>
    <div class="pos_page">
        <div class="container-fluid p-0 app-admin-wrap layout-sidebar-large clearfix" id="pos">
            <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

            <b-row v-if="!isLoading">
                <b-col md="12">
                    <b-card no-body class="card-order">

                        <!-- ================= ENHANCED HEADER ================= -->
                        <div class="main-header">
                            <div class="logo">
                                <router-link to="/app/transits">
                                    <img :src="'/images/' + currentUser.logo" alt width="60" height="60" />
                                </router-link>
                            </div>
                            
                            <div class="transit-title-container">
                                <div class="transit-title-wrapper">
                                    <h1 class="transit-main-title animate-float">{{ currentJourney.title }}</h1>
                                    <div class="transit-subtitle">
                                        <span class="badge badge-pulse" :class="getStatusBadgeClass(currentJourney.status)">
                                            {{ getStatusText(currentJourney.status) }}
                                        </span>
                                        <span class="transit-id ml-2">ID: {{ currentJourney.id }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="header-part-right">
                                <div class="time-display animate-glow">
                                    <i class="i-Clock mr-1"></i>
                                    <span>{{ currentTime }}</span>
                                </div>
                                <i class="i-Full-Screen header-icon d-none d-sm-inline-block" @click="handleFullScreen"></i>
                            </div>
                        </div>
                        <!-- ================= END ENHANCED HEADER ================= -->

                        <!-- ================= 3D TRANSIT VISUALIZATION ================= -->
                        <div class="transit-3d-container">
                            <!-- 3D Terrain Background -->
                            <div class="terrain-container">
                                <div class="terrain-layer terrain-1"></div>
                                <div class="terrain-layer terrain-2"></div>
                                <div class="terrain-layer terrain-3"></div>
                                <div class="horizon-line"></div>
                                
                                <!-- Floating Clouds -->
                                <div v-for="(cloud, index) in clouds" :key="index" 
                                     class="cloud" 
                                     :style="cloud.style"></div>
                            </div>

                            <!-- Main Transit Card -->
                            <div class="transit-card-3d">
                                <!-- 3D Progress Track -->
                                <div class="track-container">
                                    <!-- Mountain Background -->
                                    <div class="mountain-background">
                                        <div class="mountain mountain-1"></div>
                                        <div class="mountain mountain-2"></div>
                                        <div class="mountain mountain-3"></div>
                                    </div>
                                    
                                    <!-- 3D Road -->
                                    <div class="road-3d">
                                        <div class="road-texture"></div>
                                        <div class="road-lines"></div>
                                    </div>
                                    
                                    <!-- Animated Vehicle with 3D Effect -->
                                    <div class="vehicle-3d-wrapper" :style="{ left: vehiclePosition + '%' }">
                                        <div class="vehicle-container" :class="{ 'bouncing': isVehicleMoving }">
                                            <div class="vehicle-3d">
                                                <div class="vehicle-body">
                                                    <div class="vehicle-cabin"></div>
                                                    <div class="vehicle-wheels">
                                                        <div class="wheel wheel-front" :style="{ transform: `rotate(${wheelRotation}deg)` }"></div>
                                                        <div class="wheel wheel-rear" :style="{ transform: `rotate(${wheelRotation}deg)` }"></div>
                                                    </div>
                                                    <div class="vehicle-glow"></div>
                                                    <div class="vehicle-dust" v-if="isVehicleMoving"></div>
                                                </div>
                                            </div>
                                            <div class="vehicle-shadow"></div>
                                        </div>
                                    </div>

                                    <!-- Stations as 3D Buildings -->
                                    <div class="stations-container">
                                        <div v-for="(stop, index) in currentJourney.stations" 
                                             :key="stop.order"
                                             class="station-building"
                                             :class="{
                                                 'passed': stop.order < currentJourney.current_station_order,
                                                 'current': stop.order === currentJourney.current_station_order,
                                                 'upcoming': stop.order > currentJourney.current_station_order
                                             }"
                                             :style="{ left: stop.percentage + '%' }">
                                            <div class="building">
                                                <div class="building-windows">
                                                    <div v-for="i in 6" :key="i" class="window"></div>
                                                </div>
                                                <div class="building-door"></div>
                                                <div class="building-antenna" v-if="stop.order === currentJourney.current_station_order"></div>
                                            </div>
                                            <div class="station-label">
                                                <div class="station-name animate-text">{{ stop.name }}</div>
                                                <div class="station-time">{{ formatTime(stop.estimated_time) }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Progress Bar with Glow Effect -->
                                    <div class="progress-3d-container">
                                        <div class="progress-track">
                                            <div class="progress-bar-3d" :style="{ width: getCompletedLineWidth(currentJourney) + '%' }">
                                                <div class="progress-glow"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Journey Info Panel -->
                                <div class="journey-info-3d">
                                    <div class="info-card floating-card">
                                        <div class="info-header">
                                            <i :class="currentJourney.icon + ' info-icon'"></i>
                                            <h3>Journey Details</h3>
                                        </div>
                                        
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <span class="info-label">Departure:</span>
                                                <span class="info-value animate-pulse">{{ currentJourney.start_date_display }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Transit Time:</span>
                                                <span class="info-value">{{ currentJourney.days_in_transit }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Current Speed:</span>
                                                <span class="info-value speed-display">{{ vehicleSpeed }} km/h</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Distance Covered:</span>
                                                <span class="info-value">{{ getDistanceCovered() }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Next Station:</span>
                                                <span class="info-value highlight">{{ getNextStation() }}</span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">ETA:</span>
                                                <span class="info-value countdown">{{ getETA() }}</span>
                                            </div>
                                        </div>

                                        <!-- Live Tracking Indicator -->
                                        <div class="live-tracking">
                                            <div class="live-indicator">
                                                <span class="live-dot"></span>
                                                <span>LIVE TRACKING</span>
                                            </div>
                                            <div class="last-update">Updated: {{ lastUpdate }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Weather and Traffic Info -->
                            <div class="environment-info">
                                <div class="weather-widget floating-card">
                                    <i class="i-Sun weather-icon"></i>
                                    <div class="weather-info">
                                        <div class="temperature">24°C</div>
                                        <div class="condition">Clear Sky</div>
                                    </div>
                                </div>
                                <div class="traffic-widget floating-card">
                                    <i class="i-Traffic-Light traffic-icon"></i>
                                    <div class="traffic-info">
                                        <div class="traffic-status">Light Traffic</div>
                                        <div class="traffic-detail">On route</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END 3D TRANSIT VISUALIZATION ================= -->

                        <!-- Animated Notification Bar -->
                        <div class="notification-bar" :class="{ 'active': hasNotifications }">
                            <div class="notification-content">
                                <i class="i-Bell notification-icon"></i>
                                <span class="notification-text">{{ notificationMessage }}</span>
                            </div>
                        </div>

                    </b-card>
                </b-col>
            </b-row>
        </div>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import Util from "../../../utils";

export default {
    metaInfo: {
        title: "Transit 3D View",
    },

    data() {
        return {
            currentLang: "",
            isLoading: true,
            currentJourney: {},
            currentTime: "",
            lastUpdate: "Just now",
            vehiclePosition: 0,
            vehicleSpeed: 65,
            wheelRotation: 0,
            isVehicleMoving: true,
            hasNotifications: true,
            notificationMessage: "Transit is progressing as scheduled. Next station in 45 minutes.",
            clouds: [],
            animationInterval: null,
            vehicleAnimationInterval: null,
            updateInterval: null
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
    },

    mounted() {
        this.changeSidebarProperties();
        this.GetElementsPos();
        this.startAnimations();
        this.updateCurrentTime();
        
        // Set up periodic updates
        this.updateInterval = setInterval(() => {
            this.updateCurrentTime();
            this.simulateProgress();
        }, 5000);
    },

    beforeDestroy() {
        if (this.animationInterval) clearInterval(this.animationInterval);
        if (this.vehicleAnimationInterval) clearInterval(this.vehicleAnimationInterval);
        if (this.updateInterval) clearInterval(this.updateInterval);
    },

    methods: {
        ...mapActions(["changeSidebarProperties", "logout"]),

        getStatusBadgeClass(status) {
            const classes = {
                pending: 'badge-warning',
                departured: 'badge-info',
                arrived: 'badge-success',
                delayed: 'badge-danger',
                cancelled: 'badge-secondary'
            };
            return classes[status] || 'badge-secondary';
        },

        getStatusText(status) {
            const statusMap = {
                pending: this.$t('Pending'),
                departured: this.$t('Departured'),
                arrived: this.$t('Arrived'),
                delayed: this.$t('Delayed'),
                cancelled: this.$t('Cancelled')
            };
            return statusMap[status] || status;
        },
        
        logoutUser() {
            this.logout();
        },

        SetLocal(locale) {
            this.$i18n.locale = locale;
            this.$store.dispatch("language/setLanguage", locale);
        },

        handleFullScreen() {
            Util.toggleFullScreen();
        },

        getCompletedLineWidth(journey) {
            if (!journey.stations || journey.stations.length === 0) return 0;
            
            const current_stationIndex = journey.current_station_order || 0;
            if (current_stationIndex === 0) return 0;
            if (current_stationIndex === journey.stations.length) return 100;

            const currentStation = journey.stations[current_stationIndex];
            const previousStop = journey.stations[current_stationIndex - 1];

            const prevPercentage = Number(previousStop.percentage) || 0;
            const currentPercentage = Number(currentStation.percentage) || 0;

            if (isNaN(prevPercentage) || isNaN(currentPercentage)) return 0;

            const progressBetweenStops = journey.between_stations_percentage || 0.5;
            const progress = prevPercentage + (currentPercentage - prevPercentage) * progressBetweenStops;

            return Math.min(100, Math.max(0, progress));
        },

        startAnimations() {
            // Generate floating clouds
            this.generateClouds();
            
            // Vehicle animation
            this.vehicleAnimationInterval = setInterval(() => {
                this.wheelRotation = (this.wheelRotation + 30) % 360;
                this.vehiclePosition = this.getCompletedLineWidth(this.currentJourney);
                
                // Random speed variation for realism
                this.vehicleSpeed = 60 + Math.random() * 20;
                
                // Create floating clouds periodically
                if (Math.random() > 0.7) {
                    this.addCloud();
                }
            }, 100);

            // Notification animation
            setInterval(() => {
                this.hasNotifications = !this.hasNotifications;
                if (this.hasNotifications) {
                    const messages = [
                        "Transit is progressing as scheduled.",
                        "Weather conditions are optimal for travel.",
                        "Next station approaching in 30 minutes.",
                        "All packages are secure and accounted for.",
                        "ETA updated based on current speed."
                    ];
                    this.notificationMessage = messages[Math.floor(Math.random() * messages.length)];
                }
            }, 10000);
        },

        generateClouds() {
            this.clouds = [];
            for (let i = 0; i < 8; i++) {
                this.addCloud();
            }
        },

        addCloud() {
            const cloud = {
                size: 30 + Math.random() * 50,
                top: 10 + Math.random() * 30,
                speed: 0.1 + Math.random() * 0.3,
                left: -100,
                style: {
                    width: `${30 + Math.random() * 50}px`,
                    height: `${20 + Math.random() * 30}px`,
                    top: `${10 + Math.random() * 30}%`,
                    animationDuration: `${10 + Math.random() * 20}s`,
                    animationDelay: `${Math.random() * 5}s`
                }
            };
            this.clouds.push(cloud);
            
            // Remove old clouds
            if (this.clouds.length > 12) {
                this.clouds.shift();
            }
        },

        updateCurrentTime() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            this.lastUpdate = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        },

        simulateProgress() {
            if (this.currentJourney.between_stations_percentage !== undefined) {
                // Simulate small progress
                this.currentJourney.between_stations_percentage = 
                    Math.min(1, this.currentJourney.between_stations_percentage + 0.05);
                
                // If reached next station
                if (this.currentJourney.between_stations_percentage >= 1) {
                    this.currentJourney.between_stations_percentage = 0;
                    if (this.currentJourney.current_station_order < this.currentJourney.stations.length) {
                        this.currentJourney.current_station_order++;
                    }
                }
            }
        },

        getDistanceCovered() {
            const progress = this.getCompletedLineWidth(this.currentJourney) / 100;
            const totalDistance = 1500; // Example total distance in km
            return `${Math.round(progress * totalDistance)} / ${totalDistance} km`;
        },

        getNextStation() {
            const nextIndex = this.currentJourney.current_station_order;
            if (nextIndex < this.currentJourney.stations.length) {
                return this.currentJourney.stations[nextIndex].name;
            }
            return "Destination";
        },

        getETA() {
            const remaining = 100 - this.getCompletedLineWidth(this.currentJourney);
            const hours = Math.round((remaining / 100) * 24); // Assuming 24h total journey
            return `${hours}h ${Math.round((remaining % 1) * 60)}m`;
        },

        formatTime(timeString) {
            if (!timeString) return "N/A";
            return new Date(timeString).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        },

        GetElementsPos() {
            axios
                .get("getScreenData")
                .then((response) => {
                    console.log("Response data:", response.data);
                    
                    // Take only the first journey for display
                    if (response.data.data && response.data.data.length > 0) {
                        this.currentJourney = response.data.data[0];
                        // Initialize progress tracking
                        this.currentJourney.between_stations_percentage = 0.3; // Default starting point
                        this.vehiclePosition = this.getCompletedLineWidth(this.currentJourney);
                    }
                    
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching data:", error);
                    this.isLoading = false;
                });
        }
    }
};
</script>

<style scoped>
.pos_page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    overflow: hidden;
}

.card-order {
    border: none;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

/* Enhanced Header */
.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    z-index: 100;
}

.transit-title-container {
    flex: 1;
    text-align: center;
}

.transit-title-wrapper {
    display: inline-block;
    text-align: center;
}

.transit-main-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
    margin: 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    letter-spacing: 1px;
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.transit-subtitle {
    margin-top: 0.5rem;
}

.badge-pulse {
    animation: pulse 2s infinite;
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.transit-id {
    color: rgba(255, 255, 255, 0.9);
    font-weight: 600;
}

.time-display {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
}

.animate-glow {
    animation: glow 2s ease-in-out infinite alternate;
}

/* 3D Transit Container */
.transit-3d-container {
    position: relative;
    height: 75vh;
    margin: 2rem;
    perspective: 1000px;
}

/* Terrain Background */
.terrain-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
}

.terrain-layer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 300px;
    background: linear-gradient(to top, #2c3e50, #34495e);
    transform-origin: bottom;
}

.terrain-1 {
    transform: skewY(-2deg) scaleY(0.8);
    opacity: 0.8;
}

.terrain-2 {
    transform: skewY(-1deg) scaleY(0.9);
    opacity: 0.6;
}

.terrain-3 {
    opacity: 0.4;
}

.horizon-line {
    position: absolute;
    top: 40%;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
}

/* Floating Clouds */
.cloud {
    position: absolute;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50px;
    filter: blur(5px);
    animation: cloudFloat linear infinite;
}

.cloud:before, .cloud:after {
    content: '';
    position: absolute;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
}

.cloud:before {
    width: 80%;
    height: 80%;
    top: -40%;
    left: 10%;
}

.cloud:after {
    width: 60%;
    height: 60%;
    top: -30%;
    right: 10%;
}

/* Main Transit Card */
.transit-card-3d {
    position: relative;
    height: 100%;
    transform-style: preserve-3d;
    animation: cardFloat 6s ease-in-out infinite;
}

/* Track Container */
.track-container {
    position: relative;
    height: 60%;
    margin: 0 5%;
    background: linear-gradient(180deg, #87CEEB 0%, #1E90FF 100%);
    border-radius: 20px;
    overflow: hidden;
    transform: perspective(500px) rotateX(20deg);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
}

/* Mountain Background */
.mountain-background {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 200px;
}

.mountain {
    position: absolute;
    bottom: 0;
    background: linear-gradient(to top, #2c3e50, #34495e);
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
}

.mountain-1 {
    left: 10%;
    width: 150px;
    height: 120px;
}

.mountain-2 {
    left: 40%;
    width: 200px;
    height: 150px;
}

.mountain-3 {
    right: 15%;
    width: 180px;
    height: 130px;
}

/* 3D Road */
.road-3d {
    position: absolute;
    bottom: 30%;
    left: 0;
    right: 0;
    height: 80px;
    background: linear-gradient(180deg, #555 0%, #333 100%);
    transform: perspective(200px) rotateX(45deg);
}

.road-texture {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: repeating-linear-gradient(
        90deg,
        transparent,
        transparent 20px,
        rgba(255,255,255,0.1) 20px,
        rgba(255,255,255,0.1) 40px
    );
    animation: roadMove 1s linear infinite;
}

.road-lines {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 4px;
    background: repeating-linear-gradient(
        90deg,
        transparent,
        transparent 40px,
        yellow 40px,
        yellow 80px
    );
    animation: roadLines 0.5s linear infinite;
}

/* 3D Vehicle */
.vehicle-3d-wrapper {
    position: absolute;
    bottom: 35%;
    transform: translateX(-50%);
    transition: left 1s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 50;
}

.vehicle-container {
    position: relative;
}

.vehicle-3d {
    position: relative;
    transform-style: preserve-3d;
    animation: vehicleBob 2s ease-in-out infinite;
}

.vehicle-body {
    width: 120px;
    height: 60px;
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    border-radius: 10px 10px 0 0;
    position: relative;
    transform: perspective(100px) rotateY(-5deg);
}

.vehicle-cabin {
    position: absolute;
    top: -30px;
    left: 10px;
    right: 10px;
    height: 30px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 5px;
}

.vehicle-wheels {
    position: absolute;
    bottom: -10px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: space-between;
    padding: 0 15px;
}

.wheel {
    width: 25px;
    height: 25px;
    background: #2c3e50;
    border-radius: 50%;
    border: 3px solid #000;
    transition: transform 0.1s linear;
}

.vehicle-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 150px;
    height: 100px;
    background: radial-gradient(circle, rgba(231, 76, 60, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    filter: blur(10px);
    animation: glowPulse 1.5s ease-in-out infinite alternate;
}

.vehicle-dust {
    position: absolute;
    bottom: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 20px;
    background: radial-gradient(ellipse, rgba(255,255,255,0.2) 0%, transparent 70%);
    filter: blur(5px);
    animation: dustFloat 1s linear infinite;
}

.vehicle-shadow {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%) perspective(100px) rotateX(75deg);
    width: 80px;
    height: 20px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 50%;
    filter: blur(10px);
}

.bouncing {
    animation: bounce 0.5s infinite alternate;
}

/* Station Buildings */
.stations-container {
    position: absolute;
    bottom: 30%;
    left: 0;
    right: 0;
    height: 150px;
}

.station-building {
    position: absolute;
    bottom: 0;
    transform: translateX(-50%);
    transition: all 0.5s ease;
}

.building {
    width: 40px;
    height: 80px;
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    position: relative;
    transform: perspective(50px) rotateY(5deg);
    border-radius: 5px 5px 0 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.building-windows {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 3px;
    padding: 10px 5px;
}

.window {
    width: 10px;
    height: 10px;
    background: #f1c40f;
    border-radius: 2px;
    animation: windowTwinkle 2s infinite;
}

.building-door {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 15px;
    height: 20px;
    background: #8b4513;
    border-radius: 2px 2px 0 0;
}

.building-antenna {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 20px;
    background: #7f8c8d;
}

.building-antenna:after {
    content: '';
    position: absolute;
    top: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 8px;
    height: 8px;
    background: #e74c3c;
    border-radius: 50%;
    animation: antennaPulse 1s infinite;
}

.station-label {
    position: absolute;
    top: -60px;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    min-width: 100px;
}

.station-name {
    background: rgba(255, 255, 255, 0.9);
    padding: 5px 10px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.8rem;
    white-space: nowrap;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.animate-text {
    animation: textGlow 2s ease-in-out infinite;
}

.station-time {
    font-size: 0.7rem;
    color: white;
    margin-top: 2px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.5);
}

/* Status Classes for Buildings */
.station-building.passed .building {
    background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
}

.station-building.current .building {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    animation: currentStationPulse 1.5s infinite;
}

.station-building.upcoming .building {
    background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
}

/* Progress Bar 3D */
.progress-3d-container {
    position: absolute;
    bottom: 15%;
    left: 5%;
    right: 5%;
}

.progress-track {
    height: 20px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.progress-bar-3d {
    height: 100%;
    background: linear-gradient(90deg, #3498db, #2ecc71, #3498db);
    background-size: 200% 100%;
    border-radius: 10px;
    position: relative;
    transition: width 1s ease;
    animation: progressShine 2s linear infinite;
}

.progress-glow {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 20px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
    filter: blur(5px);
    animation: glowMove 2s linear infinite;
}

/* Journey Info Panel */
.journey-info-3d {
    position: absolute;
    right: 0;
    top: 10%;
    width: 300px;
}

.floating-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
    animation: cardFloat 4s ease-in-out infinite;
    transform-style: preserve-3d;
}

.info-header {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.info-icon {
    font-size: 2rem;
    color: #3498db;
    margin-right: 1rem;
    animation: iconSpin 4s linear infinite;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.info-item {
    padding: 0.5rem;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

.info-label {
    display: block;
    font-size: 0.8rem;
    color: #7f8c8d;
    margin-bottom: 0.25rem;
}

.info-value {
    font-weight: 600;
    color: #2c3e50;
}

.speed-display {
    animation: speedChange 1s ease-in-out infinite alternate;
}

.countdown {
    animation: countdownPulse 1s ease-in-out infinite;
}

.highlight {
    color: #e74c3c;
    font-weight: 700;
}

.animate-pulse {
    animation: pulse 1.5s infinite;
}

/* Live Tracking */
.live-tracking {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(0,0,0,0.1);
}

.live-indicator {
    display: flex;
    align-items: center;
    color: #e74c3c;
    font-weight: 600;
    font-size: 0.9rem;
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #e74c3c;
    border-radius: 50%;
    margin-right: 0.5rem;
    animation: livePulse 1s infinite;
}

.last-update {
    font-size: 0.8rem;
    color: #7f8c8d;
    margin-top: 0.25rem;
}

/* Environment Info */
.environment-info {
    position: absolute;
    left: 0;
    top: 10%;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.weather-widget, .traffic-widget {
    width: 200px;
    display: flex;
    align-items: center;
    padding: 1rem;
}

.weather-icon, .traffic-icon {
    font-size: 2rem;
    margin-right: 1rem;
}

.weather-icon {
    color: #f1c40f;
    animation: sunRotate 10s linear infinite;
}

.traffic-icon {
    color: #2ecc71;
}

/* Notification Bar */
.notification-bar {
    position: fixed;
    bottom: -100px;
    left: 0;
    right: 0;
    background: rgba(231, 76, 60, 0.95);
    color: white;
    padding: 1rem 2rem;
    text-align: center;
    transition: bottom 0.5s ease;
    z-index: 1000;
    backdrop-filter: blur(10px);
}

.notification-bar.active {
    bottom: 0;
    animation: notificationSlide 0.5s ease;
}

.notification-content {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 800px;
    margin: 0 auto;
}

.notification-icon {
    font-size: 1.5rem;
    margin-right: 1rem;
    animation: bellRing 2s ease-in-out infinite;
}

.notification-text {
    font-weight: 600;
    font-size: 1.1rem;
}

/* Animations */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.05); }
}

@keyframes glow {
    from { box-shadow: 0 0 5px rgba(255,255,255,0.5); }
    to { box-shadow: 0 0 20px rgba(255,255,255,0.8); }
}

@keyframes cloudFloat {
    from { transform: translateX(-100px); }
    to { transform: translateX(calc(100vw + 100px)); }
}

@keyframes cardFloat {
    0%, 100% { transform: translateY(0) rotateY(0deg); }
    25% { transform: translateY(-10px) rotateY(2deg); }
    75% { transform: translateY(-5px) rotateY(-2deg); }
}

@keyframes roadMove {
    from { transform: translateX(0); }
    to { transform: translateX(-40px); }
}

@keyframes roadLines {
    from { transform: translateX(0); }
    to { transform: translateX(-80px); }
}

@keyframes vehicleBob {
    0%, 100% { transform: translateY(0) rotateX(0deg); }
    50% { transform: translateY(-5px) rotateX(5deg); }
}

@keyframes bounce {
    from { transform: translateY(0); }
    to { transform: translateY(-5px); }
}

@keyframes glowPulse {
    from { opacity: 0.3; transform: translate(-50%, -50%) scale(1); }
    to { opacity: 0.6; transform: translate(-50%, -50%) scale(1.1); }
}

@keyframes dustFloat {
    from { transform: translateX(-50%) scale(1); opacity: 0.5; }
    to { transform: translateX(-50%) scale(1.5); opacity: 0; }
}

@keyframes windowTwinkle {
    0%, 100% { opacity: 0.3; }
    50% { opacity: 1; }
}

@keyframes antennaPulse {
    0%, 100% { transform: translateX(-50%) scale(1); }
    50% { transform: translateX(-50%) scale(1.2); }
}

@keyframes textGlow {
    0%, 100% { color: inherit; text-shadow: none; }
    50% { color: #3498db; text-shadow: 0 0 10px rgba(52, 152, 219, 0.5); }
}

@keyframes currentStationPulse {
    0%, 100% { box-shadow: 0 0 10px rgba(231, 76, 60, 0.5); }
    50% { box-shadow: 0 0 30px rgba(231, 76, 60, 0.8); }
}

@keyframes progressShine {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

@keyframes glowMove {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

@keyframes iconSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes speedChange {
    from { color: #2ecc71; }
    to { color: #e74c3c; }
}

@keyframes countdownPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@keyframes livePulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.2); }
}

@keyframes sunRotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes bellRing {
    0%, 100% { transform: rotate(0deg); }
    10%, 30%, 50%, 70%, 90% { transform: rotate(10deg); }
    20%, 40%, 60%, 80% { transform: rotate(-10deg); }
}

@keyframes notificationSlide {
    from { bottom: -100px; }
    to { bottom: 0; }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .transit-main-title {
        font-size: 2rem;
    }
    
    .journey-info-3d {
        position: relative;
        width: 100%;
        margin-top: 2rem;
    }
    
    .environment-info {
        position: relative;
        flex-direction: row;
        width: 100%;
        margin-top: 1rem;
    }
}

@media (max-width: 768px) {
    .transit-3d-container {
        margin: 1rem;
        height: 60vh;
    }
    
    .transit-main-title {
        font-size: 1.5rem;
    }
    
    .track-container {
        margin: 0 2%;
    }
    
    .vehicle-body {
        width: 80px;
        height: 40px;
    }
    
    .building {
        width: 30px;
        height: 60px;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .notification-content {
        flex-direction: column;
        text-align: center;
    }
    
    .notification-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
    }
}

@media (max-width: 480px) {
    .main-header {
        padding: 0.5rem;
        flex-direction: column;
        gap: 1rem;
    }
    
    .transit-title-container {
        order: 2;
    }
    
    .header-part-right {
        order: 3;
        width: 100%;
        justify-content: center;
    }
    
    .transit-3d-container {
        height: 50vh;
    }
    
    .road-3d {
        height: 60px;
    }
    
    .station-name {
        font-size: 0.7rem;
        padding: 3px 6px;
    }
}
</style>