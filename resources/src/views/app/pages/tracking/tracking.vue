<template>
    <div class="tracking-wrapper">
        <!-- Header -->
        <div class="tracking-header">
            <h1>Track Your Shipment</h1>
            <p>Enter your tracking number to see shipment status</p>
        </div>

        <!-- Search Box -->
        <div class="tracking-box">
            <input
                v-model="trackingNumber"
                type="text"
                placeholder="Enter Tracking Number"
                @keyup.enter="trackShipment"
            />

            <button :disabled="loading" @click="trackShipment">
                {{ loading ? "Tracking..." : "Track" }}
            </button>
        </div>

        <!-- Error -->
        <div v-if="error" class="tracking-error">
            {{ error }}
        </div>

        <!-- Result -->
        <div v-if="shipment" class="tracking-result">
            <div class="tracking-summary">
                <div>
                    <strong>Status:</strong>
                    <span class="status">{{ shipment.status }}</span>
                </div>
                <div>
                    <strong>From:</strong> {{ shipment.from }}
                </div>
                <div>
                    <strong>To:</strong> {{ shipment.to }}
                </div>
                <div>
                    <strong>Estimated Delivery:</strong>
                    {{ shipment.eta }}
                </div>
            </div>

            <!-- Timeline -->
            <div class="tracking-timeline">
                <h3>Shipment History</h3>

                <div
                    v-for="(log, index) in shipment.logs"
                    :key="index"
                    class="timeline-item"
                >
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <p class="time">{{ log.date }} • {{ log.time }}</p>
                        <p class="title">{{ log.title }}</p>
                        <p class="location">{{ log.location }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "TrackingPage",

    data() {
        return {
            trackingNumber: "",
            shipment: null,
            loading: false,
            error: null,
        };
    },

    methods: {
        async trackShipment() {
            if (!this.trackingNumber) {
                this.error = "Please enter a tracking number";
                return;
            }

            this.loading = true;
            this.error = null;
            this.shipment = null;

            try {
                // API EXAMPLE (Laravel)
                const response = await axios.get(
                    `tracking/${this.trackingNumber}`
                );

                this.shipment = response.data.data;
            } catch (e) {
                this.error =
                    "Tracking number not found or shipment not available";
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>

<style scoped>
.tracking-wrapper {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
    font-family: "Calibri", sans-serif;
}

.tracking-header {
    text-align: center;
    margin-bottom: 30px;
}

.tracking-header h1 {
    font-size: 32px;
    font-weight: bold;
}

.tracking-box {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.tracking-box input {
    flex: 1;
    padding: 14px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.tracking-box button {
    padding: 14px 24px;
    background: #ffcc00;
    border: none;
    font-weight: bold;
    cursor: pointer;
    border-radius: 6px;
}

.tracking-box button:disabled {
    opacity: 0.6;
}

.tracking-error {
    color: #c0392b;
    margin-top: 15px;
}

.tracking-result {
    margin-top: 30px;
}

.tracking-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
}

.status {
    color: #27ae60;
    font-weight: bold;
}

.tracking-timeline {
    margin-top: 30px;
}

.timeline-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.timeline-dot {
    width: 14px;
    height: 14px;
    background: #ffcc00;
    border-radius: 50%;
    margin-top: 6px;
}

.timeline-content {
    background: #fff;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.time {
    font-size: 13px;
    color: #888;
}

.title {
    font-weight: bold;
    margin: 5px 0;
}

.location {
    font-size: 14px;
    color: #555;
}

@media (max-width: 600px) {
    .tracking-box {
        flex-direction: column;
    }
}
</style>
