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
                    <b-card no-body class="card-order border-0 shadow">

                        <!-- ================= HEADER ================= -->
                        <div class="main-header">
                            <div class="header-left">
                                <div class="logo">
                                    <router-link to="/app/transits">
                                        <img
                                            :src="'/images/' + currentUser.logo"
                                            alt
                                            width="40"
                                            height="40"
                                            class="rounded-circle"
                                        />
                                    </router-link>
                                </div>
                                <div class="header-info">
                                    <h6 class="mb-0 font-weight-bold">{{setting.CompanyName}}</h6>
                                    <small class="text-muted"> {{ setting.footer }}</small>
                                </div>
                            </div>
                            <div class="header-right">
                                
                                <i class="i-Full-Screen header-icon" @click="handleFullScreen"></i>
                            </div>
                        </div>
                        <!-- ================= END HEADER ================= -->

                        <!-- ================= STATIONS TIMELINE ================= -->
                        <div class="journeys-section route-overview-section">
                            <div class="section-header">
                                <h5>Route Overview</h5>
                                <div class="transport-legends">
                                    <div class="legend-item">
                                        <div class="legend-dot sea"></div>
                                        <span>Sea</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-dot road"></div>
                                        <span>Road</span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-dot air"></div>
                                        <span>Air</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="journey-item">
                                <div class="journey-card route-overview-card">
                                    <!-- Main Timeline -->
                                    <div class="timeline-wrapper">
                                        <!-- Progress Container -->
                                        <div class="progress-container">
                                            <!-- Background Line -->
                                            <div class="progress-background"></div>
                                            
                                            <!-- Transport Segments -->
                                            <div 
                                                v-for="(segment, index) in transportSegments" 
                                                :key="'segment-' + index"
                                                class="transport-segment"
                                                :class="getModeClass(segment.mode)"
                                                :style="{
                                                    left: segment.start + '%',
                                                    width: segment.width + '%'
                                                }"
                                            ></div>
                                            
                                            <!-- Progress Fill -->
                                            <div 
                                                class="progress-fill"
                                                :style="{ width: vehiclePosition + '%' }"
                                            ></div>
                                            
                                            <!-- Station Markers -->
                                            <div 
                                                v-for="(station, index) in stations" 
                                                :key="'station-' + index"
                                                class="station-bullet"
                                                :style="{ left: station.percentage + '%' }"
                                                :class="getStationClass(station)"
                                            >
                                                <div class="bullet-dot"></div>
                                                <div class="bullet-pulse" v-if="getStationClass(station) === 'current'"></div>
                                            </div>
                                            
                                            <!-- Moving Vehicle -->
                                            <div 
                                                class="moving-vehicle"
                                                :style="{ left: vehiclePosition + '%' }"
                                                :class="getCurrentVehicleMode()"
                                            >
                                                
                                           
                                                <img 
                                                    v-if="getVehicleImage()"
                                                    :src="getVehicleImage()" 
                                                    alt="Vehicle"
                                                    class="vehicle-image"
                                                    />
                                            </div>
                                        </div>
                                        
                                        <!-- Station Labels -->
                                        <div class="station-labels">
                                            <div 
                                                v-for="(station, index) in stations" 
                                                :key="'label-' + index"
                                                class="station-label"
                                                :style="{ left: station.percentage + '%' }"
                                            >
                                                <div class="label-box">
                                                    <div class="station-name">{{ station.name }}</div>
                                                    <div class="station-distance">{{ Math.round(station.percentage) }}%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END STATIONS TIMELINE ================= -->

                        <!-- ================= JOURNEYS LIST ================= -->
                        <div class="journeys-section">
                            <div class="section-header">
                                <h5>Active Shipments</h5>
                                <span class="badge badge-primary">{{ journeys.length }} Active</span>
                            </div>
                            
                            <div class="journeys-list">
                                <div 
                                    v-for="journey in journeys" 
                                    :key="journey.id" 
                                    class="journey-item"
                                >
                                    <div class="journey-card">
                                        <!-- Journey Header -->
                                        <div class="journey-header">
                                            
                                            <div class="journey-info">
                                                <h6 class="journey-title">{{ journey.title }}</h6>
                                                <div class="journey-meta">
                                                    <span class="meta-item">
                                                        <i class="i-Calendar"></i>
                                                        {{ journey.start_date_display }}
                                                    </span>
                                                    <span class="meta-divider">•</span>
                                                    <span class="meta-item">
                                                        <i class="i-Clock"></i>
                                                        {{ journey.days_in_transit }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="journey-status">
                                                <span class="badge" :class="getStatusClass(journey.status)">
                                                    {{ getStatusText(journey.status) }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Journey Progress -->
                                        <div class="journey-progress">
                                            <!-- Current Mode -->
                                            
                                            
                                            <!-- Progress Bar -->
                                            <div class="progress-bar">
                                                <!-- Background -->
                                                <div class="track-background"></div>
                                                
                                                <!-- Mode Segments -->
                                                <div 
                                                    v-for="(segment, index) in getJourneySegments(journey)"
                                                    :key="'journey-segment-' + journey.id + '-' + index"
                                                    class="mode-segment"
                                                    :class="getModeClass(segment.mode)"
                                                    :style="{
                                                        left: segment.start + '%',
                                                        width: segment.width + '%'
                                                    }"
                                                ></div>
                                                
                                                <!-- Station Markers -->
                                                <div 
                                                    class="station-bullet" 
                                                    v-for="station in journey.stations" 
                                                    :key="'bullet-' + journey.id + '-' + station.order"
                                                    :style="{ left: station.percentage + '%' }"
                                                    :class="{
                                                        'passed': station.order < journey.current_station_order,
                                                        'current': station.order === journey.current_station_order,
                                                        'upcoming': station.order > journey.current_station_order
                                                    }"
                                                >
                                                    <div class="bullet-dot"></div>
                                                    <div class="bullet-pulse" v-if="station.order === journey.current_station_order"></div>
                                                </div>
                                                
                                                <!-- Vehicle -->
                                                <div 
                                                    class="journey-vehicle"
                                                    :style="{ left: getJourneyProgress(journey) + '%' }"
                                                    :class="getJourneyMode(journey)"
                                                >
                                                    <img 
                                                        v-if="journey.vehicleImage"
                                                        :src="journey.vehicleImage" 
                                                        alt="Vehicle"
                                                        class="vehicle-image"
                                                        />
                                                </div>
                                                
                                                <!-- Progress Fill -->
                                                <div 
                                                    class="progress-completed"
                                                    :style="{ width: getJourneyProgress(journey) + '%' }"
                                                ></div>
                                            </div>
                                            
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END JOURNEYS LIST ================= -->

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
            vehicleTimer: null,
            currentStationIndex: 0
        };
    },

    computed: {
        ...mapGetters(["currentUser","setting"]),
        
        stations() {
            if (this.journeys.length === 0) return [];
            const referenceJourney = this.journeys[0];
            return referenceJourney.stations || [];
        },

        transportSegments() {
            if (this.stations.length < 2) return [];
            
            const segments = [];
            for (let i = 0; i < this.stations.length - 1; i++) {
                const current = this.stations[i];
                const next = this.stations[i + 1];
                
                segments.push({
                    mode: current.transport_mode || 'road',
                    start: Number(current.percentage),
                    width: Number(next.percentage) - Number(current.percentage),
                    id: i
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

        getStatusClass(status) {
            const classes = {
                pending: 'badge-warning',
                departured: 'badge-primary',
                arrived: 'badge-success',
                delayed: 'badge-danger',
                cancelled: 'badge-secondary'
            };
            return classes[status] || 'badge-secondary';
        },

        getStatusText(status) {
            const statusMap = {
                pending: 'Pending',
                departured: 'Departured',
                arrived: 'Arrived',
                delayed: 'Delayed',
                cancelled: 'Cancelled',
                completed: 'Completed',
            };
            return statusMap[status] || status;
        },

        getCurrentLocation(journey) {
            const currentStop = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            return currentStop ? currentStop.name : 'In Transit';
        },

        getCurrentMode(journey) {
            const currentStation = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            const mode = currentStation?.transport_mode || 'road';
            return mode.charAt(0).toUpperCase() + mode.slice(1);
        },

        getCurrentVehicleMode() {
            const position = this.vehiclePosition;
            for (const segment of this.transportSegments) {
                if (position >= segment.start && position <= segment.start + segment.width) {
                    return 'mode-' + segment.mode;
                }
            }
            return 'mode-road';
        },

        getStationClass(station) {
            // For the overview timeline, determine station state based on vehicle position
            if (Math.abs(this.vehiclePosition - Number(station.percentage)) < 5) {
                return 'current';
            }
            return this.vehiclePosition >= Number(station.percentage) ? 'passed' : 'upcoming';
        },

        getJourneyMode(journey) {
            const currentStation = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            const mode = currentStation?.transport_mode || 'road';
            return 'mode-' + mode;
        },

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

        getModeIcon(mode) {
            const icons = {
                sea: 'i-Ship',
                road: 'i-Truck',
                air: 'i-Plane'
            };
            return icons[mode] || 'i-Truck';
        },

        getModeLabel(mode) {
            const labels = {
                sea: 'Sea',
                road: 'Road',
                air: 'Air'
            };
            return labels[mode] || 'Road';
        },

        getVehicleImage() {
            const position = this.vehiclePosition;
            
            // Find the nearest station based on vehicle position
            let nearestStation = null;
            let minDistance = Infinity;
            
            for (const station of this.stations) {
                const distance = Math.abs(position - Number(station.percentage));
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestStation = station;
                }
            }
            
            // Return vehicleImage from the nearest station if it exists
            if (nearestStation && nearestStation.vehicleImage) {
                console.log("vehicle image",nearestStation.vehicleImage);
                return nearestStation.vehicleImage;
            }
            
            
            // Fallback: find which segment we're in and return mode-based icon
            for (const segment of this.transportSegments) {
                if (position >= segment.start && position <= segment.start + segment.width) {
                    // Return a default image based on transport mode
                    return segment.vehicleImage;
                }
            }
            
            return null;
        },
        
        getDefaultVehicleImage(mode) {
            // You can set default images based on transport mode here
            const defaultImages = {
                sea: '/icons/cargo-ship.png',
                road: '/icons/track.png',
                air: '/icons/airplane.png'
            };
            return defaultImages[mode] || '/icons/track.png';
        },

        getJourneyVehicleIcon(journey) {
            const currentStation = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            const mode = currentStation?.transport_mode || 'road';
            return this.getModeIcon(mode);
        },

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

        getJourneySegments(journey) {
            if (journey.stations.length < 2) return [];
            
            const segments = [];
            for (let i = 0; i < journey.stations.length - 1; i++) {
                const current = journey.stations[i];
                const next = journey.stations[i + 1];
                
                segments.push({
                    mode: current.transport_mode || 'road',
                    start: Number(current.percentage),
                    width: Number(next.percentage) - Number(current.percentage),
                    id: `journey-${journey.id}-${i}`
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

        startVehicleMovement() {
            if (this.vehicleTimer) clearInterval(this.vehicleTimer);
            
            // Find current station based on vehicle position
            const findCurrentStationIndex = () => {
                for (let i = this.stations.length - 1; i >= 0; i--) {
                    if (this.vehiclePosition >= Number(this.stations[i].percentage)) {
                        return i;
                    }
                }
                return 0;
            };
            
            this.vehicleTimer = setInterval(() => {
                this.vehiclePosition += 0.5;
                if (this.vehiclePosition >= 100) this.vehiclePosition = 0;
                this.currentStationIndex = findCurrentStationIndex();
            }, 100);
        },

        GetElementsPos() {
            axios
                .get("getScreenData")
                .then((response) => {
                    this.journeys = response.data.data || [];
                    this.isLoading = false;
                    
                    // Make sure stations have vehicleImage properties
                    if (this.journeys.length > 0 && this.journeys[0].stations) {
                        // Check if stations have vehicleImage, if not add default based on mode
                        this.journeys[0].stations.forEach(station => {
                            if (!station.vehicleImage) {
                                station.vehicleImage = this.getDefaultVehicleImage(station.transport_mode);
                            }
                        });
                    }
                    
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
/* ================= BASE STYLES ================= */
.pos_page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    /* Removed padding */
}

.card-order {
    border-radius: 0;
    background: white;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 0;
}



.header-left {
    display: flex;
    align-items: center;
}



.header-info {
    margin-left: 16px;
}

.header-info h6 {
    font-size: 16px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 2px;
}

.header-info small {
    font-size: 13px;
    color: #718096;
    font-weight: 400;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.live-indicator {
    display: flex;
    align-items: center;
    background: #e8f5e9;
    color: #2e7d32;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.live-indicator .dot {
    width: 8px;
    height: 8px;
    background: #4caf50;
    border-radius: 50%;
    margin-right: 8px;
    animation: pulse 1.5s infinite;
}

.header-icon {
    font-size: 20px;
    color: #666;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 8px;
    border-radius: 8px;
}

.header-icon:hover {
    color: #007bff;
    background: #f0f9ff;
    transform: scale(1.05);
}

/* ================= JOURNEYS SECTION (Used for both sections) ================= */
.journeys-section {
    background: white;
    padding: 24px;
}

.journeys-section.route-overview-section {
    padding-bottom: 0;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.section-header h5 {
    font-size: 18px;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
}

.transport-legends {
    display: flex;
    gap: 20px;
}

.legend-item {
    display: flex;
    align-items: center;
    font-size: 12px;
    color: #666;
    font-weight: 500;
}

.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 8px;
}

.legend-dot.sea { background: #2196f3; }
.legend-dot.road { background: #4caf50; }
.legend-dot.air { background: #ff9800; }

.section-header .badge {
    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
    color: white;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
}

/* ================= ROUTE OVERVIEW SPECIFIC STYLES ================= */
.route-overview-section .journey-item {
    background: white;
    border: 1px solid #f0f2f5;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 0;
}

.route-overview-section .journey-item:hover {
    border-color: #e0e0e0;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    transform: translateY(-1px);
}

.route-overview-card {
    padding: 0;
    background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.route-overview-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,218.7C672,235,768,245,864,224C960,203,1056,149,1152,138.7C1248,128,1344,160,1392,176L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
    background-position: bottom;
    background-repeat: no-repeat;
    opacity: 0.5;
    pointer-events: none;
}

/* Timeline Wrapper */
.timeline-wrapper {
    position: relative;
    z-index: 1;
    padding: 24px;
}

/* Progress Container */
.progress-container {
    position: relative;
    height: 8px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    margin: 60px 0 48px 0; /* Increased top margin for vehicle space */
    overflow: visible;
}

.progress-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 100%;
    background: inherit;
    border-radius: 4px;
}

/* Transport Segments */
.transport-segment {
    position: absolute;
    height: 100%;
    transition: all 0.3s ease;
    border-radius: 4px;
    z-index: 1;
}

.transport-segment.mode-sea {
    background: linear-gradient(90deg, #2196f3, #1976d2);
}

.transport-segment.mode-road {
    background: linear-gradient(90deg, #4caf50, #388e3c);
}

.transport-segment.mode-air {
    background: linear-gradient(90deg, #ff9800, #f57c00);
}

/* Progress Fill */
.progress-fill {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    background: linear-gradient(90deg, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.6));
    border-radius: 4px;
    transition: width 0.3s ease;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    z-index: 2;
}

/* ================= JOURNEYS LIST ================= */
.journeys-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.journey-item {
    background: white;
    border: 1px solid #f0f2f5;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.journey-item:hover {
    border-color: #e0e0e0;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    transform: translateY(-1px);
}

.journey-card {
    padding: 20px;
}

/* Journey Header */
.journey-header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.journey-icon {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    font-size: 20px;
    color: white;
}

.journey-info {
    flex: 1;
}

.journey-title {
    font-size: 15px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 4px;
}

.journey-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    color: #718096;
}

.meta-item {
    display: flex;
    align-items: center;
}

.meta-item i {
    margin-right: 4px;
    font-size: 12px;
}

.meta-divider {
    color: #e0e0e0;
}

.journey-status .badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-warning {
    background: #fff3e0;
    color: #ef6c00;
}

.badge-primary {
    background: #e3f2fd;
    color: #1976d2;
}

.badge-success {
    background: #e8f5e9;
    color: #2e7d32;
}

.badge-danger {
    background: #ffebee;
    color: #c62828;
}

.badge-secondary {
    background: #f5f5f5;
    color: #616161;
}

/* Journey Progress */
.journey-progress {
    margin-top: 20px;
}

.current-mode {
    margin-bottom: 12px;
}

.mode-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.mode-badge.mode-sea {
    background: #e3f2fd;
    color: #1976d2;
}

.mode-badge.mode-road {
    background: #e8f5e9;
    color: #2e7d32;
}

.mode-badge.mode-air {
    background: #fff3e0;
    color: #ef6c00;
}

.mode-badge i {
    margin-right: 6px;
    font-size: 12px;
}

/* Progress Bar */
.progress-bar {
    position: relative;
    height: 6px;
    margin: 40px 0 20px 0; /* Increased top margin for vehicle space */
    border-radius: 3px;
    overflow: visible;
}

.track-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 100%;
    background: #f0f2f5;
    border-radius: 3px;
    z-index: 1;
}

.mode-segment {
    position: absolute;
    height: 100%;
    border-radius: 3px;
    z-index: 2;
}

.mode-segment.mode-sea {
    background: linear-gradient(90deg, #2196f3, #1976d2);
}

.mode-segment.mode-road {
    background: linear-gradient(90deg, #4caf50, #388e3c);
}

.mode-segment.mode-air {
    background: linear-gradient(90deg, #ff9800, #f57c00);
}

/* ================= VEHICLE STYLES (Positioned above progress line) ================= */

/* Moving Vehicle - Route Overview (positioned above the progress line) */
.moving-vehicle {
    position: absolute;
    top: 0; /* Changed from 50% to 0% to position above */
    transform: translate(-50%, -100%); /* Move above the line */
    transition: left 0.3s ease;
    z-index: 20; /* Increased to be above everything */
    animation: float 3s ease-in-out infinite;
}

/* Journey Vehicle - Journey List (positioned above the progress line) */
.journey-vehicle {
    position: absolute;
    top: 0; /* Changed from 50% to 0% to position above */
    transform: translate(-50%, -100%); /* Move above the line */
    z-index: 20; /* Increased to be above everything */
    transition: left 0.3s ease;
    animation: float 2s ease-in-out infinite;
}

/* Vehicle Image Styles - Route Overview */
.route-overview-section .vehicle-image {
    width: 140px;
    height: 70px;
    object-fit: contain;
    margin-bottom: -20px;
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3)); /* Shadow for visibility */
}

/* Vehicle Image Styles - Journey List */
.journeys-list .vehicle-image {
    width: 140px;
    height: 70px;
    object-fit: contain;
    margin-bottom: -16px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3)); /* Shadow for visibility */
}

/* Remove old vehicle-icon styles since we're using direct images */
.moving-vehicle .vehicle-icon,
.journey-vehicle .vehicle-icon {
    display: none;
}

/* ================= COMMON STYLES FOR BOTH SECTIONS ================= */

/* Station Bullets (Common for both timeline and journey list) */
.station-bullet {
    position: absolute;
    top: 50%; /* Stays on the progress line */
    transform: translate(-50%, -50%);
    z-index: 10;
}

.bullet-dot {
    width: 12px;
    height: 12px;
    background: white;
    border: 2px solid #b0bec5;
    border-radius: 50%;
    transition: all 0.3s ease;
}

/* Route Overview specific bullet styles */
.route-overview-section .station-bullet.passed .bullet-dot {
    background: #4caf50;
    border-color: #4caf50;
}

.route-overview-section .station-bullet.current .bullet-dot {
    background: #ffd700;
    border-color: #ffd700;
    transform: scale(1.3);
    box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
}

.route-overview-section .station-bullet.upcoming .bullet-dot {
    background: #f0f2f5;
    border-color: #b0bec5;
}

/* Journey List specific bullet styles */
.journeys-list .station-bullet.passed .bullet-dot {
    background: #4caf50;
    border-color: #4caf50;
}

.journeys-list .station-bullet.current .bullet-dot {
    background: #2196f3;
    border-color: #2196f3;
    transform: scale(1.3);
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2);
}

.journeys-list .station-bullet.upcoming .bullet-dot {
    background: #f0f2f5;
    border-color: #b0bec5;
}

.bullet-pulse {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    animation: pulse 2s infinite;
    z-index: -1;
}

.route-overview-section .bullet-pulse {
    background: rgba(255, 215, 0, 0.2);
}

.journeys-list .bullet-pulse {
    background: rgba(33, 150, 243, 0.2);
}

/* Vehicle Glow (kept for potential use, though currently hidden) */
.vehicle-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 48px;
    height: 48px;
    background: inherit;
    border-radius: 50%;
    opacity: 0.3;
    filter: blur(8px);
    z-index: -1;
}

/* Station Labels */
.station-labels {
    position: relative;
    height: 40px;
}

.station-label {
    position: absolute;
    top: 0;
    transform: translateX(-50%);
    text-align: center;
}

.label-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 8px 12px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    min-width: 100px;
    backdrop-filter: blur(4px);
    transition: all 0.3s ease;
}

.station-label:hover .label-box {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

.station-name {
    font-size: 13px;
    font-weight: 600;
    color: #1a237e;
    margin-bottom: 2px;
    white-space: nowrap;
}

.station-distance {
    font-size: 11px;
    color: #666;
    font-weight: 500;
}

.progress-completed {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    background: linear-gradient(90deg, rgba(33, 150, 243, 0.3), rgba(33, 150, 243, 0.2));
    border-radius: 3px;
    transition: width 0.3s ease;
    z-index: 3;
}

/* Progress Info */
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
    font-weight: 600;
    color: #2d3748;
}

.progress-percentage {
    font-size: 18px;
    font-weight: 700;
    color: #2196f3;
}

/* ================= ANIMATIONS ================= */
@keyframes pulse {
    0% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.5;
    }
    50% {
        transform: translate(-50%, -50%) scale(1.2);
        opacity: 0.2;
    }
    100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.5;
    }
}

@keyframes float {
    0%, 100% {
        transform: translate(-50%, -100%); /* Updated for new position */
    }
    50% {
        transform: translate(-50%, calc(-100% - 5px)); /* Updated for new position */
    }
}

/* ================= RESPONSIVE DESIGN ================= */
@media (max-width: 768px) {

    
    .journeys-section {
        padding: 20px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .transport-legends {
        width: 100%;
        justify-content: flex-start;
    }
    
    .progress-container {
        margin: 50px 0 40px 0; /* Adjusted for mobile */
    }
    
    .label-box {
        min-width: 80px;
    }
    
    .journey-card {
        padding: 16px;
    }
    
    .journey-header {
        flex-wrap: wrap;
    }
    
    .journey-status {
        margin-top: 8px;
        width: 100%;
    }
    
    /* Smaller vehicle images on mobile */
    .route-overview-section .vehicle-image {
        width: 80px;
        height: 50px;
    }
    
    .journeys-list .vehicle-image {
        width: 60px;
        height: 35px;
    }
    
    .progress-bar {
        margin: 35px 0 20px 0; /* Adjusted for mobile */
    }
}

@media (max-width: 576px) {
    .header-info h6 {
        font-size: 14px;
    }
    
    .live-indicator {
        padding: 4px 10px;
        font-size: 11px;
    }
    
    .station-name {
        font-size: 12px;
    }
    
    .label-box {
        min-width: 70px;
        padding: 6px 10px;
    }
    
    .journey-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    
    .meta-divider {
        display: none;
    }
    
    .progress-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .progress-percentage {
        align-self: flex-end;
    }
    
    /* Even smaller vehicle images on very small screens */
    .route-overview-section .vehicle-image {
        width: 140px;
        height: 80px;
    }
    
    .journeys-list .vehicle-image {
        width: 140px;
        height: 80px;
    }
    
    .progress-container {
        margin: 45px 0 35px 0;
    }
    
    .progress-bar {
        margin: 30px 0 15px 0;
    }
}
</style>