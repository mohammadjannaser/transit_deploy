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

                        <!-- ================= JOURNEY SECTION ================= -->
                        <div class="journey-section p-4">
                            <b-row v-for="rowIndex in Math.ceil(journeys.length / 2)" :key="rowIndex" class="mb-3">
                                <!-- First journey in row -->
                                <b-col md="6" class="pr-md-2">
                                    <div v-if="journeys[(rowIndex-1)*2]" class="journey-card">
                                        <div class="journey-info d-flex align-items-center mb-3">
                                            <div class="journey-icon mr-3">
                                                <i :class="journeys[(rowIndex-1)*2].icon"></i>
                                            </div>
                                            <div class="journey-details">
                                                <h5 class="journey-title mb-1">{{ journeys[(rowIndex-1)*2].title }}</h5>
                                                <div class="journey-meta text-muted">
                                                    <small>{{ journeys[(rowIndex-1)*2].days_in_transit }} | Departure: {{ journeys[(rowIndex-1)*2].start_date_display }}</small>
                                                </div>
                                            </div>
                                            <div class="journey-status ml-auto">
                                                <span class="badge" :class="getStatusBadgeClass(journeys[(rowIndex-1)*2].status)">
                                                    {{ getStatusText(journeys[(rowIndex-1)*2].status) }}
                                                </span>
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
                                                    :style="{ width: getCompletedLineWidth(journeys[(rowIndex-1)*2]) + '%' }"
                                                ></div>
                                                
                                                <!-- Vehicle -->
                                                <div 
                                                    class="vehicle position-absolute"
                                                    :style="{ left: getCompletedLineWidth(journeys[(rowIndex-1)*2]) + '%' }"
                                                >
                                                    <img
                                                        :src="journeys[(rowIndex-1)*2].vehicleImage"
                                                        width="25"
                                                        class="vehicle-img"
                                                    />
                                                </div>
                                                
                                                <!-- Stops -->
                                                <div 
                                                    class="stop-dot position-absolute" 
                                                    v-for="stop in journeys[(rowIndex-1)*2].stations"
                                                    :key="stop.order"
                                                    :class="{
                                                        'completed': stop.order <= journeys[(rowIndex-1)*2].current_station_order,
                                                        'current': stop.order === journeys[(rowIndex-1)*2].current_station_order,
                                                        'first-stop': stop.order === 1,
                                                        'last-stop': stop.order === journeys[(rowIndex-1)*2].stations.length
                                                    }"
                                                    :style="{ left: stop.percentage + '%' }"
                                                >
                                                    <div class="dot-inner"></div>
                                                </div>
                                            </div>

                                            <!-- Stop Labels -->
                                            <div class="stop-labels-container position-relative">
                                                <div 
                                                    class="stop-label position-absolute d-flex flex-column" 
                                                    v-for="stop in journeys[(rowIndex-1)*2].stations"
                                                    :key="stop.order"
                                                    :class="{
                                                        'first-stop': stop.order === 1,
                                                        'last-stop': stop.order === journeys[(rowIndex-1)*2].stations.length
                                                    }"
                                                    :style="{ left: stop.percentage + '%' }"
                                                >
                                                    <div class="stop-name">{{ stop.name }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </b-col>

                                <!-- Second journey in row -->
                                <b-col md="6" class="pl-md-2">
                                    <div v-if="journeys[(rowIndex-1)*2 + 1]" class="journey-card">
                                        <div class="journey-info d-flex align-items-center mb-3">
                                            <div class="journey-icon mr-3">
                                                <i :class="journeys[(rowIndex-1)*2 + 1].icon"></i>
                                            </div>
                                            <div class="journey-details">
                                                <h5 class="journey-title mb-1">{{ journeys[(rowIndex-1)*2 + 1].title }}</h5>
                                                <div class="journey-meta text-muted">
                                                    <small>{{ journeys[(rowIndex-1)*2 + 1].id }} | Departure: {{ journeys[(rowIndex-1)*2 + 1].start_date_display }}</small>
                                                </div>
                                            </div>
                                            <div class="journey-status ml-auto">
                                                
                                                <span class="badge" :class="getStatusBadgeClass(journeys[(rowIndex-1)*2 + 1].status)">
                                                    {{ getStatusText(journeys[(rowIndex-1)*2 + 1].status) }}
                                                </span>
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
                                                    :style="{ width: getCompletedLineWidth(journeys[(rowIndex-1)*2 + 1]) + '%' }"
                                                ></div>
                                                
                                                <!-- Vehicle -->
                                                <div 
                                                    class="vehicle position-absolute"
                                                    :style="{ left: getCompletedLineWidth(journeys[(rowIndex-1)*2 + 1]) + '%' }"
                                                >
                                                    <img
                                                        :src="journeys[(rowIndex-1)*2 + 1].vehicleImage"
                                                        width="25"
                                                        class="vehicle-img"
                                                    />
                                                </div>
                                                
                                                <!-- Stops -->
                                                <div 
                                                    class="stop-dot position-absolute" 
                                                    v-for="stop in journeys[(rowIndex-1)*2 + 1].stations"
                                                    :key="stop.order"
                                                    :class="{
                                                        'completed': stop.order <= journeys[(rowIndex-1)*2 + 1].current_station_order,
                                                        'current': stop.order === journeys[(rowIndex-1)*2 + 1].current_station_order,
                                                        'first-stop': stop.order === 1,
                                                        'last-stop': stop.order === journeys[(rowIndex-1)*2 + 1].stations.length
                                                    }"
                                                    :style="{ left: stop.percentage + '%' }"
                                                >
                                                    <div class="dot-inner"></div>
                                                </div>
                                            </div>

                                            <!-- Stop Labels -->
                                            <div class="stop-labels-container position-relative">
                                                <div 
                                                    class="stop-label position-absolute d-flex flex-column" 
                                                    v-for="stop in journeys[(rowIndex-1)*2 + 1].stations"
                                                    :key="stop.order"
                                                    :class="{
                                                        'first-stop': stop.order === 1,
                                                        'last-stop': stop.order === journeys[(rowIndex-1)*2 + 1].stations.length
                                                    }"
                                                    :style="{ left: stop.percentage + '%' }"
                                                >
                                                    <div class="stop-name">{{ stop.name }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </b-col>
                            </b-row>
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
            
    

            journeys: [
                // Sample journey data can be added here
            ]
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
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

            // 🔐 SAFE conversion (string → number)
            const prevPercentage = Number(previousStop.percentage);
            const currentPercentage = Number(currentStation.percentage);

            // Fallback safety (NaN protection)
            if (isNaN(prevPercentage) || isNaN(currentPercentage)) {
                console.warn("Invalid percentage value", {
                    previousStop,
                    currentStation,
                });
                return 0;
            }

            // const progressBetweenStops = 0.5;
            const progressBetweenStops = journey.between_stations_percentage;

            const progress = prevPercentage +(currentPercentage - prevPercentage) * progressBetweenStops;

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

.dropdown-menu-left {
    min-width: 180px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    border-radius: 8px;
}

.menu-icon-grid a {
    display: block;
    padding: 0.5rem 1rem;
    color: #495057;
    text-decoration: none;
    transition: background-color 0.2s;
    border-radius: 4px;
}

.menu-icon-grid a:hover {
    background-color: #f8f9fa;
    color: #007bff;
}

.user img {
    border-radius: 50%;
    border: 2px solid #e9ecef;
    cursor: pointer;
    transition: border-color 0.2s;
}

.user img:hover {
    border-color: #007bff;
}

.dropdown-header {
    padding: 0.75rem 1rem;
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    color: #495057;
    font-weight: 600;
}

.dropdown-item {
    padding: 0.75rem 1rem;
    color: #495057;
    transition: all 0.2s;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #007bff;
    text-decoration: none;
}

/* Journey Section */
.journey-section {
    background: white;
    padding: 1rem !important;
}

.journey-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    height: 100%;
    transition: box-shadow 0.3s ease;
    margin-bottom: 0.5rem;
}

.journey-card:hover {
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.journey-icon {
    width: 35px;
    height: 35px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.journey-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.journey-meta {
    font-size: 0.7rem;
}

.badge {
    padding: 0.25em 0.5em;
    font-size: 0.65rem;
    font-weight: 600;
    border-radius: 20px;
    white-space: nowrap;
}

/* Journey Progress */
.journey-progress {
    position: relative;
}

.progress-container {
    height: 35px;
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
    height: 3px;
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
    height: 3px;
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
    filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));
}

/* Vehicle position adjustments for edges */
.vehicle[style*="left: 0%"] {
    transform: translate(0, -50%) !important;
}

.vehicle[style*="left: 100%"] {
    transform: translate(-100%, -50%) !important;
}

/* Stops */
.stop-dot {
    top: 50%;
    transform: translate(-50%, -50%);
    width: 18px;
    height: 18px;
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
    width: 8px;
    height: 8px;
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
    width: 10px;
    height: 10px;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
}

/* Current stop in blue */
.stop-dot.current .dot-inner {
    background: #007bff;
    width: 12px;
    height: 12px;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
}

/* Stop Labels Container - FIXED for edge labels */
.stop-labels-container {
    margin-top: 0.4rem;
    height: 35px;
    padding: 0 15px;
    width: calc(100% - 30px);
    margin-left: 15px;
    margin-right: 15px;
}

.stop-label {
    top: 0;
    width: 70px;
    min-width: 40px;
    max-width: 80px;
    z-index: 1;
}

/* First stop - align text to left */
.stop-label.first-stop {
    left: 0 !important;
    transform: translateX(0) !important;
    align-items: flex-start !important;
    text-align: left !important;
    margin-left: 0 !important;
}

/* Last stop - align text to right */
.stop-label.last-stop {
    left: 100% !important;
    transform: translateX(-100%) !important;
    align-items: flex-end !important;
    text-align: right !important;
    margin-right: 0 !important;
}

/* Middle stations - keep centered */
.stop-label:not(.first-stop):not(.last-stop) {
    transform: translateX(-50%) !important;
    align-items: center !important;
    text-align: center !important;
}

.stop-name {
    font-size: 0.65rem;
    font-weight: 600;
    color: #2c3e50;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    width: 100%;
    display: block;
}

.stop-time {
    font-size: 0.6rem;
    line-height: 1.1;
    margin-top: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    width: 100%;
    display: block;
}

/* Vehicle floating animation */
@keyframes float {
    0%, 100% {
        transform: translate(-50%, calc(-50% - 1px));
    }
    50% {
        transform: translate(-50%, calc(-50% + 1px));
    }
}

.vehicle {
    animation: float 2s ease-in-out infinite;
}

/* Adjust floating animation for edge vehicles */
.vehicle[style*="left: 0%"] {
    animation: float-edge 2s ease-in-out infinite;
    animation-name: float-edge;
}

.vehicle[style*="left: 100%"] {
    animation: float-edge 2s ease-in-out infinite;
    animation-name: float-edge;
}

@keyframes float-edge {
    0%, 100% {
        transform: translate(0, calc(-50% - 1px));
    }
    50% {
        transform: translate(0, calc(-50% + 1px));
    }
}

@keyframes float-edge-right {
    0%, 100% {
        transform: translate(-100%, calc(-50% - 1px));
    }
    50% {
        transform: translate(-100%, calc(-50% + 1px));
    }
}

.vehicle[style*="left: 100%"] {
    animation-name: float-edge-right;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .journey-title {
        font-size: 0.85rem;
    }
    
    .stop-label {
        width: 60px;
        min-width: 35px;
        max-width: 70px;
    }
    
    .stop-name {
        font-size: 0.6rem;
    }
    
    .stop-time {
        font-size: 0.55rem;
    }
}

@media (max-width: 768px) {
    .journey-section .row {
        flex-direction: column;
    }
    
    .journey-section .col-md-6 {
        width: 100%;
        padding: 0 !important;
    }
    
    .journey-card {
        margin-bottom: 1rem !important;
    }
    
    .journey-info {
        flex-direction: row;
        text-align: left;
    }
    
    .journey-status {
        margin-top: 0;
    }
    
    .stop-label {
        width: 55px;
        min-width: 35px;
        max-width: 65px;
    }
    
    .stop-name {
        font-size: 0.6rem;
    }
    
    .stop-time {
        font-size: 0.55rem;
    }
    
    .vehicle-img {
        width: 22px;
    }
    
    .progress-container,
    .stop-labels-container {
        padding: 0 10px;
        width: calc(100% - 20px);
        margin-left: 10px;
        margin-right: 10px;
    }
}

@media (max-width: 576px) {
    .journey-card {
        padding: 0.75rem;
    }
    
    .progress-container {
        height: 30px;
    }
    
    .stop-label {
        width: 50px;
        min-width: 30px;
        max-width: 55px;
    }
    
    .stop-name {
        font-size: 0.55rem;
        line-height: 1;
    }
    
    .stop-time {
        font-size: 0.5rem;
        line-height: 1;
    }
    
    .vehicle-img {
        width: 20px;
    }
    
    .progress-line-background,
    .progress-line-completed {
        height: 2.5px;
    }
    
    .stop-dot {
        width: 16px;
        height: 16px;
    }
    
    .stop-dot.current .dot-inner {
        width: 10px;
        height: 10px;
    }
    
    .stop-dot.completed .dot-inner {
        width: 9px;
        height: 9px;
    }
    
    .progress-container,
    .stop-labels-container {
        padding: 0 8px;
        width: calc(100% - 16px);
        margin-left: 8px;
        margin-right: 8px;
    }
}

/* Adjust for very small screens */
@media (max-width: 400px) {
    .stop-labels-container {
        display: flex;
        justify-content: space-between;
        height: 30px;
    }
    
    .stop-label {
        position: static !important;
        transform: none !important;
        width: auto;
        min-width: 25px;
        max-width: 40px;
        margin: 0 !important;
    }
    
    .stop-name, .stop-time {
        font-size: 0.5rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .journey-icon {
        width: 30px;
        height: 30px;
        font-size: 0.9rem;
    }
    
    .journey-title {
        font-size: 0.8rem;
    }
    
    .journey-meta {
        font-size: 0.65rem;
    }
    
    .stop-label.first-stop,
    .stop-label.last-stop {
        align-items: center !important;
        text-align: center !important;
    }
}
</style>