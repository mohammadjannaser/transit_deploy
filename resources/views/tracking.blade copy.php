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
        
        /* ========== DESKTOP TIMELINE STYLES ========== */
        .desktop-timeline {
            display: block;
        }

        .desktop-progress-container {
            position: relative;
            height: 6px;
            background: #f0f2f5;
            border-radius: 3px;
            margin: 40px 0 60px 0;
            overflow: visible;
        }

        .desktop-progress-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: inherit;
            border-radius: 3px;
        }

        .desktop-transport-segment {
            position: absolute;
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
            z-index: 1;
        }

        .desktop-transport-segment.mode-sea {
            background: linear-gradient(90deg, #2196f3, #1976d2);
        }

        .desktop-transport-segment.mode-road {
            background: linear-gradient(90deg, #4caf50, #388e3c);
        }

        .desktop-transport-segment.mode-air {
            background: linear-gradient(90deg, #ff9800, #f57c00);
        }

        .desktop-progress-fill {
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

        .desktop-station-bullet {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
        }

        .desktop-bullet-dot {
            width: 10px;
            height: 10px;
            background: white;
            border: 2px solid #b0bec5;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .desktop-station-bullet.passed .desktop-bullet-dot {
            background: #4caf50;
            border-color: #4caf50;
        }

        .desktop-station-bullet.current .desktop-bullet-dot {
            background: #ffd700;
            border-color: #ffd700;
            transform: scale(1.2);
            box-shadow: 0 0 0 2px rgba(255, 215, 0, 0.2);
        }

        .desktop-station-bullet.upcoming .desktop-bullet-dot {
            background: #f0f2f5;
            border-color: #b0bec5;
        }

        .desktop-bullet-pulse {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 215, 0, 0.2);
            animation: pulse 2s infinite;
            z-index: -1;
        }

        .desktop-moving-vehicle {
            position: absolute;
            top: 0;
            transform: translate(-50%, -100%);
            transition: left 0.3s ease;
            z-index: 25;
            animation: float 3s ease-in-out infinite;
        }

        .desktop-vehicle-image {
            width: 120px;
            height: 60px;
            object-fit: contain;
            margin-bottom: -12px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
        }

        .desktop-station-labels {
            position: relative;
            height: 45px;
            margin-top: -25px;
        }

        .desktop-station-label {
            position: absolute;
            text-align: center;
            z-index: 15;
        }

        .desktop-station-label:not(.first-station):not(.last-station) {
            transform: translateX(-50%);
        }

        .desktop-station-label.first-station {
            transform: none;
            text-align: left;
        }

        .desktop-station-label.last-station {
            transform: translateX(-100%);
            text-align: right;
        }

        .desktop-station-label.label-top {
            top: 0;
            margin-top: -12px;
        }

        .desktop-station-label.label-bottom {
            bottom: 0;
        }

        .desktop-label-box {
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

        .desktop-station-label:hover .desktop-label-box {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .desktop-station-name {
            font-size: 12px;
            font-weight: 600;
            color: #1a237e;
            margin-right: 6px;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .desktop-station-distance {
            font-size: 10px;
            color: #666;
            font-weight: 600;
            background: #f0f2f5;
            padding: 2px 6px;
            border-radius: 10px;
            white-space: nowrap;
        }

        /* ========== MOBILE VERTICAL TIMELINE STYLES ========== */
        .mobile-timeline {
            display: none;
            margin: 20px 0;
        }

        .mobile-timeline-container {
            display: flex;
            position: relative;
            height: 400px;
            margin: 0 15px;
        }

        .mobile-progress-container {
            width: 6px;
            height: 100%;
            background: #f0f2f5;
            border-radius: 3px;
            position: relative;
            flex-shrink: 0;
        }

        .mobile-progress-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: inherit;
            border-radius: 3px;
        }

        .mobile-transport-segment {
            position: absolute;
            width: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
            z-index: 1;
            left: 0;
        }

        .mobile-transport-segment.mode-sea {
            background: linear-gradient(180deg, #2196f3, #1976d2);
        }

        .mobile-transport-segment.mode-road {
            background: linear-gradient(180deg, #4caf50, #388e3c);
        }

        .mobile-transport-segment.mode-air {
            background: linear-gradient(180deg, #ff9800, #f57c00);
        }

        .mobile-progress-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(180deg, rgba(33, 150, 243, 0.3), rgba(33, 150, 243, 0.2));
            border-radius: 3px;
            transition: height 0.3s ease;
            box-shadow: 0 0 8px rgba(33, 150, 243, 0.3);
            z-index: 2;
        }

        .mobile-station-bullet {
            position: absolute;
            left: 50%;
            transform: translate(-50%, 50%);
            z-index: 3;
        }

        .mobile-bullet-dot {
            width: 10px;
            height: 10px;
            background: white;
            border: 2px solid #b0bec5;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .mobile-station-bullet.passed .mobile-bullet-dot {
            background: #4caf50;
            border-color: #4caf50;
        }

        .mobile-station-bullet.current .mobile-bullet-dot {
            background: #ffd700;
            border-color: #ffd700;
            transform: scale(1.2);
            box-shadow: 0 0 0 2px rgba(255, 215, 0, 0.2);
        }

        .mobile-station-bullet.upcoming .mobile-bullet-dot {
            background: #f0f2f5;
            border-color: #b0bec5;
        }

        .mobile-bullet-pulse {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 215, 0, 0.2);
            animation: pulse 2s infinite;
            z-index: 1;
        }

        .mobile-moving-vehicle {
            position: absolute;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: bottom 0.3s ease;
            z-index: 25;
            animation: float-vertical 3s ease-in-out infinite;
        }

        .mobile-vehicle-image {
            width: 50px;
            height: 25px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
            transform: rotate(90deg);
        }

        .mobile-station-labels {
            flex: 1;
            position: relative;
            padding-left: 15px;
        }

        .mobile-station-label {
            position: absolute;
            transform: translateY(50%);
            z-index: 15;
            width: 100%;
        }

        .mobile-label-box {
            display: flex;
            align-items: center;
            background: white;
            padding: 8px 12px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
            backdrop-filter: blur(4px);
            transition: all 0.3s ease;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            gap: 8px;
            border: 1px solid #e9ecef;
        }

        .mobile-station-label:hover .mobile-label-box {
            transform: translateX(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .mobile-station-name {
            font-size: 12px;
            font-weight: 600;
            color: #1a237e;
            margin-right: 6px;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-station-distance {
            font-size: 10px;
            color: #666;
            font-weight: 600;
            background: #f0f2f5;
            padding: 2px 6px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .mobile-station-label.first-station .mobile-label-box,
        .mobile-station-label.last-station .mobile-label-box {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
        }

        .mobile-station-label.current-station .mobile-label-box {
            background: #fff9e6;
            border: 2px solid #ffd700;
            transform: scale(1.05);
        }

        /* Transport Legends */
        .transport-legends {
            display: flex;
            gap: 16px;
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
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

        @keyframes float-vertical {
            0%, 100% {
                transform: translate(-50%, -50%);
            }
            50% {
                transform: translate(-50%, calc(-50% - 5px));
            }
        }

        /* ========== RESPONSIVE MEDIA QUERIES ========== */
        @media (max-width: 768px) {
            .desktop-timeline {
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
            
            .logo img {
                width: 120px;
                height: auto;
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
            
            .journey-status {
                margin-top: 10px;
            }
            
            .mobile-timeline-container {
                height: 350px;
                margin: 0 10px;
            }
            
            .mobile-vehicle-image {
                width: 40px;
                height: 20px;
            }
            
            .mobile-label-box {
                padding: 6px 10px;
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }
            
            .mobile-station-distance {
                align-self: flex-start;
            }
        }

        @media (min-width: 769px) {
            .mobile-timeline {
                display: none;
            }
            
            .desktop-timeline {
                display: block;
            }
        }

        @media (max-width: 576px) {
            .mobile-timeline-container {
                height: 300px;
            }
            
            .mobile-label-box {
                min-width: 80px;
                max-width: 120px;
            }
            
            .transport-legends {
                gap: 10px;
            }
            
            .legend-item {
                font-size: 11px;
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
                <h3 class="mb-0"> {{ $companyName}}</h3>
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
        
        // Get completed line width/height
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
        
        // Generate transport segments HTML
        function generateTransportSegments(stations, isMobile = false) {
            let segmentsHTML = '';
            if (stations && stations.length > 1) {
                for (let i = 0; i < stations.length - 1; i++) {
                    const current = stations[i];
                    const next = stations[i + 1];
                    
                    const start = Number(current.percentage);
                    const width = Number(next.percentage) - Number(current.percentage);
                    
                    if (isMobile) {
                        segmentsHTML += `
                            <div 
                                class="mobile-transport-segment mode-${current.transport_mode || 'road'}"
                                style="bottom: ${start}%; height: ${width}%;"
                            ></div>
                        `;
                    } else {
                        segmentsHTML += `
                            <div 
                                class="desktop-transport-segment mode-${current.transport_mode || 'road'}"
                                style="left: ${start}%; width: ${width}%;"
                            ></div>
                        `;
                    }
                }
            }
            return segmentsHTML;
        }
        
        // Generate station bullets HTML
        function generateStationBullets(stations, completedLineWidth, isMobile = false) {
            let stationBullets = '';
            if (stations && stations.length > 0) {
                stations.forEach((station, index) => {
                    const stationPercent = Number(station.percentage);
                    let stationClass = 'upcoming';
                    
                    if (completedLineWidth >= stationPercent) {
                        stationClass = 'passed';
                    }
                    
                    // Check if current station (with tolerance)
                    if (Math.abs(completedLineWidth - stationPercent) < 5) {
                        stationClass = 'current';
                    }
                    
                    if (isMobile) {
                        stationBullets += `
                            <div 
                                class="mobile-station-bullet ${stationClass}"
                                style="bottom: ${stationPercent}%;"
                            >
                                <div class="mobile-bullet-dot"></div>
                                ${stationClass === 'current' ? '<div class="mobile-bullet-pulse"></div>' : ''}
                            </div>
                        `;
                    } else {
                        stationBullets += `
                            <div 
                                class="desktop-station-bullet ${stationClass}"
                                style="left: ${stationPercent}%;"
                            >
                                <div class="desktop-bullet-dot"></div>
                                ${stationClass === 'current' ? '<div class="desktop-bullet-pulse"></div>' : ''}
                            </div>
                        `;
                    }
                });
            }
            return stationBullets;
        }
        
        // Generate station labels HTML
        function generateStationLabels(stations, isMobile = false) {
            let stationLabels = '';
            if (stations && stations.length > 0) {
                stations.forEach((station, index) => {
                    const stationPercent = Number(station.percentage);
                    
                    const isFirst = index === 0;
                    const isLast = index === stations.length - 1;
                    
                    if (isMobile) {
                        let positionClass = '';
                        if (isFirst) positionClass = 'first-station';
                        if (isLast) positionClass = 'last-station';
                        
                        stationLabels += `
                            <div 
                                class="mobile-station-label ${positionClass}"
                                style="bottom: ${stationPercent}%;"
                            >
                                <div class="mobile-label-box">
                                    <span class="mobile-station-name">${station.name}</span>
                                    <span class="mobile-station-distance">${Math.round(stationPercent)}%</span>
                                </div>
                            </div>
                        `;
                    } else {
                        const positionClass = isFirst ? 'first-station' : (isLast ? 'last-station' : '');
                        const labelPosition = index % 2 === 0 ? 'label-top' : 'label-bottom';
                        const finalLabelPosition = isFirst || isLast ? 'label-top' : labelPosition;
                        
                        stationLabels += `
                            <div 
                                class="desktop-station-label ${positionClass} ${finalLabelPosition}"
                                style="left: ${stationPercent}%;"
                            >
                                <div class="desktop-label-box">
                                    <span class="desktop-station-name">${station.name}</span>
                                    <span class="desktop-station-distance">${Math.round(stationPercent)}%</span>
                                </div>
                            </div>
                        `;
                    }
                });
            }
            return stationLabels;
        }
        
        // Generate transport legends HTML
        function generateTransportLegendsHTML() {
            return `
                <div class="transport-legends">
                    <div class="legend-item">
                        <div class="legend-dot sea"></div>
                        <span>Sea Transport</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot road"></div>
                        <span>Road Transport</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot air"></div>
                        <span>Air Transport</span>
                    </div>
                </div>
            `;
        }
        
        // Get vehicle image based on current position
        function getVehicleImage(data, completedLineWidth, isMobile = false) {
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
        
        // Display results
        function displayResults(data) {
            const completedLineWidth = getCompletedLineWidth(data);
            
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
                    
                    <!-- Desktop Timeline (Horizontal) -->
                    <div class="desktop-timeline">
                        <div class="desktop-progress-container">
                            <!-- Background Line -->
                            <div class="desktop-progress-background"></div>
                            
                            <!-- Transport Segments -->
                            ${generateTransportSegments(data.stations, false)}
                            
                            <!-- Progress Fill -->
                            <div 
                                class="desktop-progress-fill"
                                style="width: ${completedLineWidth}%;"
                            ></div>
                            
                            <!-- Station Bullets -->
                            ${generateStationBullets(data.stations, completedLineWidth, false)}
                            
                            <!-- Moving Vehicle -->
                            <div 
                                class="desktop-moving-vehicle"
                                style="left: ${completedLineWidth}%;"
                            >
                                <img 
                                    src="${getVehicleImage(data, completedLineWidth, false)}"
                                    alt="Vehicle"
                                    class="desktop-vehicle-image"
                                />
                            </div>
                        </div>
                        
                        <!-- Station Labels -->
                        <div class="desktop-station-labels">
                            ${generateStationLabels(data.stations, false)}
                        </div>
                    </div>
                    
                    <!-- Mobile Timeline (Vertical) -->
                    <div class="mobile-timeline">
                        <div class="mobile-timeline-container">
                            <!-- Vertical Progress Bar -->
                            <div class="mobile-progress-container">
                                <!-- Background Line -->
                                <div class="mobile-progress-background"></div>
                                
                                <!-- Transport Segments -->
                                ${generateTransportSegments(data.stations, true)}
                                
                                <!-- Progress Fill -->
                                <div 
                                    class="mobile-progress-fill"
                                    style="height: ${completedLineWidth}%;"
                                ></div>
                                
                                <!-- Station Bullets -->
                                ${generateStationBullets(data.stations, completedLineWidth, true)}
                                
                                <!-- Moving Vehicle -->
                                <div 
                                    class="mobile-moving-vehicle"
                                    style="bottom: ${completedLineWidth}%;"
                                >
                                    <img 
                                        src="${getVehicleImage(data, completedLineWidth, true)}"
                                        alt="Vehicle"
                                        class="mobile-vehicle-image"
                                    />
                                </div>
                            </div>
                            
                            <!-- Station Labels -->
                            <div class="mobile-station-labels">
                                ${generateStationLabels(data.stations, true)}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Transport Legends -->
                    ${generateTransportLegendsHTML()}
                    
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
        
        // Handle window resize
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                // Re-track if we have a tracking number to refresh the layout
                if (trackNumberInput.value.trim() && resultsDiv.classList.contains('show')) {
                    // We can optionally trigger a re-render here if needed
                    // For now, we just let CSS handle the responsive display
                }
            }, 250);
        });
    </script>
</body>
</html>