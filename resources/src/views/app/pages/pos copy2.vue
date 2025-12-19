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
                                        width="60"
                                        height="60"
                                    />
                                </router-link>
                            </div>

                            <div class="header-part-right">
                                <i class="i-Full-Screen header-icon d-none d-sm-inline-block" @click="handleFullScreen"></i>
                            </div>
                        </div>
                        <!-- ================= END HEADER ================= -->

                        <!-- ================= COMMON STOPS HEADER ================= -->
                        <div class="common-stops-header p-4 border-bottom" v-if="commonStops.length > 0">
                            <h6 class="stops-title mb-3 text-center">All Transit Stops</h6>
                            <div class="stops-container">
                                <div class="stops-wrapper d-flex justify-content-between">
                                    <div class="stop-item" v-for="(stop, index) in commonStops" :key="index">
                                        <div class="stop-icon">
                                            <i class="i-Location-2"></i>
                                        </div>
                                        <div class="stop-name">{{ stop }}</div>
                                        <div class="stop-line" v-if="index < commonStops.length - 1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END COMMON STOPS HEADER ================= -->

                        <!-- ================= JOURNEY SECTION ================= -->
                        <div class="journey-section p-4">
                            <div v-for="journey in journeys" :key="journey.id" class="journey-row mb-4">
                                <div class="journey-card">
                                    <div class="journey-info d-flex align-items-center mb-3">
                                        <div class="journey-icon mr-3">
                                            <i :class="journey.icon"></i>
                                        </div>
                                        <div class="journey-details flex-grow-1">
                                            <h5 class="journey-title mb-1">{{ journey.title }}</h5>
                                            <div class="journey-meta text-muted d-flex justify-content-between">
                                                <small>{{ journey.days_in_transit }} | Departure: {{ journey.start_date_display }}</small>
                                                <span class="badge ml-2" :class="getStatusBadgeClass(journey.status)">
                                                    {{ getStatusText(journey.status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="journey-progress">
                                        <!-- Progress Line with Vehicle -->
                                        <div class="progress-container position-relative mb-2">
                                            <!-- Background line -->
                                            <div class="progress-line-background position-absolute w-100"></div>
                                            
                                            <!-- Completed line -->
                                            <div 
                                                class="progress-line-completed position-absolute"
                                                :style="{ width: getCompletedLineWidth(journey) + '%' }"
                                            ></div>
                                            
                                            <!-- Vehicle -->
                                            <div 
                                                class="vehicle position-absolute"
                                                :style="{ left: getCompletedLineWidth(journey) + '%' }"
                                            >
                                                <img
                                                    :src="journey.vehicleImage"
                                                    width="30"
                                                    class="vehicle-img"
                                                />
                                            </div>
                                            
                                            <!-- Stops (only dots, no labels) -->
                                            <div 
                                                class="stop-dot position-absolute" 
                                                v-for="stop in journey.stations"
                                                :key="stop.order"
                                                :class="{
                                                    'completed': stop.order <= journey.current_station_order,
                                                    'current': stop.order === journey.current_station_order,
                                                    'first-stop': stop.order === 1,
                                                    'last-stop': stop.order === journey.stations.length
                                                }"
                                                :style="{ left: stop.percentage + '%' }"
                                            >
                                                <div class="dot-inner"></div>
                                            </div>
                                        </div>

                                        <!-- Journey Progress Info -->
                                        <div class="journey-progress-info d-flex justify-content-between align-items-center">
                                            <div class="current-location">
                                                <small class="text-muted">Current Location:</small>
                                                <div class="location-name">
                                                    {{ getCurrentLocation(journey) }}
                                                </div>
                                            </div>
                                            <div class="progress-stats">
                                                <small class="text-muted">
                                                    {{ journey.current_station_order }} of {{ journey.stations.length }} stops
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END JOURNEY SECTION ================= -->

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
        title: "POS",
    },

    data() {
        return {
            currentLang: "",
            isLoading: true,
            journeys: []
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
        
        // Extract all unique stops from all journeys
        commonStops() {
            const allStops = new Set();
            this.journeys.forEach(journey => {
                journey.stations.forEach(stop => {
                    allStops.add(stop.name);
                });
            });
            return Array.from(allStops);
        }
    },

    mounted() {
        this.changeSidebarProperties();
        this.GetElementsPos();
    },

    methods: {
        ...mapActions(["changeSidebarProperties", "logout"]),

        // Status styling methods
        getStatusClass(status) {
            const classes = {
                pending: 'timeline-dot-warning',
                departured: 'timeline-dot-info',
                arrived: 'timeline-dot-success',
                delayed: 'timeline-dot-danger',
                cancelled: 'timeline-dot-secondary'
            };
            return classes[status] || 'timeline-dot-secondary';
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

        // Get current location name for a journey
        getCurrentLocation(journey) {
            const currentStop = journey.stations.find(
                stop => stop.order === journey.current_station_order
            );
            return currentStop ? currentStop.name : 'Unknown';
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
            const current_stationIndex = journey.current_station_order;

            if (current_stationIndex === 0) {
                return 0;
            }

            if (current_stationIndex === journey.stations.length) {
                return 100;
            }

            const currentStation = journey.stations[current_stationIndex];
            const previousStop = journey.stations[current_stationIndex - 1];

            const prevPercentage = Number(previousStop.percentage);
            const currentPercentage = Number(currentStation.percentage);

            if (isNaN(prevPercentage) || isNaN(currentPercentage)) {
                console.warn("Invalid percentage value", {
                    previousStop,
                    currentStation,
                });
                return 0;
            }

            const progressBetweenStops = journey.between_stations_percentage;
            const progress = prevPercentage + (currentPercentage - prevPercentage) * progressBetweenStops;
            const completedLine = Math.min(100, Math.max(0, progress));

            return completedLine;
        },

        GetElementsPos() {
            axios
                .get("getScreenData")
                .then((response) => {
                    console.log("Response data:", response.data);
                    this.journeys = response.data.data || [];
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
    background: #f8f9fa;
}

.card-order {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden;
}

.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: white;
    border-bottom: 1px solid #e9ecef;
}

.logo img {
    border-radius: 8px;
}

.header-part-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-icon {
    font-size: 1.2rem;
    color: #6c757d;
    cursor: pointer;
    transition: color 0.2s;
}

.header-icon:hover {
    color: #007bff;
}

/* Common Stops Header */
.common-stops-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.stops-title {
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stops-container {
    overflow-x: auto;
    padding: 1rem 0;
}

.stops-wrapper {
    min-width: 800px;
    position: relative;
}

.stop-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    flex: 1;
}

.stop-icon {
    width: 36px;
    height: 36px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stop-icon i {
    color: #667eea;
    font-size: 1rem;
}

.stop-name {
    font-size: 0.8rem;
    font-weight: 500;
    text-align: center;
    color: white;
    max-width: 100px;
    word-wrap: break-word;
    line-height: 1.2;
}

.stop-line {
    position: absolute;
    top: 18px;
    right: -50%;
    width: 100%;
    height: 2px;
    background: rgba(255,255,255,0.5);
    z-index: 1;
}

/* Journey Section */
.journey-section {
    background: white;
    padding: 1rem !important;
}

.journey-row {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1.5rem;
}

.journey-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.journey-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    transition: box-shadow 0.3s ease;
}

.journey-card:hover {
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.journey-icon {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #495057;
}

.journey-title {
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.journey-meta {
    font-size: 0.8rem;
}

.badge {
    padding: 0.3em 0.8em;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 20px;
    white-space: nowrap;
}

/* Journey Progress */
.journey-progress {
    position: relative;
}

.progress-container {
    height: 40px;
    position: relative;
    margin-bottom: 0.5rem !important;
    padding: 0 15px;
    width: calc(100% - 30px);
    margin-left: 15px;
    margin-right: 15px;
}

/* Background line */
.progress-line-background {
    top: 50%;
    left: 0;
    height: 4px;
    background: #e9ecef;
    border-radius: 2px;
    transform: translateY(-50%);
    z-index: 1;
    width: 100%;
}

/* Completed line */
.progress-line-completed {
    top: 50%;
    left: 0;
    height: 4px;
    border-radius: 2px;
    transform: translateY(-50%);
    z-index: 2;
    transition: width 0.3s ease;
    background: linear-gradient(90deg, #007bff, #0056b3);
    box-shadow: 0 0 3px rgba(0, 123, 255, 0.3);
}

/* Vehicle */
.vehicle {
    top: 50%;
    transform: translate(-50%, -50%);
    z-index: 4;
    transition: left 0.3s ease;
}

.vehicle-img {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

/* Vehicle position adjustments for edges */
.vehicle[style*="left: 0%"] {
    transform: translate(0, -50%) !important;
}

.vehicle[style*="left: 100%"] {
    transform: translate(-100%, -50%) !important;
}

/* Stops (dots only) */
.stop-dot {
    top: 50%;
    transform: translate(-50%, -50%);
    width: 20px;
    height: 20px;
    z-index: 3;
}

/* Adjust first and last stop positioning */
.stop-dot.first-stop {
    left: 0 !important;
    transform: translate(0, -50%) !important;
}

.stop-dot.last-stop {
    left: 100% !important;
    transform: translate(-100%, -50%) !important;
}

.dot-inner {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #adb5bd;
    transition: all 0.3s ease;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1;
}

/* All completed stations in blue */
.stop-dot.completed .dot-inner {
    background: #007bff;
    width: 12px;
    height: 12px;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
}

/* Current stop in blue */
.stop-dot.current .dot-inner {
    background: #007bff;
    width: 16px;
    height: 16px;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
}

/* Journey Progress Info */
.journey-progress-info {
    margin-top: 0.5rem;
    padding: 0 15px;
}

.current-location {
    font-weight: 500;
    color: #2c3e50;
}

.location-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #007bff;
}

.progress-stats {
    font-size: 0.85rem;
}

/* Vehicle floating animation */
@keyframes float {
    0%, 100% {
        transform: translate(-50%, calc(-50% - 2px));
    }
    50% {
        transform: translate(-50%, calc(-50% + 2px));
    }
}

.vehicle {
    animation: float 2s ease-in-out infinite;
}

.vehicle[style*="left: 0%"] {
    animation-name: float-edge;
}

.vehicle[style*="left: 100%"] {
    animation-name: float-edge-right;
}

@keyframes float-edge {
    0%, 100% {
        transform: translate(0, calc(-50% - 2px));
    }
    50% {
        transform: translate(0, calc(-50% + 2px));
    }
}

@keyframes float-edge-right {
    0%, 100% {
        transform: translate(-100%, calc(-50% - 2px));
    }
    50% {
        transform: translate(-100%, calc(-50% + 2px));
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stops-wrapper {
        min-width: 600px;
    }
    
    .stop-name {
        font-size: 0.7rem;
        max-width: 80px;
    }
    
    .stop-icon {
        width: 32px;
        height: 32px;
    }
    
    .journey-icon {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
    
    .journey-title {
        font-size: 0.9rem;
    }
    
    .journey-meta {
        font-size: 0.75rem;
    }
    
    .progress-container {
        height: 35px;
    }
    
    .vehicle-img {
        width: 25px;
    }
}

@media (max-width: 576px) {
    .stops-wrapper {
        min-width: 500px;
    }
    
    .stop-name {
        font-size: 0.65rem;
        max-width: 70px;
    }
    
    .stop-icon {
        width: 28px;
        height: 28px;
    }
    
    .journey-card {
        padding: 0.75rem;
    }
    
    .journey-info {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .journey-icon {
        margin-bottom: 0.5rem;
    }
    
    .journey-details {
        width: 100%;
    }
    
    .journey-meta {
        flex-direction: column !important;
        align-items: flex-start !important;
    }
    
    .badge {
        margin-top: 0.25rem;
        align-self: flex-start;
    }
    
    .progress-container {
        height: 30px;
        padding: 0 10px;
        width: calc(100% - 20px);
        margin-left: 10px;
        margin-right: 10px;
    }
    
    .vehicle-img {
        width: 22px;
    }
    
    .progress-line-background,
    .progress-line-completed {
        height: 3px;
    }
    
    .stop-dot {
        width: 16px;
        height: 16px;
    }
    
    .stop-dot.current .dot-inner {
        width: 12px;
        height: 12px;
    }
    
    .stop-dot.completed .dot-inner {
        width: 10px;
        height: 10px;
    }
    
    .journey-progress-info {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .progress-stats {
        margin-top: 0.5rem;
    }
}

@media (max-width: 400px) {
    .stops-wrapper {
        min-width: 400px;
    }
    
    .stop-name {
        font-size: 0.6rem;
        max-width: 60px;
    }
    
    .stop-icon {
        width: 24px;
        height: 24px;
    }
    
    .stop-line {
        right: -60%;
    }
    
    .journey-title {
        font-size: 0.85rem;
    }
    
    .journey-meta {
        font-size: 0.7rem;
    }
    
    .location-name {
        font-size: 0.8rem;
    }
}
</style>