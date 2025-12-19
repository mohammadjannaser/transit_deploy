<template>
    <div class="transit-dashboard">
        <div class="container-fluid p-0 app-admin-wrap layout-sidebar-large clearfix">
            <!-- Loading State -->
            <div v-if="isLoading" class="loading-overlay">
                <div class="spinner-container">
                    <div class="spinner spinner-primary"></div>
                    <p class="loading-text">Loading Journey Data...</p>
                </div>
            </div>

            <!-- Main Dashboard -->
            <div v-if="!isLoading && currentJourney" class="dashboard-container">
                <!-- Header Section -->
                <div class="dashboard-header">
                    <div class="header-left">
                        <div class="logo-container">
                            <router-link to="/app/transits" class="logo-link">
                                <img :src="'/images/' + currentUser.logo" alt="Logo" class="company-logo" />
                            </router-link>
                        </div>
                        
                        <div class="journey-info-header">
                            <div class="journey-badge animate-pulse">
                                <i :class="currentJourney.icon + ' journey-icon-sm'"></i>
                                <span class="journey-id">Serial Number: {{ currentJourney.serial_number }}</span>
                            </div>
                            <h1 class="journey-title animated-gradient">{{ currentJourney.title }}</h1>
                            <div class="journey-meta">
                                <span class="meta-item">
                                    <i class="i-Calendar"></i>
                                    {{ currentJourney.start_date_display }}
                                </span>
                                <span class="meta-divider">•</span>
                                <span class="meta-item">
                                    <i class="i-Clock"></i>
                                    {{ currentJourney.days_in_transit }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="header-right">
                        <div class="control-panel">
                            <div class="live-status">
                                <div class="live-indicator">
                                    <span class="live-dot"></span>
                                    <span class="live-text">LIVE</span>
                                </div>
                                <div class="current-time animate-glow">
                                    <i class="i-Clock"></i>
                                    {{ currentTime }}
                                </div>
                            </div>
                            
                            <div class="header-actions">
                                <button class="action-btn refresh-btn" @click="refreshData" title="Refresh">
                                    <i class="i-Refresh"></i>
                                </button>
                                <button class="action-btn fullscreen-btn" @click="toggleFullScreen" title="Fullscreen">
                                    <i class="i-Full-Screen"></i>
                                </button>
                                <div class="status-display">
                                    <span class="status-badge" :class="getStatusBadgeClass(currentJourney.status)">
                                        <i :class="getStatusIcon(currentJourney.status)"></i>
                                        {{ getStatusText(currentJourney.status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="dashboard-content">
                    <!-- Journey Progress Visualization -->
                    <div class="journey-visualization">
                        <!-- Animated Background -->
                        <div class="visualization-background">
                            <div class="bg-layer bg-layer-1"></div>
                            <div class="bg-layer bg-layer-2"></div>
                            <div class="bg-layer bg-layer-3"></div>
                            <div class="particles-container">
                                <div v-for="i in 30" :key="i" class="particle" :style="getParticleStyle(i)"></div>
                            </div>
                        </div>

                        <!-- Progress Track -->
                        <div class="progress-track-container">
                            <!-- Progress Line with 3D Effect -->
                            <div class="progress-track-3d">
                                <div class="track-background"></div>
                                <div class="track-glow"></div>
                                
                                <!-- Completed Progress with Gradient -->
                                <div 
                                    class="track-progress" 
                                    :style="{ width: getVehiclePosition() + '%' }"
                                >
                                    <div class="progress-glow"></div>
                                    <div class="progress-shine"></div>
                                </div>

                                <!-- Animated Vehicle -->
                                <div 
                                    class="vehicle-container"
                                    :style="{ left: getVehiclePosition() + '%' }"
                                >
                                    <div class="vehicle-3d">
                                        <div class="vehicle-body">
                                            <div class="vehicle-cabin">
                                                <div class="cabin-window"></div>
                                                <div class="cabin-light"></div>
                                            </div>
                                            <div class="vehicle-wheels">
                                                <div 
                                                    class="wheel wheel-front"
                                                    :style="{ transform: `rotate(${wheelRotation}deg)` }"
                                                ></div>
                                                <div 
                                                    class="wheel wheel-rear"
                                                    :style="{ transform: `rotate(${wheelRotation}deg)` }"
                                                ></div>
                                            </div>
                                            <div class="vehicle-lights">
                                                <div class="light headlight"></div>
                                                <div class="light taillight"></div>
                                            </div>
                                            <div class="vehicle-exhaust" v-if="isMoving"></div>
                                        </div>
                                        <div class="vehicle-shadow"></div>
                                        <div class="vehicle-trail" v-if="isMoving"></div>
                                    </div>
                                </div>

                                <!-- Journey Stations -->
                                <div class="stations-container">
                                    <div 
                                        v-for="station in currentJourney.stations" 
                                        :key="station.order"
                                        class="station-marker"
                                        :class="{
                                            'passed': station.order < currentJourney.current_station_order,
                                            'current': station.order === currentJourney.current_station_order,
                                            'upcoming': station.order > currentJourney.current_station_order,
                                            'first': station.order === 1,
                                            'last': station.order === currentJourney.stations.length
                                        }"
                                        :style="{ left: getStationPosition(station) + '%' }"
                                        @mouseenter="hoverStation = station.order"
                                        @mouseleave="hoverStation = null"
                                    >
                                        <!-- Station Pin -->
                                        <div class="station-pin">
                                            <div class="pin-outer"></div>
                                            <div class="pin-inner">
                                                <i :class="getStationIcon(station)"></i>
                                            </div>
                                            <div class="pin-pulse" v-if="station.order === currentJourney.current_station_order"></div>
                                        </div>

                                        <!-- Station Info Card (Shown on Hover) -->
                                        <div 
                                            class="station-info-card" 
                                            :class="{ 'active': hoverStation === station.order }"
                                        >
                                            <div class="info-header">
                                                <h4 class="station-name">{{ station.name }}</h4>
                                                <span class="station-order">#{{ station.order }}</span>
                                            </div>
                                            <div class="info-body">
                                                <div class="info-row">
                                                    <span class="label">Status:</span>
                                                    <span class="value" :class="getStationStatusClass(station)">
                                                        {{ getStationStatusText(station) }}
                                                    </span>
                                                </div>
                                                <div class="info-row">
                                                    <span class="label">ETA:</span>
                                                    <span class="value">{{ formatTime(station.estimated_time) }}</span>
                                                </div>
                                                <div class="info-row">
                                                    <span class="label">Distance:</span>
                                                    <span class="value">{{ calculateDistance(station) }} km</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Station Name Markers -->
                                <div class="station-name-markers">
                                    <div 
                                        v-for="station in currentJourney.stations" 
                                        :key="'name-' + station.order"
                                        class="station-name-marker"
                                        :style="{ left: getStationPosition(station) + '%' }"
                                    >
                                        <span class="marker-line"></span>
                                        <span class="marker-text">{{ station.name }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- No Data State -->
            <div v-if="!isLoading && !currentJourney" class="no-data-state">
                <div class="empty-state">
                    <i class="i-Ship empty-icon"></i>
                    <h3>No Active Journeys</h3>
                    <p>There are currently no journeys in transit.</p>
                    <button class="btn btn-primary" @click="refreshData">
                        <i class="i-Refresh"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import Util from "../../../utils";

export default {
    metaInfo: {
        title: "Journey Dashboard",
    },

    data() {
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
            updateInterval: null,
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
        currentStation() {
            if (!this.currentJourney?.stations) return {};
            return this.currentJourney.stations.find(
                s => s.order === this.currentJourney.current_station_order
            ) || this.currentJourney.stations[0];
        },
        nextStation() {
            if (!this.currentJourney?.stations) return {};
            const nextIndex = this.currentJourney.current_station_order;
            if (nextIndex < this.currentJourney.stations.length) {
                return this.currentJourney.stations[nextIndex];
            }
            return this.currentJourney.stations[this.currentJourney.stations.length - 1];
        }
    },

    mounted() {
        this.changeSidebarProperties();
        this.loadJourneyData();
        this.startAnimations();
        this.startLiveUpdates();
    },

    beforeDestroy() {
        this.stopAnimations();
    },

    methods: {
        ...mapActions(["changeSidebarProperties", "logout"]),

        // Status Methods
        getStatusBadgeClass(status) {
            const classes = {
                pending: 'status-pending',
                departured: 'status-departured',
                arrived: 'status-arrived',
                delayed: 'status-delayed',
                cancelled: 'status-cancelled'
            };
            return classes[status] || 'status-pending';
        },

        getStatusIcon(status) {
            const icons = {
                pending: 'i-Clock',
                departured: 'i-Arrow-Right',
                arrived: 'i-Check',
                delayed: 'i-Clock-Warning',
                cancelled: 'i-Close-Circle'
            };
            return icons[status] || 'i-Clock';
        },

        getStatusText(status) {
            const statusMap = {
                pending: 'Pending',
                departured: 'In Transit',
                arrived: 'Arrived',
                delayed: 'Delayed',
                cancelled: 'Cancelled'
            };
            return statusMap[status] || status;
        },

        // Station Methods
        getStationIcon(station) {
            const icons = {
                sea: 'i-Ship',
                road: 'i-Truck',
                air: 'i-Plane',
                rail: 'i-Train'
            };
            return icons[station.transport_mode] || 'i-Location';
        },

        getStationStatusClass(station) {
            if (station.order < this.currentJourney.current_station_order) return 'status-passed';
            if (station.order === this.currentJourney.current_station_order) return 'status-current';
            return 'status-upcoming';
        },

        getStationStatusText(station) {
            if (station.order < this.currentJourney.current_station_order) return 'Passed';
            if (station.order === this.currentJourney.current_station_order) return 'Current';
            return 'Upcoming';
        },

        // Utility Methods
        formatTime(timeString) {
            if (!timeString) return "N/A";
            return new Date(timeString).toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        },

        calculateDistance(station) {
            const baseDistance = 1000;
            return Math.round(baseDistance * (station.order));
        },

        // Get station position based on its order (even distribution)
        getStationPosition(station) {
            if (!this.currentJourney?.stations || this.currentJourney.stations.length === 0) return 0;
            
            const totalStations = this.currentJourney.stations.length;
            // Evenly distribute stations along the track
            return ((station.order - 1) / (totalStations - 1)) * 100;
        },

        // Calculate vehicle position based on current station and progress between stations
        getVehiclePosition() {
            if (!this.currentJourney?.stations || this.currentJourney.stations.length === 0) return 0;
            
            const currentStationOrder = this.currentJourney.current_station_order || 1;
            const betweenProgress = this.currentJourney.between_stations_percentage || 0;
            
            // Find current station
            const currentStation = this.currentJourney.stations.find(s => s.order === currentStationOrder);
            
            if (!currentStation) return 0;
            
            // Calculate position of current station
            const currentStationPos = this.getStationPosition(currentStation);
            
            // If it's the first station, just show progress from start to first station
            if (currentStationOrder === 1) {
                return currentStationPos * betweenProgress;
            }
            
            // Find previous station
            const prevStation = this.currentJourney.stations.find(s => s.order === currentStationOrder - 1);
            if (!prevStation) return currentStationPos;
            
            // Calculate position of previous station
            const prevStationPos = this.getStationPosition(prevStation);
            
            // Calculate position between previous and current station
            const distanceBetweenStations = currentStationPos - prevStationPos;
            return prevStationPos + (distanceBetweenStations * betweenProgress);
        },

        // Animation Methods
        startAnimations() {
            // Vehicle wheel rotation
            this.animationInterval = setInterval(() => {
                this.wheelRotation = (this.wheelRotation + 10) % 360;
                
                // Simulate vehicle movement
                if (this.isMoving) {
                    // Simulate small progress between stations
                    if (this.currentJourney?.between_stations_percentage !== undefined) {
                        this.currentJourney.between_stations_percentage = 
                            Math.min(1, this.currentJourney.between_stations_percentage + 0.01);
                        
                        // When reaching the next station
                        if (this.currentJourney.between_stations_percentage >= 1) {
                            this.currentJourney.between_stations_percentage = 0;
                            if (this.currentJourney.current_station_order < this.currentJourney.stations.length) {
                                this.currentJourney.current_station_order++;
                            }
                        }
                    }
                    
                    // Vary speed slightly for realism
                    this.vehicleSpeed = 60 + Math.random() * 20;
                    this.fuelLevel = Math.max(0, this.fuelLevel - 0.01);
                }
            }, 100);
        },

        startLiveUpdates() {
            this.updateInterval = setInterval(() => {
                this.updateCurrentTime();
            }, 5000);
        },

        stopAnimations() {
            if (this.animationInterval) clearInterval(this.animationInterval);
            if (this.updateInterval) clearInterval(this.updateInterval);
        },

        updateCurrentTime() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit' 
            });
        },

        getParticleStyle(index) {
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
        loadJourneyData() {
            this.isLoading = true;
            axios
                .get("getScreenData")
                .then((response) => {
                    if (response.data.data && response.data.data.length > 0) {
                        // Take only the first journey
                        this.currentJourney = response.data.data[0];
                        
                        // Initialize with first station if not set
                        if (!this.currentJourney.current_station_order) {
                            this.currentJourney.current_station_order = 1;
                        }
                        
                        // Initialize progress tracking
                        this.currentJourney.between_stations_percentage = 0.3;
                    }
                    
                    this.isLoading = false;
                    this.updateCurrentTime();
                })
                .catch((error) => {
                    console.error("Error fetching data:", error);
                    this.isLoading = false;
                });
        },

        refreshData() {
            this.loadJourneyData();
        },

        toggleFullScreen() {
            Util.toggleFullScreen();
        }
    }
};
</script>

<style scoped>
.transit-dashboard {
    background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
    min-height: 100vh;
    overflow: hidden;
}

/* Loading State */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 32, 39, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(10px);
}

.spinner-container {
    text-align: center;
}

.spinner-primary {
    width: 60px;
    height: 60px;
    border-width: 4px;
}

.loading-text {
    color: white;
    margin-top: 1rem;
    font-size: 1rem;
    letter-spacing: 1px;
    animation: pulse 2s infinite;
}

/* Dashboard Container */
.dashboard-container {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    padding: 1.5rem;
    background: rgba(15, 32, 39, 0.95);
    backdrop-filter: blur(20px);
}

/* Header */
.dashboard-header {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    animation: slideDown 0.8s ease;
    z-index: 100;
    position: relative;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.logo-container {
    display: flex;
    align-items: center;
}

.logo-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.logo-link:hover {
    transform: translateY(-2px);
}

.company-logo {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    border: 2px solid rgba(52, 152, 219, 0.3);
    box-shadow: 0 0 20px rgba(52, 152, 219, 0.2);
    transition: all 0.3s ease;
}

.company-logo:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(52, 152, 219, 0.4);
}

.company-name {
    color: white;
    font-size: 1.1rem;
    font-weight: 600;
    opacity: 0.9;
}

.journey-info-header {
    flex: 1;
}

.journey-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(52, 152, 219, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 25px;
    margin-bottom: 0.75rem;
    animation: float 3s ease-in-out infinite;
}

.journey-icon-sm {
    color: #3498db;
    font-size: 1rem;
}

.journey-id {
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

.journey-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: transparent;
    background: linear-gradient(45deg, #3498db, #2ecc71, #3498db);
    -webkit-background-clip: text;
    background-clip: text;
    margin: 0 0 0.5rem 0;
    text-shadow: 0 2px 20px rgba(52, 152, 219, 0.3);
    letter-spacing: 0.5px;
}

.journey-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

.meta-divider {
    color: rgba(255, 255, 255, 0.3);
}

/* Header Right */
.header-right {
    display: flex;
    align-items: center;
}

.control-panel {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.live-status {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.live-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(231, 76, 60, 0.2);
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #e74c3c;
    border-radius: 50%;
    animation: livePulse 1.5s infinite;
}

.live-text {
    color: #e74c3c;
    font-weight: 600;
    font-size: 0.8rem;
}

.current-time {
    background: rgba(255, 255, 255, 0.1);
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    animation: timeGlow 2s ease-in-out infinite alternate;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1.2rem;
}

.action-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1) rotate(10deg);
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    animation: badgePulse 2s infinite;
}

.status-pending { background: rgba(243, 156, 18, 0.2); color: #f39c12; }
.status-departured { background: rgba(52, 152, 219, 0.2); color: #3498db; }
.status-arrived { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
.status-delayed { background: rgba(231, 76, 60, 0.2); color: #e74c3c; }
.status-cancelled { background: rgba(149, 165, 166, 0.2); color: #95a5a6; }

/* Main Content */
.dashboard-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* Journey Visualization */
.journey-visualization {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 15px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    position: relative;
    overflow: hidden;
    animation: fadeIn 1s ease;
}

.visualization-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
    overflow: hidden;
}

.bg-layer {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 50%, transparent 30%, rgba(0,0,0,0.1) 100%);
}

.bg-layer-1 {
    animation: bgFloat 20s ease-in-out infinite;
}

.bg-layer-2 {
    animation: bgFloat 25s ease-in-out infinite reverse;
}

.bg-layer-3 {
    animation: bgFloat 30s ease-in-out infinite;
}

.particles-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.particle {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: particleFloat linear infinite;
}

/* Progress Track */
.progress-track-container {
    position: relative;
    z-index: 2;
    padding: 2rem 0;
}

.progress-track-3d {
    position: relative;
    height: 120px;
    margin: 0 auto;
    max-width: 90%;
}

.track-background {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 8px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    transform: translateY(-50%);
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.3);
}

.track-glow {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 20px;
    background: radial-gradient(ellipse at center, rgba(52,152,219,0.1) 0%, transparent 70%);
    transform: translateY(-50%);
    filter: blur(10px);
}

.track-progress {
    position: absolute;
    top: 50%;
    left: 0;
    height: 8px;
    background: linear-gradient(90deg, #3498db, #2ecc71, #3498db);
    background-size: 200% 100%;
    border-radius: 4px;
    transform: translateY(-50%);
    z-index: 3;
    transition: width 0.5s ease;
    box-shadow: 0 0 20px rgba(52, 152, 219, 0.5);
    animation: progressShine 2s linear infinite;
}

.progress-glow {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    width: 30px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
    filter: blur(5px);
    animation: glowMove 2s linear infinite;
}

.progress-shine {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shineMove 3s linear infinite;
}

/* Vehicle */
.vehicle-container {
    position: absolute;
    top: 50%;
    transform: translate(-50%, -50%);
    z-index: 5;
    transition: left 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    animation: vehicleFloat 3s ease-in-out infinite;
}

.vehicle-3d {
    position: relative;
    width: 150px;
    height: 80px;
}

.vehicle-body {
    width: 140px;
    height: 50px;
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    border-radius: 10px 10px 5px 5px;
    position: relative;
    transform: perspective(200px) rotateY(-5deg);
    box-shadow: 0 10px 30px rgba(231, 76, 60, 0.3);
}

.vehicle-cabin {
    position: absolute;
    top: -20px;
    left: 15px;
    width: 60px;
    height: 30px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 5px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.cabin-window {
    position: absolute;
    top: 5px;
    left: 5px;
    right: 5px;
    height: 15px;
    background: rgba(52, 152, 219, 0.8);
    border-radius: 3px;
}

.cabin-light {
    position: absolute;
    top: -5px;
    left: 10px;
    width: 10px;
    height: 10px;
    background: #f1c40f;
    border-radius: 50%;
    animation: lightBlink 1s infinite alternate;
}

.vehicle-wheels {
    position: absolute;
    bottom: -10px;
    left: 15px;
    right: 15px;
    display: flex;
    justify-content: space-between;
}

.wheel {
    width: 25px;
    height: 25px;
    background: #2c3e50;
    border-radius: 50%;
    border: 3px solid #000;
    box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    transition: transform 0.1s linear;
}

.vehicle-lights {
    position: absolute;
    top: 10px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: space-between;
    padding: 0 10px;
}

.light {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.headlight {
    background: #f1c40f;
    box-shadow: 0 0 20px #f1c40f;
    animation: headlightPulse 1s infinite alternate;
}

.taillight {
    background: #e74c3c;
    box-shadow: 0 0 20px #e74c3c;
}

.vehicle-exhaust {
    position: absolute;
    right: -20px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 10px;
    background: linear-gradient(90deg, #95a5a6, transparent);
    border-radius: 5px;
    animation: exhaustPuff 0.5s infinite;
}

.vehicle-shadow {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%) perspective(100px) rotateX(75deg);
    width: 100px;
    height: 20px;
    background: rgba(0, 0, 0, 0.4);
    border-radius: 50%;
    filter: blur(10px);
}

.vehicle-trail {
    position: absolute;
    left: -30px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 3px;
    background: linear-gradient(90deg, rgba(52,152,219,0.3), transparent);
    border-radius: 2px;
    animation: trailStretch 0.5s linear infinite;
}

/* Stations */
.stations-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 4;
}

.station-marker {
    position: absolute;
    top: 50%;
    transform: translate(-50%, -50%);
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
}

.station-marker:hover {
    transform: translate(-50%, -50%) scale(1.1);
}

.station-pin {
    position: relative;
    width: 50px;
    height: 50px;
}

.pin-outer {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: pinPulse 2s infinite;
}

.pin-inner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 30px;
    height: 30px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
}

.station-marker.passed .pin-inner {
    background: #2ecc71;
    transform: translate(-50%, -50%) scale(0.9);
}

.station-marker.current .pin-inner {
    background: #3498db;
    transform: translate(-50%, -50%) scale(1.2);
    animation: currentPinPulse 1.5s infinite;
}

.station-marker.upcoming .pin-inner {
    background: #95a5a6;
    transform: translate(-50%, -50%) scale(0.8);
}

.pin-inner i {
    color: white;
    font-size: 1rem;
}

.pin-pulse {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(52, 152, 219, 0.3);
    animation: pulseRing 2s infinite;
}

.station-info-card {
    position: absolute;
    bottom: 60px;
    left: 50%;
    transform: translateX(-50%) scale(0.95);
    width: 250px;
    background: rgba(15, 32, 39, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 12px;
    padding: 1.2rem;
    box-shadow: 0 15px 35px rgba(0,0,0,0.5);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 10000;
    border: 1px solid rgba(52, 152, 219, 0.3);
}

.station-info-card.active {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) scale(1);
}

.info-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.station-name {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: white;
}

.station-order {
    background: #3498db;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.info-body {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
}

.info-row .label {
    color: rgba(255, 255, 255, 0.7);
}

.info-row .value {
    color: white;
    font-weight: 600;
}

.status-passed { color: #27ae60; }
.status-current { 
    color: #3498db; 
    animation: textPulse 1.5s infinite;
}
.status-upcoming { color: #95a5a6; }

/* Station Name Markers */
.station-name-markers {
    position: absolute;
    top: 70%;
    left: 0;
    right: 0;
    z-index: 5;
}

.station-name-marker {
    position: absolute;
    transform: translateX(-50%);
}

.station-name-marker .marker-line {
    display: block;
    width: 1px;
    height: 12px;
    background: rgba(255, 255, 255, 0.3);
    margin: 0 auto;
}

.station-name-marker .marker-text {
    display: block;
    margin-top: 5px;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.75rem;
    white-space: nowrap;
    font-weight: 500;
    max-width: 80px;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* No Data State */
.no-data-state {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 80vh;
    padding: 2rem;
}

.empty-state {
    text-align: center;
    max-width: 400px;
    padding: 3rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    animation: fadeIn 1s ease;
}

.empty-icon {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.2);
    margin-bottom: 1.5rem;
    animation: float 3s ease-in-out infinite;
}

.empty-state h3 {
    color: white;
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 1.5rem;
}

/* Animations */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

@keyframes animated-gradient {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

@keyframes livePulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.2);
    }
}

@keyframes timeGlow {
    from {
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
    }
    to {
        box-shadow: 0 0 20px rgba(52, 152, 219, 0.8);
    }
}

@keyframes badgePulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.7;
        transform: scale(1.05);
    }
}

@keyframes bgFloat {
    0%, 100% {
        transform: translate(0, 0) scale(1);
    }
    33% {
        transform: translate(10px, -5px) scale(1.02);
    }
    66% {
        transform: translate(-5px, 10px) scale(0.98);
    }
}

@keyframes particleFloat {
    from {
        transform: translateY(100vh);
    }
    to {
        transform: translateY(-100px);
    }
}

@keyframes progressShine {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

@keyframes glowMove {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

@keyframes shineMove {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

@keyframes vehicleFloat {
    0%, 100% {
        transform: translate(-50%, calc(-50% - 5px));
    }
    50% {
        transform: translate(-50%, calc(-50% + 5px));
    }
}

@keyframes lightBlink {
    from {
        opacity: 0.3;
    }
    to {
        opacity: 1;
    }
}

@keyframes headlightPulse {
    from {
        box-shadow: 0 0 10px #f1c40f;
    }
    to {
        box-shadow: 0 0 30px #f1c40f;
    }
}

@keyframes exhaustPuff {
    0% {
        opacity: 0;
        transform: translateY(-50%) scale(0.5);
    }
    50% {
        opacity: 1;
        transform: translateY(-50%) scale(1);
    }
    100% {
        opacity: 0;
        transform: translateY(-50%) scale(1.5);
    }
}

@keyframes trailStretch {
    from {
        width: 0;
        opacity: 1;
    }
    to {
        width: 30px;
        opacity: 0;
    }
}

@keyframes pinPulse {
    0%, 100% {
        transform: scale(1);
        opacity: 0.5;
    }
    50% {
        transform: scale(1.2);
        opacity: 0.2;
    }
}

@keyframes currentPinPulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0.4);
    }
    70% {
        box-shadow: 0 0 0 15px rgba(52, 152, 219, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0);
    }
}

@keyframes pulseRing {
    0% {
        transform: translate(-50%, -50%) scale(0.8);
        opacity: 0.5;
    }
    100% {
        transform: translate(-50%, -50%) scale(1.5);
        opacity: 0;
    }
}

@keyframes textPulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* Animated Gradient Text */
.animated-gradient {
    background: linear-gradient(45deg, #3498db, #2ecc71, #3498db, #e74c3c, #9b59b6);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    background-clip: text;
    animation: animated-gradient 8s ease infinite;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: rgba(52, 152, 219, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(52, 152, 219, 0.8);
}

/* Responsive Design */
@media (max-width: 992px) {
    .dashboard-header {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .header-left {
        flex-direction: column;
        gap: 1rem;
    }
    
    .journey-title {
        font-size: 2rem;
    }
    
    .progress-track-3d {
        max-width: 95%;
    }
    
    .vehicle-3d {
        transform: scale(0.9);
    }
}

@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .journey-visualization {
        padding: 1rem;
    }
    
    .progress-track-3d {
        height: 100px;
    }
    
    .vehicle-3d {
        transform: scale(0.8);
    }
    
    .station-pin {
        width: 40px;
        height: 40px;
    }
    
    .pin-inner {
        width: 25px;
        height: 25px;
    }
    
    .station-info-card {
        width: 200px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .journey-title {
        font-size: 1.5rem;
    }
    
    .header-actions {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .progress-track-3d {
        height: 80px;
    }
    
    .vehicle-3d {
        transform: scale(0.7);
    }
    
    .station-info-card {
        width: 180px;
        padding: 1rem;
    }
    
    .station-name-markers .marker-text {
        max-width: 60px;
        font-size: 0.7rem;
    }
}
</style>