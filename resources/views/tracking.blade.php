<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Shipment</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Axios -->
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    
    <style>
        body {
            background: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .header {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .logo img {
            border-radius: 8px;
        }
        
        .tracking-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin: 30px 0;
            padding: 25px;
        }
        
        .journey-info {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .journey-icon {
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .journey-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .journey-meta {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .badge {
            padding: 0.35em 0.65em;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
        }
        
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-secondary { background: #e2e3e5; color: #383d41; }
        
        .journey-progress {
            position: relative;
        }
        
        .progress-container {
            height: 35px;
            position: relative;
            margin-bottom: 15px;
            padding: 0 15px;
        }
        
        .progress-line-background {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 3px;
            background: #e9ecef;
            border-radius: 2px;
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .progress-line-completed {
            position: absolute;
            top: 50%;
            left: 0;
            height: 3px;
            border-radius: 2px;
            transform: translateY(-50%);
            z-index: 2;
            background: linear-gradient(90deg, #007bff, #0056b3);
            box-shadow: 0 0 3px rgba(0, 123, 255, 0.3);
            transition: width 0.3s ease;
        }
        
        .vehicle {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 4;
            transition: left 0.3s ease;
        }
        
        .vehicle-img {
            filter: drop-shadow(0 2px 3px rgba(0,0,0,0.2));
        }
        
        .vehicle[style*="left: 0%"] {
            transform: translate(0, -50%) !important;
        }
        
        .vehicle[style*="left: 100%"] {
            transform: translate(-100%, -50%) !important;
        }
        
        .stop-dot {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 18px;
            height: 18px;
            z-index: 3;
        }
        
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
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
            transition: all 0.3s ease;
        }
        
        .stop-dot.completed .dot-inner {
            background: #007bff;
            width: 10px;
            height: 10px;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
        }
        
        .stop-dot.current .dot-inner {
            background: #007bff;
            width: 12px;
            height: 12px;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
        }
        
        .stop-labels-container {
            position: relative;
            margin-top: 10px;
            height: 35px;
            padding: 0 15px;
        }
        
        .stop-label {
            position: absolute;
            top: 0;
            width: 70px;
            z-index: 1;
        }
        
        .stop-label.first-stop {
            left: 0 !important;
            transform: translateX(0) !important;
            text-align: left !important;
        }
        
        .stop-label.last-stop {
            left: 100% !important;
            transform: translateX(-100%) !important;
            text-align: right !important;
        }
        
        .stop-label:not(.first-stop):not(.last-stop) {
            transform: translateX(-50%) !important;
            text-align: center !important;
        }
        
        .stop-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #2c3e50;
            line-height: 1.2;
            white-space: nowrap;
            overflow: wrap;
            text-overflow: ellipsis;
        }
        
        .loading {
            text-align: center;
            padding: 40px;
        }
        
        .loading i {
            font-size: 24px;
            color: #007bff;
        }
        
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .search-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .search-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
        }
        
        .search-button:hover {
            background: #0056b3;
        }
        
        .search-button:disabled {
            background: #a5b4fc;
            cursor: not-allowed;
        }
        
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
        
        .vehicle[style*="left: 0%"] {
            animation: float-edge 2s ease-in-out infinite;
        }
        
        @keyframes float-edge {
            0%, 100% {
                transform: translate(0, calc(-50% - 1px));
            }
            50% {
                transform: translate(0, calc(-50% + 1px));
            }
        }
        
        .vehicle[style*="left: 100%"] {
            animation: float-edge-right 2s ease-in-out infinite;
        }
        
        @keyframes float-edge-right {
            0%, 100% {
                transform: translate(-100%, calc(-50% - 1px));
            }
            50% {
                transform: translate(-100%, calc(-50% + 1px));
            }
        }
        
        .results-section {
            display: none;
        }
        
        .results-section.show {
            display: block;
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .stop-label {
                width: 60px;
            }
            
            .stop-name {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="/">
                        <img src="/images/logo.png" alt="Logo" width="60" height="60">
                    </a>
                </div>
                <h3 class="mb-0">Shipment Tracking</h3>
                <div class="text-end">
                    <small class="text-muted">Customer Support: 700 700 700</small>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Search Box -->
        <div class="search-box">
            <h4 class="mb-4">Track Your Shipment</h4>
            <div class="row">
                <div class="col-md-8">
                    <input 
                        type="text" 
                        id="trackNumber" 
                        class="search-input" 
                        placeholder="Enter tracking number (e.g., TRK123456789)"
                        value="{{ request('track') }}"
                    >
                </div>
                <div class="col-md-4">
                    <button id="trackButton" class="search-button" onclick="trackShipment()">
                        <i class="fas fa-search"></i> Track Shipment
                    </button>
                </div>
            </div>
            <p class="text-muted mt-3 mb-0">
                <small><i class="fas fa-info-circle"></i> Enter your tracking number to get real-time updates</small>
            </p>
        </div>

        <!-- Loading State -->
        <div id="loading" class="loading" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Tracking your shipment...</p>
        </div>

        <!-- Error State -->
        <div id="error" class="error" style="display: none;">
            <p id="errorMessage"></p>
        </div>

        <!-- Results -->
        <div id="results" class="results-section">
            <!-- Results will be loaded here -->
        </div>
    </div>

    <script>
        // DOM elements
        const trackButton = document.getElementById('trackButton');
        const trackNumberInput = document.getElementById('trackNumber');
        const loadingDiv = document.getElementById('loading');
        const errorDiv = document.getElementById('error');
        const errorMessage = document.getElementById('errorMessage');
        const resultsDiv = document.getElementById('results');
        
        // CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        
        // Track shipment function
        async function trackShipment() {
            const trackNumber = trackNumberInput.value.trim();
            
            if (!trackNumber) {
                showError('Please enter a tracking number');
                return;
            }
            
            // Show loading, hide previous results/errors
            showLoading();
            hideError();
            hideResults();
            
            try {
                const response = await axios.post('/tracking/search', {
                    track_number: trackNumber,
                    _token: csrfToken
                });
                
                if (response.data.success) {
                    displayResults(response.data.data);
                } else {
                    showError(response.data.message || 'Failed to track shipment');
                }
            } catch (error) {
                console.error('Tracking error:', error);
                
                if (error.response?.status === 404) {
                    showError(error.response.data.message || 'Tracking number not found');
                } else if (error.response?.status === 422) {
                    showError(error.response.data.errors?.track_number?.[0] || 'Invalid tracking number');
                } else {
                    showError('Network error. Please check your connection.');
                }
            } finally {
                hideLoading();
            }
        }
        
        // Show loading state
        function showLoading() {
            trackButton.disabled = true;
            trackButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Tracking...';
            loadingDiv.style.display = 'block';
        }
        
        // Hide loading state
        function hideLoading() {
            trackButton.disabled = false;
            trackButton.innerHTML = '<i class="fas fa-search"></i> Track Shipment';
            loadingDiv.style.display = 'none';
        }
        
        // Show error
        function showError(message) {
            errorMessage.textContent = message;
            errorDiv.style.display = 'block';
        }
        
        // Hide error
        function hideError() {
            errorDiv.style.display = 'none';
        }
        
        // Show results
        function showResults() {
            resultsDiv.classList.add('show');
        }
        
        // Hide results
        function hideResults() {
            resultsDiv.classList.remove('show');
        }
        
        // Get status badge class
        function getStatusBadgeClass(status) {
            const classes = {
                'pending': 'badge-warning',
                'departured': 'badge-info',
                'arrived': 'badge-success',
                'delayed': 'badge-danger',
                'cancelled': 'badge-secondary'
            };
            return classes[status] || 'badge-secondary';
        }
        
        // Get status text
        function getStatusText(status) {
            const statusMap = {
                'pending': 'Pending',
                'departured': 'Departured',
                'arrived': 'Arrived',
                'delayed': 'Delayed',
                'cancelled': 'Cancelled'
            };
            return statusMap[status] || status;
        }
        
        // Get completed line width
        function getCompletedLineWidth(journey) {
            const currentStationIndex = journey.current_station_order;
            
            if (currentStationIndex === 0) {
                return 0;
            }
            
            if (currentStationIndex === journey.stations.length) {
                return 100;
            }
            
            const currentStation = journey.stations[currentStationIndex];
            const previousStop = journey.stations[currentStationIndex - 1];
            
            const prevPercentage = Number(previousStop.percentage) || 0;
            const currentPercentage = Number(currentStation.percentage) || 100;
            
            if (isNaN(prevPercentage) || isNaN(currentPercentage)) {
                return 0;
            }
            
            const progressBetweenStops = journey.between_stations_percentage || 0;
            const progress = prevPercentage + (currentPercentage - prevPercentage) * progressBetweenStops;
            
            return Math.min(100, Math.max(0, progress));
        }
        
        // Display results
        function displayResults(data) {
            // Create timeline items
            let timelineItems = '';
            if (data.stations && data.stations.length > 0) {
                data.stations.forEach((station, index) => {
                    const isCurrent = station.order === data.current_station_order;
                    const isCompleted = data.current_station_order && station.order < data.current_station_order;
                    
                    timelineItems += `
                        <div 
                            class="stop-dot" 
                            style="left: ${station.percentage}%;"
                            ${station.order === 1 ? 'first-stop' : ''}
                            ${station.order === data.stations.length ? 'last-stop' : ''}
                            ${isCompleted ? 'completed' : ''}
                            ${isCurrent ? 'current' : ''}
                        >
                            <div class="dot-inner"></div>
                        </div>
                    `;
                });
            }
            
            // Create stop labels
            let stopLabels = '';
            if (data.stations && data.stations.length > 0) {
                data.stations.forEach((station, index) => {
                    const isFirst = station.order === 1;
                    const isLast = station.order === data.stations.length;
                    
                    stopLabels += `
                        <div 
                            class="stop-label ${isFirst ? 'first-stop' : ''} ${isLast ? 'last-stop' : ''}"
                            style="left: ${station.percentage}%;"
                        >
                            <div class="stop-name">${station.name}</div>
                        </div>
                    `;
                });
            }
            
            // Determine status and badge
            const status = data.status || 'pending';
            const statusBadgeClass = getStatusBadgeClass(status);
            const statusText = getStatusText(status);
            
            // Get completed line width
            const completedLineWidth = getCompletedLineWidth(data);
            
            // Construct results HTML
            resultsDiv.innerHTML = `
                <div class="tracking-card">
                    <!-- Journey Header -->
                    <div class="journey-info">
                        <div class="journey-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="journey-title">${data.title || 'Shipment Details'}</h5>
                            <div class="journey-meta">
                                <small>${data.days_in_transit || '0 Days Passed'} | Departure: ${data.start_date_display || 'N/A'}</small>
                            </div>
                        </div>
                        <div class="journey-status">
                            <span class="badge ${statusBadgeClass}">
                                ${statusText}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Journey Progress -->
                    <div class="journey-progress">
                        <div class="progress-container">
                            <!-- Background line -->
                            <div class="progress-line-background"></div>
                            
                            <!-- Completed line -->
                            <div 
                                class="progress-line-completed"
                                style="width: ${completedLineWidth}%;"
                            ></div>
                            
                            <!-- Vehicle -->
                            <div 
                                class="vehicle"
                                style="left: ${completedLineWidth}%;"
                            >
                                <img 
                                    src="${data.vehicleImage || '/icons/sedan.png'}"
                                    width="25"
                                    class="vehicle-img"
                                    alt="Vehicle"
                                />
                            </div>
                            
                            <!-- Stops -->
                            ${timelineItems}
                        </div>
                        
                        <!-- Stop Labels -->
                        <div class="stop-labels-container">
                            ${stopLabels}
                        </div>
                    </div>
                    
                    <!-- Shipment Details -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6>Shipment Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Exporter:</strong></td>
                                    <td>${data.exporter || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <td><strong>Importer:</strong></td>
                                    <td>${data.importer || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <td><strong>Invoice:</strong></td>
                                    <td>${data.invoice_number || 'N/A'}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Tracking Details</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Track #:</strong></td>
                                    <td><code>${data.track_number || 'N/A'}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Estimated Arrival:</strong></td>
                                    <td>${data.estimated_arrival_date_display || 'N/A'}</td>
                                </tr>
                                
                            </table>
                        </div>
                    </div>
                </div>
            `;
            
            showResults();
            
            // Scroll to results
            resultsDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Enter key support
        trackNumberInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                trackShipment();
            }
        });
        
        // Auto-track if URL has track parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const trackParam = urlParams.get('track');
            
            if (trackParam) {
                trackNumberInput.value = trackParam;
                trackShipment();
            }
        });
    </script>
</body>
</html>