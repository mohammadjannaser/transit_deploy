<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    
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
        
        /* ========== DESKTOP PROGRESS BAR STYLES ========== */
        .timeline-wrapper {
            position: relative;
            z-index: 1;
            display: block;
        }

        .progress-container {
            position: relative;
            height: 6px;
            background: #f0f2f5;
            border-radius: 3px;
            margin: 40px 0 60px 0;
            overflow: visible;
        }

        .progress-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: inherit;
            border-radius: 3px;
        }

        .transport-segment {
            position: absolute;
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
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

        .progress-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(33, 150, 243, 0.3), rgba(33, 150, 243, 0.2));
            border-radius: 3px;
            transition: width 0.3s ease;
            box-shadow: 0 0 8px rgba(33, 150, 243, 0.3);
            z-index: 2;
        }

        .station-bullet {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
        }

        .bullet-dot {
            width: 10px;
            height: 10px;
            background: white;
            border: 2px solid #b0bec5;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .station-bullet.passed .bullet-dot {
            background: #4caf50;
            border-color: #4caf50;
        }

        .station-bullet.current .bullet-dot {
            background: #2196f3; /* Changed to blue */
            border-color: #2196f3; /* Changed to blue */
            transform: scale(1.2);
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2); /* Changed to blue */
        }

        .station-bullet.upcoming .bullet-dot {
            background: #f0f2f5;
            border-color: #b0bec5;
        }

        .bullet-pulse {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(33, 150, 243, 0.2); /* Changed to blue */
            animation: pulse 2s infinite;
            z-index: -1;
        }

        .moving-vehicle {
            position: absolute;
            top: 0;
            transform: translate(-50%, -100%);
            transition: left 0.3s ease;
            z-index: 25;
            animation: float 3s ease-in-out infinite;
        }

        .vehicle-image {
            width: 120px;
            height: 60px;
            object-fit: contain;
            margin-bottom: -12px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
        }

        .station-labels {
            position: relative;
            height: 45px;
            margin-top: -25px;
        }

        .station-label {
            position: absolute;
            text-align: center;
            z-index: 15;
        }

        .station-label:not(.first-station):not(.last-station) {
            transform: translateX(-50%);
        }

        .station-label.first-station {
            transform: none;
            text-align: left;
        }

        .station-label.last-station {
            transform: translateX(-100%);
            text-align: right;
        }

        .station-label.label-top {
            top: 0;
            margin-top: -12px;
        }

        .station-label.label-bottom {
            bottom: 0;
        }

        .label-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            padding: 6px 10px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
            backdrop-filter: blur(4px);
            transition: all 0.3s ease;
            min-width: 100px;
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            gap: 8px;
            border: 1px solid #e9ecef;
        }

        .station-label:hover .label-box {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .station-name {
            font-size: 12px;
            font-weight: 600;
            color: #1a237e;
            margin-right: 6px;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .station-distance {
            font-size: 10px;
            color: #666;
            font-weight: 600;
            background: #f0f2f5;
            padding: 2px 6px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .transport-legends {
            display: flex;
            gap: 16px;
            margin-top: 10px;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .legend-dot.sea { background: #2196f3; }
        .legend-dot.road { background: #4caf50; }
        .legend-dot.air { background: #ff9800; }

        /* ========== MOBILE VERTICAL TIMELINE STYLES ========== */
        .mobile-timeline {
            display: none;
            position: relative;
            padding: 20px 0;
            margin: 20px 0;
        }

        .mobile-timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #e0e0e0, #e0e0e0);
            z-index: 1;
        }

        .mobile-station {
            position: relative;
            display: flex;
            margin-bottom: 30px;
            z-index: 2;
        }

        .mobile-station:last-child {
            margin-bottom: 0;
        }

        .mobile-station-bullet {
            position: relative;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            z-index: 2;
        }

        .mobile-station-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: white;
            border: 3px solid #b0bec5;
            position: absolute;
            left: 10px;
            top: 10px;
            transition: all 0.3s ease;
            z-index: 3;
        }

        .mobile-station.passed .mobile-station-dot {
            background: #4caf50;
            border-color: #4caf50;
        }

        .mobile-station.current .mobile-station-dot {
            background: #2196f3; /* Changed to blue */
            border-color: #2196f3; /* Changed to blue */
            transform: scale(1.2);
            box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.2); /* Changed to blue */
        }

        .mobile-station-content {
            flex: 1;
            margin-left: 15px;
            padding: 12px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .mobile-station.passed .mobile-station-content {
            border-left-color: #4caf50;
            background: #f8fff8;
        }

        .mobile-station.current .mobile-station-content {
            border-left-color: #2196f3; /* Changed to blue */
            background: #f0f8ff; /* Light blue background */
            transform: translateX(5px);
        }

        .mobile-station-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .mobile-station-name {
            font-weight: 600;
            color: #1a237e;
            font-size: 14px;
            flex: 1;
        }

        .mobile-station.current .mobile-station-name {
            color: #1976d2; /* Darker blue for current station name */
        }

        .mobile-station-percent {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            background: #f0f2f5;
            padding: 4px 8px;
            border-radius: 12px;
        }

        .mobile-station.current .mobile-station-percent {
            background: #e3f2fd; /* Light blue background for current percent */
            color: #1976d2; /* Blue text for current percent */
        }

        .mobile-station-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }

        .mobile-station-mode {
            display: flex;
            align-items: center;
            font-size: 12px;
            color: #666;
        }

        .mobile-mode-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .mobile-vehicle-indicator {
            position: absolute;
            left: 10px;
            transition: top 0.5s ease;
            z-index: 4;
            animation: mobileFloat 3s ease-in-out infinite;
        }

        .mobile-vehicle-icon {
            width: 30px;
            height: 30px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            border: 2px solid #2196f3; /* Changed to blue */
        }

        .mobile-vehicle-icon img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        /* Removed .mobile-current-location styles */

        /* Mobile timeline transport segments */
        .mobile-transport-line {
            position: absolute;
            left: 20px;
            height: 2px;
            background: #4caf50;
            z-index: 1;
        }

        /* Responsive breakpoints */
        @media (max-width: 768px) {
            .timeline-wrapper {
                display: none;
            }
            
            .mobile-timeline {
                display: block;
            }
            
            .header .d-flex {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .header .text-end {
                text-align: center !important;
            }
            
            .tracking-card {
                padding: 15px;
                margin: 15px 0;
            }
            
            .journey-info {
                flex-direction: column;
                text-align: center;
            }
            
            .journey-icon {
                margin-right: 0;
                margin-bottom: 10px;
            }
            
            .search-box {
                padding: 20px;
            }
            
            .search-input {
                padding: 12px;
            }
            
            .search-button {
                padding: 12px;
            }
        }

        @media (min-width: 769px) {
            .mobile-timeline {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .mobile-station-bullet {
                width: 35px;
            }
            
            .mobile-station-dot {
                left: 7.5px;
            }
            
            .mobile-station-content {
                margin-left: 10px;
                padding: 10px;
            }
            
            .mobile-station-name {
                font-size: 13px;
            }
            
            .mobile-station-percent {
                font-size: 11px;
                padding: 3px 6px;
            }
            
            .mobile-timeline::before {
                left: 17.5px;
            }
            
            .mobile-vehicle-indicator {
                left: 7.5px;
            }
        }

        /* Animations */
        @keyframes pulse {
            0% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.5;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.1);
                opacity: 0.2;
            }
            100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.5;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translate(-50%, -100%);
            }
            50% {
                transform: translate(-50%, calc(-100% - 5px));
            }
        }

        @keyframes mobileFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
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
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="/">
                        <img src="/images/{{ $companyLogo }}" alt="Logo" width="150" height="40">
                    </a>
                </div>
                <h3 class="mb-0">{{ $companyName }}</h3>
                <div class="text-end">
                    <small class="text-muted">Customer Support: {{ $supportPhone }}</small>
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
        
        // Get mode color
        function getModeColor(mode) {
            const colors = {
                'sea': '#2196f3',
                'road': '#4caf50',
                'air': '#ff9800'
            };
            return colors[mode] || '#666';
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
        
        // Get current station
        function getCurrentStation(journey) {
            const completedLineWidth = getCompletedLineWidth(journey);
            
            if (!journey.stations || journey.stations.length === 0) {
                return null;
            }
            
            // Find the station that is closest to the current progress
            let currentStation = journey.stations[0];
            let minDiff = Math.abs(completedLineWidth - Number(currentStation.percentage));
            
            for (let i = 1; i < journey.stations.length; i++) {
                const station = journey.stations[i];
                const diff = Math.abs(completedLineWidth - Number(station.percentage));
                if (diff < minDiff) {
                    minDiff = diff;
                    currentStation = station;
                }
            }
            
            return currentStation;
        }
        
        // Display results
        function displayResults(data) {
            // Calculate transport segments for desktop
            const transportSegments = [];
            if (data.stations && data.stations.length > 1) {
                for (let i = 0; i < data.stations.length - 1; i++) {
                    const current = data.stations[i];
                    const next = data.stations[i + 1];
                    
                    const segment = {
                        mode: current.transport_mode || 'road',
                        start: Number(current.percentage),
                        width: Number(next.percentage) - Number(current.percentage),
                        id: i
                    };
                    
                    transportSegments.push(segment);
                }
            }
            
            // Create transport segments HTML for desktop
            let segmentsHTML = '';
            transportSegments.forEach(segment => {
                segmentsHTML += `
                    <div 
                        class="transport-segment mode-${segment.mode}"
                        style="left: ${segment.start}%; width: ${segment.width}%;"
                    ></div>
                `;
            });
            
            // Create station bullets for desktop
            let stationBullets = '';
            if (data.stations && data.stations.length > 0) {
                const completedLineWidth = getCompletedLineWidth(data);
                
                data.stations.forEach((station, index) => {
                    const stationPercent = Number(station.percentage);
                    let stationClass = 'upcoming';
                    
                    if (completedLineWidth >= stationPercent) {
                        stationClass = 'passed';
                    }
                    
                    // Check if current station (with tolerance)
                    if (Math.abs(completedLineWidth - stationPercent) < 5) {
                        stationClass = 'current';
                    }
                    
                    stationBullets += `
                        <div 
                            class="station-bullet ${stationClass}"
                            style="left: ${station.percentage}%;"
                        >
                            <div class="bullet-dot"></div>
                            ${stationClass === 'current' ? '<div class="bullet-pulse"></div>' : ''}
                        </div>
                    `;
                });
            }
            
            // Create staggered station labels for desktop
            let stationLabels = '';
            if (data.stations && data.stations.length > 0) {
                data.stations.forEach((station, index) => {
                    const stationPercent = Number(station.percentage);
                    
                    const isFirst = index === 0;
                    const isLast = index === data.stations.length - 1;
                    const positionClass = isFirst ? 'first-station' : (isLast ? 'last-station' : '');
                    const labelPosition = index % 2 === 0 ? 'label-top' : 'label-bottom';
                    const finalLabelPosition = isFirst || isLast ? 'label-top' : labelPosition;
                    
                    stationLabels += `
                        <div 
                            class="station-label ${positionClass} ${finalLabelPosition}"
                            style="left: ${stationPercent}%;"
                        >
                            <div class="label-box">
                                <span class="station-name">${station.name}</span>
                                <span class="station-distance">${Math.round(stationPercent)}%</span>
                            </div>
                        </div>
                    `;
                });
            }
            
            // Create mobile timeline stations
            let mobileStationsHTML = '';
            if (data.stations && data.stations.length > 0) {
                const completedLineWidth = getCompletedLineWidth(data);
                
                data.stations.forEach((station, index) => {
                    const stationPercent = Number(station.percentage);
                    let stationClass = '';
                    
                    if (completedLineWidth >= stationPercent) {
                        stationClass = 'passed';
                    }
                    
                    if (Math.abs(completedLineWidth - stationPercent) < 5) {
                        stationClass = 'current';
                    }
                    
                    const modeColor = getModeColor(station.transport_mode || 'road');
                    const modeText = station.transport_mode === 'sea' ? 'Sea' : 
                                   station.transport_mode === 'air' ? 'Air' : 'Road';
                    
                    mobileStationsHTML += `
                        <div class="mobile-station ${stationClass}" data-percent="${stationPercent}">
                            <div class="mobile-station-bullet">
                                <div class="mobile-station-dot"></div>
                            </div>
                            <div class="mobile-station-content">
                                <div class="mobile-station-header">
                                    <span class="mobile-station-name">${station.name}</span>
                                    <span class="mobile-station-percent">${Math.round(stationPercent)}%</span>
                                </div>
                                <div class="mobile-station-details">
                                    <div class="mobile-station-mode">
                                        <span class="mobile-mode-dot" style="background: ${modeColor}"></span>
                                        ${modeText} Transport
                                    </div>
                                    <small class="text-muted">${station.description || ''}</small>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            // Get completed line width
            const completedLineWidth = getCompletedLineWidth(data);
            
            // Get vehicle image based on current position
            function getVehicleImage() {
                let currentVehicleImage = data.vehicleImage || '/icons/track.png';
                const position = completedLineWidth;
                
                // Find current station based on position
                if (data.stations) {
                    for (let i = 0; i < data.stations.length; i++) {
                        const station = data.stations[i];
                        const stationPercent = Number(station.percentage);
                        
                        if (position <= stationPercent && station.vehicleImage) {
                            currentVehicleImage = station.vehicleImage;
                            break;
                        }
                    }
                }
                
                return currentVehicleImage;
            }
            
            // Determine status and badge
            const status = data.status || 'pending';
            const statusBadgeClass = getStatusBadgeClass(status);
            const statusText = getStatusText(status);
            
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
                    
                    <!-- Desktop Progress Bar -->
                    <div class="timeline-wrapper">
                        <div class="progress-container">
                            <!-- Background Line -->
                            <div class="progress-background"></div>
                            
                            <!-- Transport Segments -->
                            ${segmentsHTML}
                            
                            <!-- Progress Fill -->
                            <div 
                                class="progress-fill"
                                style="width: ${completedLineWidth}%;"
                            ></div>
                            
                            <!-- Station Bullets -->
                            ${stationBullets}
                            
                            <!-- Moving Vehicle -->
                            <div 
                                class="moving-vehicle"
                                style="left: ${completedLineWidth}%;"
                            >
                                <img 
                                    src="${getVehicleImage()}"
                                    alt="Vehicle"
                                    class="vehicle-image"
                                />
                            </div>
                        </div>
                        
                        <!-- Station Labels -->
                        <div class="station-labels">
                            ${stationLabels}
                        </div>
                    </div>
                    
                    <!-- Mobile Vertical Timeline -->
                    <div class="mobile-timeline">
                        <div class="mobile-stations">
                            ${mobileStationsHTML}
                        </div>
                        
                        <!-- Mobile Vehicle Indicator -->
                        <div 
                            class="mobile-vehicle-indicator"
                            style="top: ${completedLineWidth}%;"
                        >
                            <div class="mobile-vehicle-icon">
                                <img 
                                    src="${getVehicleImage()}"
                                    alt="Vehicle"
                                />
                            </div>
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
            
            // Update mobile vehicle indicator position based on station positions
            setTimeout(() => {
                updateMobileVehiclePosition(data);
            }, 100);
            
            showResults();
            
            // Scroll to results
            resultsDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Update mobile vehicle position based on actual station positions
        function updateMobileVehiclePosition(data) {
            const completedLineWidth = getCompletedLineWidth(data);
            const timeline = document.querySelector('.mobile-timeline');
            const stations = document.querySelectorAll('.mobile-station');
            
            if (!timeline || stations.length === 0) return;
            
            const timelineHeight = timeline.offsetHeight - 40; // Account for padding
            const vehicleIndicator = document.querySelector('.mobile-vehicle-indicator');
            
            if (!vehicleIndicator) return;
            
            // Calculate top position based on percentage
            const topPosition = (completedLineWidth / 100) * timelineHeight;
            vehicleIndicator.style.top = `${topPosition}px`;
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
            
            // Update mobile vehicle position on resize
            window.addEventListener('resize', function() {
                const results = document.getElementById('results');
                if (results.classList.contains('show')) {
                    // We need to get the data again, but for simplicity, we'll just update position
                    // In a real app, you would store the data and reuse it
                }
            });
        });
    </script>
</body>
</html>