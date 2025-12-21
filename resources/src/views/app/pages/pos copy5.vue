<template>
    <div class="pos_page">
        <div
            class="container-fluid p-0 app-admin-wrap layout-sidebar-large clearfix"
            id="pos"
        >
            <div
                v-if="isLoading"
                class="loading_page spinner spinner-primary mr-3"
            ></div>

            <b-row v-if="!isLoading">
                <b-col md="12">
                    <b-card no-body class="card-order">

                        <!-- ================= HEADER ================= -->
                        <div class="main-header">
                            <div class="logo">
                                <router-link to="/app/transits">
                                    <img
                                        :src="'/images/' + currentUser.logo"
                                        alt
                                        width="48"
                                        height="48"
                                        class="rounded"
                                    />
                                </router-link>
                            </div>
                            <div class="header-title">
                                <h6 class="mb-0">Transit Dashboard</h6>
                                <small class="text-muted">Live Tracking System</small>
                            </div>
                            <div class="header-actions">
                                <i class="i-Full-Screen header-icon" @click="handleFullScreen"></i>
                            </div>
                        </div>
                        <!-- ================= END HEADER ================= -->

                        <!-- ================= STATIONS TIMELINE ================= -->
                        <div class="stations-timeline" v-if="stations.length > 0">
                            <div class="timeline-header">
                                <h6>Route Timeline</h6>
                            </div>
                            <div class="timeline-container">
                                <!-- Progress line -->
                                <div class="progress-line">
                                    <!-- Transport mode segments -->
                                    <div 
                                        class="transport-segment"
                                        v-for="(segment, index) in transportSegments"
                                        :key="'segment-' + index"
                                        :class="getModeClass(segment.mode)"
                                        :style="{
                                            left: segment.start + '%',
                                            width: segment.width + '%'
                                        }"
                                    ></div>
                                    
                                    <!-- Moving vehicle -->
                                    <div 
                                        class="timeline-vehicle"
                                        :style="{ left: vehiclePosition + '%' }"
                                    >
                                        <i :class="getVehicleIcon()"></i>
                                    </div>
                                </div>
                                
                                <!-- Station markers -->
                                <div 
                                    class="station-marker" 
                                    v-for="(station, index) in stations" 
                                    :key="'station-' + index"
                                    :style="{ left: station.percentage + '%' }"
                                >
                                    <div class="marker-dot"></div>
                                    <div class="station-name">{{ station.name }}</div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END STATIONS TIMELINE ================= -->

                        <!-- ================= JOURNEYS ================= -->
                        <div class="journeys-container">
                            <div class="journeys-header">
                                <h6>Active Transits</h6>
                            </div>
                            
                            <div class="journeys-list">
                                <div 
                                    v-for="journey in journeys" 
                                    :key="journey.id" 
                                    class="journey-item"
                                >
                                    <div class="journey-card">
                                        <!-- Journey info -->
                                        <div class="journey-info">
                                            <div class="journey-icon">
                                                <i :class="journey.icon"></i>
                                            </div>
                                            <div class="journey-details">
                                                <h6 class="journey-title">{{ journey.title }}</h6>
                                                <div class="journey-meta">
                                                    <span class="meta-item">
                                                        <i class="i-Calendar"></i>
                                                        {{ journey.start_date_display }}
                                                    </span>
                                                    <span class="meta-item">
                                                        <i class="i-Clock"></i>
                                                        {{ journey.days_in_transit }}
                                                    </span>
                                                    <span class="journey-status" :class="getStatusClass(journey.status)">
                                                        {{ getStatusText(journey.status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Journey progress -->
                                        <div class="journey-progress">
                                            <div class="progress-container">
                                                <!-- Transport mode indicator -->
                                                <div class="mode-indicator" :class="getModeClass(getCurrentMode(journey))">
                                                    <i :class="getJourneyVehicleIcon(journey)"></i>
                                                    <span>{{ getCurrentMode(journey) }}</span>
                                                </div>
                                                
                                                <!-- Progress line with stations and vehicle -->
                                                <div class="progress-line-wrapper">
                                                    <!-- Background line -->
                                                    <div class="line-background"></div>
                                                    
                                                    <!-- Transport mode segments -->
                                                    <div 
                                                        class="segment"
                                                        v-for="(segment, index) in getJourneySegments(journey)"
                                                        :key="'journey-segment-' + journey.id + '-' + index"
                                                        :class="getModeClass(segment.mode)"
                                                        :style="{
                                                            left: segment.start + '%',
                                                            width: segment.width + '%'
                                                        }"
                                                    ></div>
                                                    
                                                    <!-- Station bullet points -->
                                                    <div 
                                                        class="station-bullet" 
                                                        v-for="station in stations" 
                                                        :key="'bullet-' + journey.id + '-' + station.order"
                                                        :style="{ left: station.percentage + '%' }"
                                                        :class="{
                                                            'completed': station.order <= journey.current_station_order,
                                                            'current': station.order === journey.current_station_order
                                                        }"
                                                    >
                                                        <div class="bullet-dot"></div>
                                                    </div>
                                                    
                                                    <!-- Journey vehicle -->
                                                    <div 
                                                        class="journey-vehicle"
                                                        :style="{ left: getJourneyProgress(journey) + '%' }"
                                                    >
                                                        <i :class="getJourneyVehicleIcon(journey)"></i>
                                                    </div>
                                                    
                                                    <!-- Progress fill -->
                                                    <div 
                                                        class="progress-fill"
                                                        :style="{ width: getJourneyProgress(journey) + '%' }"
                                                    ></div>
                                                </div>
                                                
                                                <!-- Progress info -->
                                                <div class="progress-info">
                                                    <div class="current-location">
                                                        <span class="label">Current Location:</span>
                                                        <span class="location">{{ getCurrentLocation(journey) }}</span>
                                                    </div>
                                                    <div class="progress-percentage">
                                                        {{ Math.round(getJourneyProgress(journey)) }}%
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END JOURNEYS ================= -->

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
        title: "Transit Dashboard",
    },

    data() {
        return {
            currentLang: "",
            isLoading: true,
            journeys: [],
            vehiclePosition: 0,
            vehicleTimer: null
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
        
        // Extract unique stations from first journey
        stations() {
            if (this.journeys.length === 0) return [];
            const referenceJourney = this.journeys[0];
            return referenceJourney.stations || [];
        },

        // Calculate transport segments for timeline
        transportSegments() {
            if (this.stations.length < 2) return [];
            
            const segments = [];
            for (let i = 0; i < this.stations.length - 1; i++) {
                const current = this.stations[i];
                const next = this.stations[i + 1];
                
                segments.push({
                    mode: current.transport_mode || 'road',
                    start: Number(current.percentage),
                    width: Number(next.percentage) - Number(current.percentage)
                });
            }
            return segments;
        }
    },

    mounted() {
        this.changeSidebarProperties();
        this.GetElementsPos();
    },

    beforeDestroy() {
        if (this.vehicleTimer) {
            clearInterval(this.vehicleTimer);
        }
    },

    methods: {
        ...mapActions(["changeSidebarProperties", "logout"]),

        // Status methods
        getStatusClass(status) {
            const classes = {
                pending: 'status-pending',
                departured: 'status-departured',
                arrived: 'status-arrived',
                delayed: 'status-delayed',
                cancelled: 'status-cancelled'
            };
            return classes[status] || 'status-pending';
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

        // Get current location for journey
        getCurrentLocation(journey) {
            const currentStop = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            return currentStop ? currentStop.name : 'In Transit';
        },

        // Get current transport mode for journey
        getCurrentMode(journey) {
            const currentStation = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            const mode = currentStation?.transport_mode || 'road';
            return mode.charAt(0).toUpperCase() + mode.slice(1);
        },

        // Get transport mode class
        getModeClass(mode) {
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

        // Get vehicle icon for timeline
        getVehicleIcon() {
            const position = this.vehiclePosition;
            for (const segment of this.transportSegments) {
                if (position >= segment.start && position <= segment.start + segment.width) {
                    const icons = {
                        sea: 'i-Ship',
                        road: 'i-Truck',
                        air: 'i-Plane'
                    };
                    return icons[segment.mode] || 'i-Truck';
                }
            }
            return 'i-Truck';
        },

        // Get vehicle icon for journey
        getJourneyVehicleIcon(journey) {
            const currentStation = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            const mode = currentStation?.transport_mode || 'road';
            const icons = {
                sea: 'i-Ship',
                road: 'i-Truck',
                air: 'i-Plane'
            };
            return icons[mode] || 'i-Truck';
        },

        // Get journey progress percentage
        getJourneyProgress(journey) {
            const currentIndex = journey.current_station_order;
            if (currentIndex === 0) return 0;
            if (currentIndex === journey.stations.length) return 100;

            const currentStation = journey.stations[currentIndex];
            const prevStation = journey.stations[currentIndex - 1];
            
            const prevPercent = Number(prevStation.percentage);
            const currentPercent = Number(currentStation.percentage);
            const betweenProgress = journey.between_stations_percentage || 0;
            
            return prevPercent + (currentPercent - prevPercent) * betweenProgress;
        },

        // Get journey segments
        getJourneySegments(journey) {
            if (journey.stations.length < 2) return [];
            
            const segments = [];
            for (let i = 0; i < journey.stations.length - 1; i++) {
                const current = journey.stations[i];
                const next = journey.stations[i + 1];
                
                segments.push({
                    mode: current.transport_mode || 'road',
                    start: Number(current.percentage),
                    width: Number(next.percentage) - Number(current.percentage)
                });
            }
            return segments;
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

        // Simulate vehicle movement
        startVehicleMovement() {
            if (this.vehicleTimer) clearInterval(this.vehicleTimer);
            
            this.vehiclePosition = 0;
            this.vehicleTimer = setInterval(() => {
                this.vehiclePosition += 0.5;
                if (this.vehiclePosition >= 100) this.vehiclePosition = 0;
            }, 100);
        },

        GetElementsPos() {
            axios
                .get("getScreenData")
                .then((response) => {
                    this.journeys = response.data.data || [];
                    this.isLoading = false;
                    
                    this.$nextTick(() => {
                        this.startVehicleMovement();
                    });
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
/* Base Styles */
.pos_page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 20px;
}

.card-order {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    background: white;
    overflow: hidden;
}

/* Header */
.main-header {
    display: flex;
    align-items: center;
    padding: 20px 24px;
    background: white;
    border-bottom: 1px solid #e2e8f0;
}

.logo img {
    border: 1px solid #e2e8f0;
}

.header-title {
    flex: 1;
    padding-left: 16px;
}

.header-title h6 {
    font-size: 16px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 2px;
}

.header-title small {
    font-size: 12px;
    color: #718096;
}

.header-actions {
    display: flex;
    align-items: center;
}

.header-icon {
    font-size: 20px;
    color: #a0aec0;
    cursor: pointer;
    transition: color 0.2s;
}

.header-icon:hover {
    color: #4a5568;
}

/* Stations Timeline */
.stations-timeline {
    padding: 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
}

.timeline-header {
    margin-bottom: 24px;
}

.timeline-header h6 {
    color: white;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
}

.timeline-container {
    position: relative;
    height: 80px;
}

.progress-line {
    position: absolute;
    top: 40px;
    left: 0;
    right: 0;
    height: 4px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 2px;
}

.transport-segment {
    position: absolute;
    height: 100%;
    top: 0;
    transition: all 0.3s ease;
}

.transport-segment.mode-sea {
    background: linear-gradient(90deg, #4299e1, #3182ce);
}

.transport-segment.mode-road {
    background: linear-gradient(90deg, #48bb78, #38a169);
}

.transport-segment.mode-air {
    background: linear-gradient(90deg, #ed8936, #dd6b20);
}

.timeline-vehicle {
    position: absolute;
    top: 40px;
    transform: translate(-50%, -50%);
    z-index: 10;
    background: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    transition: left 0.3s ease;
}

.timeline-vehicle i {
    font-size: 20px;
    color: #4a5568;
}

.station-marker {
    position: absolute;
    top: 0;
    transform: translateX(-50%);
    text-align: center;
}

.marker-dot {
    width: 12px;
    height: 12px;
    background: white;
    border-radius: 50%;
    margin: 0 auto 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.station-name {
    font-size: 12px;
    font-weight: 500;
    color: white;
    background: rgba(0, 0, 0, 0.6);
    padding: 4px 8px;
    border-radius: 4px;
    white-space: nowrap;
    backdrop-filter: blur(4px);
}

/* Journeys Container */
.journeys-container {
    padding: 0;
}

.journeys-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
}

.journeys-header h6 {
    font-size: 14px;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.journeys-list {
    padding: 0;
}

.journey-item {
    border-bottom: 1px solid #e2e8f0;
}

.journey-item:last-child {
    border-bottom: none;
}

.journey-card {
    padding: 20px 24px;
}

/* Journey Info */
.journey-info {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.journey-icon {
    width: 40px;
    height: 40px;
    background: #edf2f7;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    font-size: 18px;
    color: #4a5568;
}

.journey-details {
    flex: 1;
}

.journey-title {
    font-size: 15px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 6px;
}

.journey-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.meta-item {
    display: flex;
    align-items: center;
    font-size: 13px;
    color: #718096;
}

.meta-item i {
    margin-right: 4px;
    font-size: 12px;
}

.journey-status {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-pending {
    background: #fed7d7;
    color: #c53030;
}

.status-departured {
    background: #bee3f8;
    color: #2b6cb0;
}

.status-arrived {
    background: #c6f6d5;
    color: #276749;
}

.status-delayed {
    background: #fed7d7;
    color: #c53030;
}

.status-cancelled {
    background: #e2e8f0;
    color: #4a5568;
}

/* Journey Progress */
.journey-progress {
    margin-top: 20px;
}

.progress-container {
    position: relative;
}

.mode-indicator {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 12px;
}

.mode-indicator.mode-sea {
    background: #ebf8ff;
    color: #2b6cb0;
}

.mode-indicator.mode-road {
    background: #f0fff4;
    color: #276749;
}

.mode-indicator.mode-air {
    background: #fffaf0;
    color: #c05621;
}

.mode-indicator i {
    margin-right: 6px;
    font-size: 12px;
}

.progress-line-wrapper {
    position: relative;
    height: 6px;
    margin: 12px 0;
}

.line-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 100%;
    background: #e2e8f0;
    border-radius: 3px;
}

.segment {
    position: absolute;
    height: 100%;
    top: 0;
    border-radius: 3px;
}

.segment.mode-sea {
    background: #4299e1;
}

.segment.mode-road {
    background: #48bb78;
}

.segment.mode-air {
    background: #ed8936;
}

.station-bullet {
    position: absolute;
    top: 50%;
    transform: translate(-50%, -50%);
    z-index: 2;
}

.bullet-dot {
    width: 12px;
    height: 12px;
    background: white;
    border-radius: 50%;
    border: 2px solid #a0aec0;
    transition: all 0.3s ease;
}

.station-bullet.completed .bullet-dot {
    background: #48bb78;
    border-color: #48bb78;
}

.station-bullet.current .bullet-dot {
    background: #4299e1;
    border-color: #4299e1;
    transform: scale(1.2);
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
}

.journey-vehicle {
    position: absolute;
    top: 50%;
    transform: translate(-50%, -50%);
    width: 28px;
    height: 28px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    border: 2px solid #4299e1;
    transition: left 0.3s ease;
    z-index: 3;
}

.journey-vehicle i {
    font-size: 14px;
    color: #4299e1;
}

.progress-fill {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    background: linear-gradient(90deg, #4299e1, #667eea);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
}

.current-location {
    font-size: 14px;
}

.current-location .label {
    color: #718096;
    margin-right: 8px;
}

.current-location .location {
    font-weight: 500;
    color: #2d3748;
}

.progress-percentage {
    font-size: 16px;
    font-weight: 600;
    color: #4299e1;
}

/* Animations */
@keyframes float {
    0%, 100% {
        transform: translate(-50%, -50%) translateY(0);
    }
    50% {
        transform: translate(-50%, -50%) translateY(-3px);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: translate(-50%, -50%) scale(1);
    }
    50% {
        transform: translate(-50%, -50%) scale(1.1);
    }
}

.timeline-vehicle {
    animation: float 3s ease-in-out infinite;
}

.journey-vehicle {
    animation: pulse 2s ease-in-out infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
    .pos_page {
        padding: 12px;
    }
    
    .main-header {
        padding: 16px 20px;
    }
    
    .stations-timeline {
        padding: 20px;
    }
    
    .journey-card {
        padding: 16px 20px;
    }
    
    .journey-info {
        flex-wrap: wrap;
    }
    
    .journey-meta {
        margin-top: 8px;
        width: 100%;
    }
    
    .station-name {
        font-size: 11px;
        padding: 3px 6px;
    }
}

@media (max-width: 576px) {
    .header-title h6 {
        font-size: 14px;
    }
    
    .journey-title {
        font-size: 14px;
    }
    
    .journey-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    
    .progress-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .progress-percentage {
        align-self: flex-end;
    }
    
    .station-name {
        max-width: 60px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .timeline-container {
        height: 70px;
    }
    
    .progress-line {
        top: 35px;
    }
    
    .timeline-vehicle {
        top: 35px;
        width: 32px;
        height: 32px;
    }
    
    .timeline-vehicle i {
        font-size: 16px;
    }
}
</style>