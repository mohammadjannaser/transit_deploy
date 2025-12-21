<template>
  <div class="print-container" ref="printContent">
    <!-- Static Company Header -->
    <div class="company-header">
      <h1 class="company-name"> {{ setting.CompanyName }} </h1>
      <p class="company-slogan"> {{ setting.footer }}</p>
      
    </div>

    <div class="document-title">
      <h2>{{ $t('Transit_Information') }}</h2>
    </div>

    <!-- Transit Details -->
    <div class="details-section">
      <h3>{{ $t('Transit_Details') }}</h3>
      <div class="details-grid">
        <div class="detail-column">
          <div class="detail-row">
            <strong>{{ $t('Start_Date') }}:</strong> {{ transit.start_date_display }}
          </div>
          <div class="detail-row">
            <strong>{{ $t('Exporter') }}:</strong> {{ transit.exporter }}
          </div>
          <div class="detail-row">
            <strong>{{ $t('Importer') }}:</strong> {{ transit.importer }}
          </div>
          <div class="detail-row">
            <strong>{{ $t('Serial_Number') }}:</strong> {{ transit.serial_number }}
          </div>
        </div>
        <div class="detail-column">
          <div class="detail-row">
            <strong>{{ $t('Track_Number') }}:</strong> {{ transit.track_number }}
          </div>
          <div class="detail-row">
            <strong>{{ $t('Invoice_Number') }}:</strong> {{ transit.invoice_number }}
          </div>
    
          <div class="detail-row">
            <strong>{{ $t('Status') }}:</strong>
            <span class="status-badge" :class="getStatusClass(transit.status)">
              {{ getStatusText(transit.status) }}
            </span>
          </div>
        </div>
      </div>
      
      <div v-if="transit.description" class="description">
        <strong>{{ $t('Description') }}:</strong>
        <p>{{ transit.description }}</p>
      </div>
      
      <div class="creator">
        <strong>{{ $t('Created_By') }}:</strong> {{ transit.created_by }}
      </div>
    </div>

    <!-- Journey Logs -->
    <div v-if="journeyLogs && journeyLogs.length > 0" class="journey-logs-section">
      <h3>{{ $t('Journey_Logs') }}</h3>
      <table class="journey-table">
        <thead>
          <tr>
            <th>{{ $t('Date_Time') }}</th>
            <th>{{ $t('Status') }}</th>
            <th>{{ $t('Station') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="log in journeyLogs" :key="log.id">
            <td>{{ log.date_time_display }}</td>
            <td>
              <span class="status-badge" :class="getStatusClass(log.status)">
                {{ getStatusText(log.status) }}
              </span>
            </td>
            <td>{{ log.station }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else class="no-logs">
      <p>{{ $t('No_Journey_Logs_Available') }}</p>
    </div>

    <!-- Print Button -->
    <div class="print-button-container d-print-none">
      <button class="print-button" @click="printDocument">
        <i class="i-Printer"></i> {{ $t('Print') }}
      </button>
    </div>
  </div>
</template>

<script>
import { mapGetters } from "vuex";

export default {
  name: 'PrintTransit',
  props: {
    transit: {
      type: Object,
      required: true,
      default: () => ({})
    },
    journeyLogs: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    ...mapGetters(["currentUser","setting"]),
    currentDate() {
      const now = new Date();
      return now.toLocaleDateString() + ' ' + now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }
  },
  methods: {
    getStatusClass(status) {
      const classes = {
        pending: 'status-pending',
        departured: 'status-departured',
        arrived: 'status-arrived',
        delayed: 'status-delayed',
        cancelled: 'status-cancelled',
        completed: 'status-completed',
      };
      return classes[status] || 'status-default';
    },

    getStatusText(status) {
      const statusMap = {
        pending: this.$t('Pending'),
        departured: this.$t('Departured'),
        arrived: this.$t('Arrived'),
        delayed: this.$t('Delayed'),
        cancelled: this.$t('Cancelled'),
        completed: this.$t('Completed'),
      };
      return statusMap[status] || status;
    },

printDocument() {
  // Create a clean HTML string for printing
  const printHTML = `
    <!DOCTYPE html>
    <html>
    <head>
      <title>Transit Information - ${this.transit.track_number}</title>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <style>
        /* RESET EVERYTHING FIRST */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          -webkit-print-color-adjust: exact !important;
          print-color-adjust: exact !important;
        }
        
        /* FORCE WHITE BACKGROUND */
        html, body {
          background: white !important;
          color: black !important;
          font-family: Arial, sans-serif !important;
          font-size: 12pt !important;
          line-height: 1.4 !important;
          margin: 0 !important;
          padding: 15mm !important;
          width: 210mm !important;
          min-height: 297mm !important;
        }
        
        /* COMPANY HEADER */
        .print-company-header {
          text-align: center;
          margin-bottom: 20px;
          border-bottom: 2px solid #000;
          padding-bottom: 10px;
        }
        
        .print-company-name {
          font-size: 24pt;
          font-weight: bold;
          color: #000 !important;
          margin-bottom: 5px;
        }
        
        .print-company-slogan {
          font-size: 12pt;
          color: #666 !important;
          font-style: italic;
          margin-bottom: 10px;
        }
        
        .print-info {
          font-size: 10pt;
          color: #000 !important;
          margin-top: 10px;
        }
        
        /* DOCUMENT TITLE */
        .print-document-title {
          text-align: center;
          margin: 20px 0;
        }
        
        .print-document-title h2 {
          font-size: 18pt;
          color: #000 !important;
          margin-bottom: 10px;
        }
        
        /* SECTIONS */
        .print-section {
          margin: 15px 0;
          padding: 10px;
          border: 1px solid #000 !important;
          page-break-inside: avoid;
        }
        
        .print-section h3 {
          font-size: 14pt;
          color: #000 !important;
          margin-bottom: 10px;
          padding-bottom: 5px;
          border-bottom: 1px solid #000 !important;
        }
        
        /* DETAILS GRID */
        .print-details-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 20px; /* Increased gap between columns */
          margin: 15px 0;
        }
        
        .print-detail-column {
          display: flex;
          flex-direction: column;
          gap: 12px; /* Increased gap between rows */
        }
        
        .print-detail-row {
          display: flex;
          justify-content: space-between;
          align-items: flex-start;
          padding: 8px 0;
          border-bottom: 1px dotted #ccc !important;
          min-height: 24px;
        }
        
        .print-detail-row strong {
          flex: 0 0 140px; /* Fixed width for labels */
          color: #000 !important;
          font-weight: bold;
          text-align: left;
        }
        
        .print-detail-row strong::after {
          content: ":";
          margin-right: 15px; /* Space after colon */
        }
        
        .print-detail-value {
          flex: 1;
          text-align: left;
          color: #000 !important;
          padding-left: 10px;
        }
        
        /* Alternatively, you can use this simpler approach */
        /* .print-detail-row {
          padding: 8px 0;
          border-bottom: 1px dotted #ccc !important;
          display: block;
        }
        
        .print-detail-row strong {
          display: inline-block;
          min-width: 140px;
          color: #000 !important;
          margin-right: 20px; /* Space between label and value */
        } */
        
        /* STATUS BADGES */
        .print-status-badge {
          display: inline-block;
          padding: 4px 12px;
          font-size: 11pt;
          border-radius: 4px;
          border: 1px solid #000 !important;
          font-weight: bold;
          margin-left: 10px;
        }
        
        .print-status-pending { background: #ffc107 !important; color: #000 !important; }
        .print-status-departured { background: #17a2b8 !important; color: white !important; }
        .print-status-arrived { background: #28a745 !important; color: white !important; }
        .print-status-delayed { background: #dc3545 !important; color: white !important; }
        .print-status-cancelled { background: #6c757d !important; color: white !important; }
        .print-status-completed { background: #007bff !important; color: white !important; }
        .print-status-default { background: #ccc !important; color: #000 !important; }
        
        /* DESCRIPTION AND CREATOR */
        .print-description {
          margin-top: 20px;
          padding-top: 15px;
          border-top: 1px solid #ccc !important;
        }
        
        .print-description strong {
          display: block;
          margin-bottom: 8px;
          font-size: 12pt;
        }
        
        .print-description p {
          margin-top: 5px;
          padding-left: 10px;
        }
        
        .print-creator {
          margin-top: 15px;
          padding-top: 15px;
          border-top: 1px solid #ccc !important;
          font-size: 11pt;
        }
        
        .print-creator strong {
          margin-right: 10px;
        }
        
        /* TABLE */
        .print-table {
          width: 100%;
          border-collapse: collapse;
          margin: 15px 0;
        }
        
        .print-table th {
          background: #f0f0f0 !important;
          color: #000 !important;
          font-weight: bold;
          padding: 8px 10px;
          border: 1px solid #000 !important;
          text-align: left;
        }
        
        .print-table td {
          padding: 8px 10px;
          border: 1px solid #000 !important;
          color: #000 !important;
        }
        
        /* PAGE SETUP */
        @page {
          size: A4;
          margin: 15mm;
        }
        
        @media print {
          body {
            background: white !important;
            color: black !important;
          }
          
          /* Hide everything except print content */
          body * {
            visibility: hidden;
          }
          
          .print-content, .print-content * {
            visibility: visible !important;
          }
          
          .print-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
          }
        }
      </style>
    </head>
    <body>
      <div class="print-content">
        <!-- Company Header -->
        <div class="print-company-header">
          <div class="print-company-name">${this.setting.CompanyName}</div>
          <div class="print-company-slogan">${this.setting.footer}</div>
        </div>
        
        <!-- Document Title -->
        <div class="print-document-title">
          <h2>${this.$t('Transit_Information')}</h2>
        </div>
        
        <!-- Transit Details -->
        <div class="print-section">
          <h3>${this.$t('Transit_Details')}</h3>
          <div class="print-details-grid">
            <div class="print-detail-column">
              <div class="print-detail-row">
                <strong>${this.$t('Start_Date')}</strong>
                <span class="print-detail-value">${this.transit.start_date_display || ''}</span>
              </div>
              <div class="print-detail-row">
                <strong>${this.$t('Exporter')}</strong>
                <span class="print-detail-value">${this.transit.exporter || ''}</span>
              </div>
              <div class="print-detail-row">
                <strong>${this.$t('Importer')}</strong>
                <span class="print-detail-value">${this.transit.importer || ''}</span>
              </div>
              <div class="print-detail-row">
                <strong>${this.$t('Serial_Number')}</strong>
                <span class="print-detail-value">${this.transit.serial_number || ''}</span>
              </div>
            </div>
            <div class="print-detail-column">
              <div class="print-detail-row">
                <strong>${this.$t('Track_Number')}</strong>
                <span class="print-detail-value">${this.transit.track_number || ''}</span>
              </div>
              <div class="print-detail-row">
                <strong>${this.$t('Invoice_Number')}</strong>
                <span class="print-detail-value">${this.transit.invoice_number || ''}</span>
              </div>
              <div class="print-detail-row">
                <strong>${this.$t('Status')}</strong>
                <span class="print-detail-value">
                  <span class="print-status-badge print-${this.getStatusClass(this.transit.status)}">
                    ${this.getStatusText(this.transit.status)}
                  </span>
                </span>
              </div>
            </div>
          </div>
          
          ${this.transit.description ? `
          <div class="print-description">
            <strong>${this.$t('Description')}</strong>
            <p>${this.transit.description}</p>
          </div>
          ` : ''}
          
          <div class="print-creator">
            <strong>${this.$t('Created_By')}</strong> ${this.transit.created_by || ''}
          </div>
        </div>
        
        <!-- Journey Logs -->
        ${this.journeyLogs && this.journeyLogs.length > 0 ? `
        <div class="print-section">
          <h3>${this.$t('Journey_Logs')}</h3>
          <table class="print-table">
            <thead>
              <tr>
                <th>${this.$t('Date_Time')}</th>
                <th>${this.$t('Status')}</th>
                <th>${this.$t('Station')}</th>
              </tr>
            </thead>
            <tbody>
              ${this.journeyLogs.map(log => `
              <tr>
                <td>${log.date_time_display || ''}</td>
                <td>
                  <span class="print-status-badge print-${this.getStatusClass(log.status)}">
                    ${this.getStatusText(log.status)}
                  </span>
                </td>
                <td>${log.station || ''}</td>
              </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
        ` : `
        <div class="print-section">
          <p>${this.$t('No_Journey_Logs_Available')}</p>
        </div>
        `}
      </div>
    </body>
    </html>
  `;


      // Create print window
      const printWindow = window.open('', '_blank');
      if (!printWindow) {
        alert('Please allow pop-ups to print this document.');
        return;
      }

      // Write the HTML and print
      printWindow.document.open();
      printWindow.document.write(printHTML);
      printWindow.document.close();

      // Wait for content to load, then print
      printWindow.onload = function() {
        setTimeout(() => {
          printWindow.focus();
          printWindow.print();
          
          // Close window after printing
          printWindow.onafterprint = function() {
            printWindow.close();
          };
        }, 250);
      };
    }
  }
}
</script>

<style scoped>
/* SCREEN STYLES ONLY - These won't affect print */
.print-container {
  background: white;
  padding: 20px;
  max-width: 800px;
  margin: 0 auto;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.company-header {
  text-align: center;
  padding-bottom: 15px;
  border-bottom: 2px solid #007bff;
  margin-bottom: 20px;
}

.company-name {
  font-size: 28px;
  font-weight: bold;
  color: #333;
  margin-bottom: 5px;
}

.company-slogan {
  font-size: 16px;
  color: #666;
  font-style: italic;
  margin-bottom: 15px;
}

.print-info {
  font-size: 14px;
  color: #666;
}

.document-title {
  text-align: center;
  margin: 20px 0;
}

.document-title h2 {
  font-size: 24px;
  color: #333;
}

.details-section {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 5px;
}

.details-section h3 {
  color: #007bff;
  margin-bottom: 15px;
  padding-bottom: 8px;
  border-bottom: 1px solid #eee;
}

.details-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.detail-column {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.detail-row {
  padding: 5px 0;
  border-bottom: 1px dotted #eee;
}

.description {
  margin-top: 15px;
  padding-top: 15px;
  border-top: 1px solid #eee;
}

.creator {
  margin-top: 15px;
  padding-top: 15px;
  border-top: 1px solid #eee;
}

.journey-logs-section {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 5px;
}

.journey-logs-section h3 {
  color: #17a2b8;
  margin-bottom: 15px;
  padding-bottom: 8px;
  border-bottom: 1px solid #eee;
}

.journey-table {
  width: 100%;
  border-collapse: collapse;
}

.journey-table th {
  background: #f8f9fa;
  padding: 10px;
  text-align: left;
  border: 1px solid #dee2e6;
}

.journey-table td {
  padding: 8px 10px;
  border: 1px solid #dee2e6;
}

.no-logs {
  text-align: center;
  padding: 20px;
  color: #666;
  font-style: italic;
  border: 1px dashed #ddd;
  margin: 20px 0;
}

/* Status badges for screen */
.status-badge {
  display: inline-block;
  padding: 4px 10px;
  font-size: 12px;
  font-weight: bold;
  border-radius: 4px;
  margin-left: 8px;
}

.status-pending { background: #ffc107; color: #000; }
.status-departured { background: #17a2b8; color: white; }
.status-arrived { background: #28a745; color: white; }
.status-delayed { background: #dc3545; color: white; }
.status-cancelled { background: #6c757d; color: white; }
.status-completed { background: #007bff; color: white; }
.status-default { background: #6c757d; color: white; }

/* Print button */
.print-button-container {
  text-align: center;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #ddd;
}

.print-button {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}

.print-button:hover {
  background: #0056b3;
}

/* Hide print button when printing */
@media print {
  .d-print-none {
    display: none !important;
  }
  
  /* This ensures our screen styles don't interfere with print */
  .print-container {
    border: none !important;
    padding: 0 !important;
    max-width: none !important;
  }
}
</style>