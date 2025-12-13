<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Space Dashboard — Кассиопея</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    * { box-sizing: border-box; }
    
    :root {
      --space-bg: #0a0e27;
      --space-card-bg: #0f1629;
      --space-text: #e0e7ff;
      --space-text-muted: #94a3b8;
      --neon-blue: #00d4ff;
      --neon-cyan: #00ff88;
      --neon-purple: #b026ff;
      --neon-pink: #ff00d4;
      --neon-green: #00ff88;
      --neon-orange: #ff8800;
      --space-border: rgba(0, 212, 255, 0.2);
    }

    body {
      background: var(--space-bg);
      background-image: 
        radial-gradient(circle at 20% 50%, rgba(0, 212, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(176, 38, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(255, 0, 212, 0.1) 0%, transparent 50%);
      color: var(--space-text);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: rgba(15, 22, 41, 0.95) !important;
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--space-border);
      box-shadow: 0 4px 20px rgba(0, 212, 255, 0.1);
    }

    .navbar-brand {
      color: var(--neon-blue) !important;
      font-weight: 700;
      font-size: 1.3rem;
      text-shadow: 0 0 10px var(--neon-blue);
    }

    .nav-link {
      color: var(--space-text-muted) !important;
      transition: all 0.3s ease;
      padding: 0.5rem 1rem !important;
    }

    .nav-link:hover {
      color: var(--neon-cyan) !important;
      text-shadow: 0 0 8px var(--neon-cyan);
    }

    .space-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 2rem 1rem;
    }

    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
      align-items: stretch;
    }

    .metric-card {
      position: relative;
      background: var(--space-card-bg);
      border: 1px solid var(--space-border);
      border-radius: 12px;
      padding: 1.5rem;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .metric-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 32px rgba(0, 212, 255, 0.2);
    }

    .metric-card.neon-blue { border-color: var(--neon-blue); }
    .metric-card.neon-cyan { border-color: var(--neon-cyan); }

    .metric-card .neon-glow {
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, currentColor 0%, transparent 70%);
      opacity: 0.1;
      pointer-events: none;
      animation: pulse 3s ease-in-out infinite;
    }

    .metric-card.neon-blue .neon-glow { color: var(--neon-blue); }
    .metric-card.neon-cyan .neon-glow { color: var(--neon-cyan); }

    @keyframes pulse {
      0%, 100% { opacity: 0.1; transform: scale(1); }
      50% { opacity: 0.2; transform: scale(1.1); }
    }

    .metric-card {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .metric-icon {
      font-size: 2.5rem;
      opacity: 0.8;
    }

    .metric-card.neon-blue .metric-icon { color: var(--neon-blue); }
    .metric-card.neon-cyan .metric-icon { color: var(--neon-cyan); }

    .metric-content {
      flex: 1;
    }

    .metric-label {
      font-size: 0.85rem;
      color: var(--space-text-muted);
      margin-bottom: 0.5rem;
    }

    .metric-value {
      font-size: 2rem;
      font-weight: 700;
      line-height: 1;
      margin-bottom: 0.25rem;
    }

    .metric-card.neon-blue .metric-value { color: var(--neon-blue); text-shadow: 0 0 10px var(--neon-blue); }
    .metric-card.neon-cyan .metric-value { color: var(--neon-cyan); text-shadow: 0 0 10px var(--neon-cyan); }

    .metric-unit {
      font-size: 0.75rem;
      color: var(--space-text-muted);
    }

    .content-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .content-card {
      position: relative;
      background: var(--space-card-bg);
      border: 1px solid var(--space-border);
      border-radius: 16px;
      overflow: hidden;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .content-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 40px rgba(0, 212, 255, 0.15);
    }

    .content-card.full-width {
      grid-column: 1 / -1;
    }

    .metrics-grid .content-card {
      min-height: 100%;
    }

    .content-card.neon-purple { border-color: var(--neon-purple); }
    .content-card.neon-green { border-color: var(--neon-green); }
    .content-card.neon-orange { border-color: var(--neon-orange); }
    .content-card.neon-pink { border-color: var(--neon-pink); }

    .content-card .neon-glow {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, currentColor, transparent);
      opacity: 0.6;
      animation: shimmer 2s linear infinite;
    }

    .content-card.neon-purple .neon-glow { color: var(--neon-purple); }
    .content-card.neon-green .neon-glow { color: var(--neon-green); }
    .content-card.neon-orange .neon-glow { color: var(--neon-orange); }
    .content-card.neon-pink .neon-glow { color: var(--neon-pink); }

    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    .card-header-space {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid var(--space-border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .card-title-space {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--space-text);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .card-title-space i {
      font-size: 1.3rem;
    }

    .content-card.neon-purple .card-title-space i { color: var(--neon-purple); }
    .content-card.neon-green .card-title-space i { color: var(--neon-green); }
    .content-card.neon-orange .card-title-space i { color: var(--neon-orange); }
    .content-card.neon-pink .card-title-space i { color: var(--neon-pink); }

    .card-body-space {
      padding: 1.5rem;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .content-card.neon-green .card-body-space {
      padding: 1.5rem;
    }

    .space-map {
      height: 280px;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--space-border);
      background: rgba(0, 0, 0, 0.3);
    }

    .charts-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
      margin-top: 1rem;
    }

    .chart-container {
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid var(--space-border);
      border-radius: 8px;
      padding: 0.75rem;
      height: 160px;
      display: flex;
      flex-direction: column;
      position: relative;
      transition: all 0.3s ease;
    }

    .chart-container:hover {
      background: rgba(0, 0, 0, 0.5);
      border-color: var(--neon-green);
      box-shadow: 0 0 10px rgba(0, 255, 136, 0.2);
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid var(--space-border);
    }

    .chart-title {
      font-size: 0.75rem;
      color: var(--space-text-muted);
      font-weight: 500;
    }

    .chart-value {
      font-size: 0.9rem;
      font-weight: 700;
      font-family: 'Courier New', monospace;
    }

    .chart-container:first-child .chart-value {
      color: var(--neon-blue);
      text-shadow: 0 0 8px var(--neon-blue);
    }

    .chart-container:last-child .chart-value {
      color: var(--neon-cyan);
      text-shadow: 0 0 8px var(--neon-cyan);
    }

    .chart-container canvas {
      flex: 1;
      max-height: 90px;
      min-height: 70px;
    }

    .chart-label {
      text-align: center;
      font-size: 0.65rem;
      color: var(--space-text-muted);
      margin-top: 0.4rem;
      font-weight: 500;
    }

    .content-card.neon-green .chart-label {
      color: var(--neon-green);
    }

    .jwst-observation-preview {
      margin-top: 0;
    }

    .observation-image-wrapper {
      position: relative;
      border-radius: 8px;
      overflow: hidden;
      aspect-ratio: 16/9;
      background: rgba(0, 0, 0, 0.5);
      border: 1px solid var(--space-border);
    }

    .observation-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .observation-image-wrapper:hover .observation-image {
      transform: scale(1.05);
    }

    .observation-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.95), rgba(0,0,0,0.7), transparent);
      padding: 1rem 1.25rem;
      color: white;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .observation-image-wrapper:hover .observation-overlay {
      opacity: 1;
    }

    .obs-id, .obs-program {
      font-size: 0.85rem;
      margin-bottom: 0.4rem;
      font-weight: 500;
    }

    .obs-id {
      color: var(--neon-purple);
      text-shadow: 0 0 8px var(--neon-purple);
    }

    .obs-program {
      color: var(--space-text-muted);
    }

    .obs-instruments {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-top: 0.5rem;
    }

    .instrument-badge {
      background: rgba(176, 38, 255, 0.3);
      border: 1px solid var(--neon-purple);
      padding: 0.25rem 0.75rem;
      border-radius: 12px;
      font-size: 0.75rem;
      color: var(--neon-purple);
    }

    .empty-state {
      text-align: center;
      padding: 3rem;
      color: var(--space-text-muted);
    }

    .empty-state i {
      font-size: 3rem;
      display: block;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    .astro-form, .jwst-filter-form {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .form-group-inline {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .form-control-space {
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid var(--space-border);
      border-radius: 6px;
      padding: 0.5rem 0.75rem;
      color: var(--space-text);
      font-size: 0.9rem;
    }

    .form-control-space:focus {
      outline: none;
      border-color: var(--neon-blue);
      box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .btn-space {
      padding: 0.5rem 1.25rem;
      border-radius: 6px;
      border: none;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-primary-space {
      background: linear-gradient(135deg, var(--neon-blue), var(--neon-cyan));
      color: white;
      box-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
    }

    .btn-primary-space:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 212, 255, 0.5);
    }

    .search-bar {
      margin-bottom: 1rem;
    }

    .search-input {
      width: 100%;
      max-width: 400px;
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid var(--space-border);
      border-radius: 6px;
      padding: 0.75rem 1rem;
      color: var(--space-text);
    }

    .search-input:focus {
      outline: none;
      border-color: var(--neon-orange);
      box-shadow: 0 0 10px rgba(255, 136, 0, 0.3);
    }

    .table-wrapper {
      overflow-x: auto;
      border-radius: 8px;
      border: 1px solid var(--space-border);
    }

    .space-table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(0, 0, 0, 0.2);
    }

    .space-table thead {
      background: rgba(0, 0, 0, 0.4);
    }

    .space-table th {
      padding: 1rem;
      text-align: left;
      font-weight: 600;
      color: var(--space-text);
      border-bottom: 2px solid var(--space-border);
      cursor: pointer;
      user-select: none;
      transition: all 0.2s ease;
    }

    .space-table th:hover {
      background: rgba(0, 212, 255, 0.1);
      color: var(--neon-blue);
    }

    .space-table td {
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--space-border);
      color: var(--space-text-muted);
    }

    .space-table tbody tr {
      transition: all 0.2s ease;
    }

    .space-table tbody tr:hover {
      background: rgba(0, 212, 255, 0.05);
      color: var(--space-text);
    }

    .time-code {
      background: rgba(0, 212, 255, 0.1);
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      color: var(--neon-cyan);
      font-family: 'Courier New', monospace;
    }

    .json-details {
      margin-top: 1rem;
      color: var(--space-text-muted);
    }

    .json-details summary {
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 4px;
      transition: background 0.2s ease;
    }

    .json-details summary:hover {
      background: rgba(0, 212, 255, 0.1);
    }

    .json-preview {
      background: rgba(0, 0, 0, 0.5);
      padding: 1rem;
      border-radius: 8px;
      overflow-x: auto;
      font-size: 0.85rem;
      max-height: 300px;
      margin-top: 0.5rem;
    }

    .jwst-gallery-container {
      position: relative;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .jwst-track {
      display: flex;
      gap: 1rem;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      padding: 0.5rem;
      scrollbar-width: thin;
      scrollbar-color: var(--neon-pink) transparent;
      flex: 1;
    }

    .jwst-track::-webkit-scrollbar {
      height: 6px;
    }

    .jwst-track::-webkit-scrollbar-thumb {
      background: var(--neon-pink);
      border-radius: 3px;
    }

    .jwst-gallery-item {
      flex: 0 0 200px;
      scroll-snap-align: start;
      margin: 0;
      position: relative;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .jwst-gallery-item:hover {
      transform: scale(1.05);
    }

    .gallery-link {
      display: block;
      position: relative;
      aspect-ratio: 1;
      overflow: hidden;
    }

    .gallery-link img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .gallery-link:hover img {
      transform: scale(1.1);
    }

    .gallery-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
      padding: 1rem;
      transform: translateY(100%);
      transition: transform 0.3s ease;
    }

    .gallery-link:hover .gallery-overlay {
      transform: translateY(0);
    }

    .gallery-caption {
      color: white;
      font-size: 0.85rem;
      line-height: 1.4;
    }

    .gallery-nav {
      background: rgba(0, 0, 0, 0.6);
      border: 1px solid var(--neon-pink);
      color: var(--neon-pink);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      flex-shrink: 0;
    }

    .gallery-nav:hover {
      background: var(--neon-pink);
      color: white;
      box-shadow: 0 0 20px var(--neon-pink);
    }

    .gallery-info {
      margin-top: 1rem;
      font-size: 0.9rem;
      color: var(--space-text-muted);
      text-align: center;
    }

    .loading-state, .error-state {
      padding: 3rem;
      text-align: center;
      color: var(--space-text-muted);
    }

    .loading-state i, .error-state i {
      font-size: 2rem;
      display: block;
      margin-bottom: 0.5rem;
    }

    .iss-marker {
      background: transparent;
      border: none;
    }

    .iss-marker-icon {
      width: 20px;
      height: 20px;
      background: var(--neon-cyan);
      border-radius: 50%;
      box-shadow: 0 0 20px var(--neon-cyan);
      animation: pulse-marker 2s ease-in-out infinite;
    }

    @keyframes pulse-marker {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.3); opacity: 0.7; }
    }

    .page-header {
      margin-bottom: 2rem;
    }

    .page-title {
      font-size: 2rem;
      font-weight: 700;
      margin: 0 0 0.5rem 0;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: var(--space-text);
    }

    .page-title i {
      color: var(--neon-blue);
      text-shadow: 0 0 15px var(--neon-blue);
    }

    .page-subtitle {
      color: var(--space-text-muted);
      font-size: 0.9rem;
    }

    .page-subtitle code {
      background: rgba(0, 212, 255, 0.1);
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      color: var(--neon-cyan);
    }

    .link-space {
      color: var(--neon-cyan);
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .link-space:hover {
      color: var(--neon-blue);
      text-shadow: 0 0 8px var(--neon-blue);
    }

    .dataset-code {
      background: rgba(0, 255, 136, 0.1);
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      color: var(--neon-green);
      font-family: 'Courier New', monospace;
    }

    .value-highlight {
      font-weight: 600;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      display: inline-block;
    }

    .value-highlight.voltage {
      background: rgba(0, 212, 255, 0.15);
      color: var(--neon-blue);
    }

    .value-highlight.temp {
      background: rgba(0, 255, 136, 0.15);
      color: var(--neon-cyan);
    }

    .status-badge {
      padding: 0.35rem 0.75rem;
      border-radius: 12px;
      font-size: 0.85rem;
      font-weight: 500;
      display: inline-block;
    }

    .status-badge.active {
      background: rgba(0, 255, 136, 0.2);
      border: 1px solid var(--neon-green);
      color: var(--neon-green);
    }

    .status-badge.inactive {
      background: rgba(148, 163, 184, 0.2);
      border: 1px solid var(--space-text-muted);
      color: var(--space-text-muted);
    }

    .btn-secondary-space {
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid var(--space-border);
      color: var(--space-text);
    }

    .btn-secondary-space:hover {
      background: rgba(0, 212, 255, 0.1);
      border-color: var(--neon-blue);
      color: var(--neon-blue);
    }

    .filters-row {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
      align-items: flex-end;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .filter-label {
      font-size: 0.85rem;
      color: var(--space-text-muted);
      margin: 0;
    }

    .content-card.neon-cyan { border-color: var(--neon-cyan); }
    .content-card.neon-cyan .neon-glow { color: var(--neon-cyan); }
    .content-card.neon-cyan .card-title-space i { color: var(--neon-cyan); }

    @media (max-width: 768px) {
      .content-grid {
        grid-template-columns: 1fr;
      }
      .metrics-grid {
        grid-template-columns: 1fr;
      }
      .charts-row {
        grid-template-columns: 1fr;
      }
      .filters-row {
        flex-direction: column;
      }
      .filter-group {
        width: 100%;
      }
    }
  </style>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid" style="max-width: 1400px; margin: 0 auto;">
    <a class="navbar-brand" href="/dashboard">
      <i class="bi bi-rocket-takeoff"></i> Space Dashboard
    </a>
    <div class="navbar-nav flex-row gap-2">
      <a class="nav-link" href="/dashboard">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a class="nav-link" href="/osdr">
        <i class="bi bi-database"></i> OSDR
      </a>
      <a class="nav-link" href="/csv-viewer">
        <i class="bi bi-table"></i> CSV Viewer
      </a>
    </div>
  </div>
</nav>
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
