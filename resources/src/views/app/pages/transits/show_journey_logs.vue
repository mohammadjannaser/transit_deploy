<template>
  <b-modal
    id="ShowJourneyLogsModel"
    size="lg"
    :title="$t('Journey_Logs')"
    hide-footer
  >
    <div v-if="isLoadingJourneyLogs" class="text-center py-4">
      <div class="spinner spinner-primary"></div>
      <p class="mt-2">{{ $t('Loading') }}...</p>
    </div>

    <div v-else>
   
      <!-- Journey Logs Table -->
      <div class="table-responsive">
        <table class="table table-hover table-bordered">
          <thead class="thead-light">
            <tr>
              <th>{{ $t('Date_Time') }}</th>
              <th>{{ $t('Station') }}</th>
              <th>{{ $t('Status') }}</th>
              <th>{{ $t('Description') }}</th>
              <th width="100">{{ $t('Actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(log, index) in journeyLogs" :key="log.id">
              
              <td>{{ log.date_time_display }}</td>
              <td> <strong>{{ log.station }}</strong></td>
              <td>
                <span class="badge" :class="getStatusBadgeClass(log.status)">
                  {{ getStatusText(log.status) }}
                </span>
              </td>
              <td>
                <div v-if="log.description" class="text-wrap" style="max-width: 300px;">
                  {{ log.description }}
                </div>
                <span v-else class="text-muted">-</span>
              </td>
              <td>
                <div class="btn-group btn-group-sm">
                 
                  <button 
                    @click="deleteJourneyLog(log)"
                    class="btn btn-outline-danger btn-sm"
                    :title="$t('Delete')"
                  >
                    <i class="i-Close-Window"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="journeyLogs.length === 0" class="text-center py-5">
          <i class="i-Inbox-Empty text-muted" style="font-size: 48px;"></i>
          <h5 class="mt-3">{{ $t('No_Journey_Logs') }}</h5>
          <p class="text-muted">{{ $t('No_Journey_Logs_Description') }}</p>
        </div>
      </div>


    </div>
  </b-modal>
</template>

<script>
import { mapGetters, mapActions } from "vuex";

export default {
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

  data() {
    return {
      isLoadingJourneyLogs: false,
    };
  },

  computed: {
    // Sort journey logs by date_time
    ...mapGetters("transits", ["journeyLogs", "isLoading", "serverParams"]),

    // Create station map for quick lookup
    stationMap() {
      const map = {};
      this.stations.forEach(station => {
        map[station.id] = station;
      });
      return map;
    }
  },

    mounted() {
    
    this.fetchJourneyLogs();

  },



  watch: {
    transit: {
      immediate: true,
      handler(newTransit) {
        if (newTransit && newTransit.id) {
          this.fetchJourneyLogs();
        }
      }
    }
  },

  methods: {
    ...mapActions("transits", [
      "fetchJourneyLogs",
      "deletejourneyLog"
    ]),

    async fetchJourneyLogs() {
      this.isLoadingJourneyLogs = true;
      try {
        await this.$store.dispatch("transits/fetchJourneyLogs");
      } finally {
        this.isLoadingJourneyLogs = false;
      }
    },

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

    // Edit journey log
    editJourneyLog(journeyLog) {
      this.$emit('edit-journey-log', journeyLog);
      this.$bvModal.hide('ShowJourneyLogsModel');
    },

    // Delete journey log
    async deleteJourneyLog(journeyLog) {
      const result = await this.$swal({
        title: this.$t('Delete.Title'),
        text: this.$t('Delete.JourneyLogText'),
        type: 'warning',
        showCancelButton: true,
      });

      if (result.value) {
        try {
          await this.deletejourneyLog(journeyLog.id);

          this.$swal(
            this.$t('Delete.Deleted'),
            this.$t('Delete.JourneyLogDeleted'),
            'success'
          );
        } catch {
          this.$swal(
            this.$t('Delete.Failed'),
            this.$t('Delete.JourneyLogFailed'),
            'error'
          );
        }
      }
    },


    // Add new journey log
    addNewJourneyLog() {
      this.$emit('add-journey-log');
      this.$bvModal.hide('ShowJourneyLogsModel');
    }
  }
};
</script>

<style scoped>
/* Timeline styling */
.timeline-item {
  position: relative;
}

.timeline-item:not(:last-child):after {
  content: '';
  position: absolute;
  left: 16px;
  top: 30px;
  bottom: -20px;
  width: 2px;
  background-color: #e9ecef;
  z-index: 1;
}

.timeline-dot {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  z-index: 2;
  position: relative;
}

.timeline-dot-warning {
  background-color: #ffc107;
  border: 2px solid #ffc107;
}

.timeline-dot-info {
  background-color: #17a2b8;
  border: 2px solid #17a2b8;
}

.timeline-dot-success {
  background-color: #28a745;
  border: 2px solid #28a745;
}

.timeline-dot-danger {
  background-color: #dc3545;
  border: 2px solid #dc3545;
}

.timeline-dot-secondary {
  background-color: #6c757d;
  border: 2px solid #6c757d;
}

/* Progress container */
.journey-progress-container {
  background: #f8f9fa;
  border-radius: 8px;
}

/* Table styling */
.table th {
  background-color: #f8f9fa;
  border-top: none;
}

.table td {
  vertical-align: middle;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .table-responsive {
    font-size: 0.9rem;
  }
  
  .btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
  }
}
</style>