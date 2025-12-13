@extends('layouts.app')

@section('content')
<div class="space-container">
  {{-- Верхние метрики с неоновым эффектом --}}
  <div class="metrics-grid">
    <div class="metric-card neon-blue">
      <div class="metric-icon">
        <i class="bi bi-speedometer2"></i>
      </div>
      <div class="metric-content">
        <div class="metric-label">Скорость МКС</div>
        <div class="metric-value" id="iss-speed">{{ isset(($iss['payload'] ?? [])['velocity']) ? number_format($iss['payload']['velocity'],0,'',' ') : '—' }}</div>
        <div class="metric-unit">км/ч</div>
      </div>
      <div class="neon-glow"></div>
    </div>
    <div class="metric-card neon-cyan">
      <div class="metric-icon">
        <i class="bi bi-arrow-up-circle"></i>
      </div>
      <div class="metric-content">
        <div class="metric-label">Высота МКС</div>
        <div class="metric-value" id="iss-alt">{{ isset(($iss['payload'] ?? [])['altitude']) ? number_format($iss['payload']['altitude'],0,'',' ') : '—' }}</div>
        <div class="metric-unit">км</div>
      </div>
      <div class="neon-glow"></div>
    </div>
  </div>

  {{-- JWST и МКС блоки - такой же ширины как метрики --}}
  <div class="metrics-grid">
    {{-- JWST Выбранное наблюдение --}}
    <div class="content-card neon-purple">
      <div class="card-header-space">
        <h5 class="card-title-space">
          <i class="bi bi-telescope"></i>
          <span>JWST — Выбранное наблюдение</span>
        </h5>
      </div>
      <div class="card-body-space" id="jwstObservationBlock">
        @if(!empty($jwst_observation) && !empty($jwst_observation['image_url']))
          <div class="jwst-observation-preview">
            <div class="observation-image-wrapper">
              <img src="{{ $jwst_observation['image_url'] }}" alt="JWST Observation" class="observation-image" loading="lazy">
              <div class="observation-overlay">
                <div class="observation-info">
                  <div class="obs-id">Obs ID: {{ $jwst_observation['observation_id'] }}</div>
                  <div class="obs-program">Program: {{ $jwst_observation['program'] }}</div>
                  @if(!empty($jwst_observation['instruments']))
                    <div class="obs-instruments">
                      @foreach($jwst_observation['instruments'] as $inst)
                        <span class="instrument-badge">{{ $inst['instrument'] ?? '' }}</span>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @else
          <div class="empty-state">
            <i class="bi bi-image"></i>
            <p>Выберите наблюдение из галереи ниже</p>
          </div>
        @endif
      </div>
      <div class="neon-glow"></div>
    </div>

    {{-- Карта МКС --}}
    <div class="content-card neon-green">
      <div class="card-header-space">
        <h5 class="card-title-space">
          <i class="bi bi-geo-alt-fill"></i>
          <span>МКС — Положение и движение</span>
        </h5>
      </div>
      <div class="card-body-space">
        <div id="map" class="space-map"></div>
        <div class="charts-row">
          <div class="chart-container">
            <div class="chart-header">
              <span class="chart-title">Скорость</span>
              <span class="chart-value" id="speedValue">—</span>
            </div>
            <canvas id="issSpeedChart"></canvas>
            <div class="chart-label">км/ч</div>
          </div>
          <div class="chart-container">
            <div class="chart-header">
              <span class="chart-title">Высота</span>
              <span class="chart-value" id="altValue">—</span>
            </div>
            <canvas id="issAltChart"></canvas>
            <div class="chart-label">км</div>
          </div>
        </div>
      </div>
      <div class="neon-glow"></div>
    </div>
  </div>

  <div class="content-grid">

    {{-- Астрономические события --}}
    <div class="content-card neon-orange full-width">
      <div class="card-header-space">
        <h5 class="card-title-space">
          <i class="bi bi-stars"></i>
          <span>Астрономические события</span>
        </h5>
        <form id="astroForm" class="astro-form">
          <div class="form-group-inline">
            <input type="number" step="0.0001" class="form-control-space" name="lat" value="55.7558" placeholder="Широта">
            <input type="number" step="0.0001" class="form-control-space" name="lon" value="37.6176" placeholder="Долгота">
            <input type="number" min="1" max="30" class="form-control-space" name="days" value="7" placeholder="Дней">
            <button class="btn-space btn-primary-space" type="submit">
              <i class="bi bi-search"></i> Показать
            </button>
          </div>
        </form>
      </div>
      <div class="card-body-space">
        <div class="search-bar">
          <input type="text" id="astroSearch" class="search-input" placeholder="Поиск по ключевым словам...">
        </div>
        <div class="table-wrapper">
          <table class="space-table" id="astroTable">
            <thead>
              <tr>
                <th onclick="sortTable(0)"># <i class="bi bi-arrow-down-up"></i></th>
                <th onclick="sortTable(1)">Тело <i class="bi bi-arrow-down-up"></i></th>
                <th onclick="sortTable(2)">Событие <i class="bi bi-arrow-down-up"></i></th>
                <th onclick="sortTable(3)">Когда (UTC) <i class="bi bi-arrow-down-up"></i></th>
                <th>Дополнительно</th>
              </tr>
            </thead>
            <tbody id="astroBody">
              <tr><td colspan="5" class="text-center text-muted">Загрузка данных...</td></tr>
            </tbody>
          </table>
        </div>
        <details class="json-details">
          <summary>Полный JSON</summary>
          <pre id="astroRaw" class="json-preview"></pre>
        </details>
      </div>
      <div class="neon-glow"></div>
    </div>

    {{-- JWST Галерея --}}
    <div class="content-card neon-pink full-width">
      <div class="card-header-space">
        <h5 class="card-title-space">
          <i class="bi bi-images"></i>
          <span>JWST — Последние изображения</span>
        </h5>
        <form id="jwstFilter" class="jwst-filter-form">
          <div class="form-group-inline">
            <select class="form-control-space" name="source" id="srcSel">
              <option value="jpg" selected>Все JPG</option>
              <option value="suffix">По суффиксу</option>
              <option value="program">По программе</option>
            </select>
            <input type="text" class="form-control-space" name="suffix" id="suffixInp" placeholder="_cal / _thumb" style="display:none">
            <input type="text" class="form-control-space" name="program" id="progInp" placeholder="2734" style="display:none">
            <select class="form-control-space" name="instrument">
              <option value="">Любой инструмент</option>
              <option>NIRCam</option><option>MIRI</option><option>NIRISS</option><option>NIRSpec</option><option>FGS</option>
            </select>
            <select class="form-control-space" name="perPage">
              <option>12</option><option selected>24</option><option>36</option><option>48</option>
            </select>
            <button class="btn-space btn-primary-space" type="submit">
              <i class="bi bi-arrow-clockwise"></i> Показать
            </button>
          </div>
        </form>
      </div>
      <div class="card-body-space">
        <div class="jwst-gallery-container">
          <button class="gallery-nav gallery-prev" type="button" aria-label="Prev">
            <i class="bi bi-chevron-left"></i>
          </button>
          <div id="jwstTrack" class="jwst-track"></div>
          <button class="gallery-nav gallery-next" type="button" aria-label="Next">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
        <div id="jwstInfo" class="gallery-info"></div>
      </div>
      <div class="neon-glow"></div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function () {
  // Карта и графики МКС
  if (typeof L !== 'undefined' && typeof Chart !== 'undefined') {
    const last = @json(($iss['payload'] ?? []));
    let lat0 = Number(last.latitude || 0), lon0 = Number(last.longitude || 0);
    const map = L.map('map', { attributionControl:false }).setView([lat0||0, lon0||0], lat0?3:2);
    L.tileLayer('https://{s}.tile.openstreetmap.de/{z}/{x}/{y}.png', { noWrap:true }).addTo(map);
    const trail  = L.polyline([], {weight:3, color:'#00ffff'}).addTo(map);
    const marker = L.marker([lat0||0, lon0||0], {icon: L.divIcon({className: 'iss-marker', html: '<div class="iss-marker-icon"></div>'})}).addTo(map).bindPopup('МКС');

    const speedChart = new Chart(document.getElementById('issSpeedChart'), {
      type: 'line',
      data: { labels: [], datasets: [{ label: 'Скорость', data: [], borderColor: '#00ffff', backgroundColor: 'rgba(0,255,255,0.15)', borderWidth: 2.5, tension: 0.4, fill: true, pointRadius: 2, pointHoverRadius: 5, pointBackgroundColor: '#00ffff', pointBorderColor: '#00ffff' }] },
      options: { 
        responsive: true, 
        maintainAspectRatio: false,
        animation: { duration: 300 },
        scales: { 
          x: { display: false, grid: { display: false } }, 
          y: { 
            min: 27000,
            max: 28000,
            ticks: { color: '#00ffff', font: { size: 9 }, stepSize: 200 },
            grid: { color: 'rgba(0,255,255,0.15)', drawBorder: true },
            border: { color: 'rgba(0,255,255,0.4)', width: 1 }
          } 
        }, 
        plugins: { 
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleColor: '#00ffff',
            bodyColor: '#ffffff',
            borderColor: '#00ffff',
            borderWidth: 1,
            displayColors: false,
            callbacks: {
              label: function(context) {
                return 'Скорость: ' + context.parsed.y.toFixed(0) + ' км/ч';
              }
            }
          }
        },
        elements: { point: { radius: 2, hoverRadius: 5 } },
        interaction: { intersect: false, mode: 'index' }
      }
    });
    const altChart = new Chart(document.getElementById('issAltChart'), {
      type: 'line',
      data: { labels: [], datasets: [{ label: 'Высота', data: [], borderColor: '#00ff88', backgroundColor: 'rgba(0,255,136,0.15)', borderWidth: 2.5, tension: 0.4, fill: true, pointRadius: 2, pointHoverRadius: 5, pointBackgroundColor: '#00ff88', pointBorderColor: '#00ff88' }] },
      options: { 
        responsive: true, 
        maintainAspectRatio: false,
        animation: { duration: 300 },
        scales: { 
          x: { display: false, grid: { display: false } }, 
          y: { 
            min: 400,
            max: 420,
            ticks: { color: '#00ff88', font: { size: 9 }, stepSize: 5 },
            grid: { color: 'rgba(0,255,136,0.15)', drawBorder: true },
            border: { color: 'rgba(0,255,136,0.4)', width: 1 }
          } 
        }, 
        plugins: { 
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleColor: '#00ff88',
            bodyColor: '#ffffff',
            borderColor: '#00ff88',
            borderWidth: 1,
            displayColors: false,
            callbacks: {
              label: function(context) {
                return 'Высота: ' + context.parsed.y.toFixed(2) + ' км';
              }
            }
          }
        },
        elements: { point: { radius: 2, hoverRadius: 5 } },
        interaction: { intersect: false, mode: 'index' }
      }
    });

    // Хранилище данных для графиков (накопление на фронтенде)
    let speedHistory = [];
    let altHistory = [];
    let timeHistory = [];
    const MAX_HISTORY = 50; // Храним последние 50 точек

    async function loadTrend() {
      try {
        // Получаем текущие данные
        const r = await fetch('/api/iss/last');
        const js = await r.json();
        
        if (js.payload) {
          const payload = js.payload;
          const lat = Number(payload.latitude || 0);
          const lon = Number(payload.longitude || 0);
          const velocity = Number(payload.velocity || 0);
          const altitude = Number(payload.altitude || 0);
          const timestamp = new Date();

          // Обновляем карту
          if (lat && lon) {
            marker.setLatLng([lat, lon]);
            map.setView([lat, lon], 3);
            
            // Добавляем точку в трейл
            const currentTrail = trail.getLatLngs();
            currentTrail.push([lat, lon]);
            if (currentTrail.length > 100) currentTrail.shift(); // Ограничиваем длину трейла
            trail.setLatLngs(currentTrail);
          }

          // Добавляем данные в историю
          speedHistory.push(velocity);
          altHistory.push(altitude);
          timeHistory.push(timestamp.toLocaleTimeString());

          // Ограничиваем размер истории
          if (speedHistory.length > MAX_HISTORY) {
            speedHistory.shift();
            altHistory.shift();
            timeHistory.shift();
          }

          // Обновляем текущие значения
          const speedEl = document.getElementById('speedValue');
          const altEl = document.getElementById('altValue');
          if (speedEl) speedEl.textContent = velocity > 0 ? Math.round(velocity).toLocaleString() : '—';
          if (altEl) altEl.textContent = altitude > 0 ? altitude.toFixed(2) : '—';

          // Обновляем графики только если есть данные
          if (speedHistory.length > 0) {
            speedChart.data.labels = timeHistory;
            speedChart.data.datasets[0].data = speedHistory;
            
            // Настраиваем масштаб для скорости (динамически, но с разумными пределами)
            const minSpeed = Math.min(...speedHistory);
            const maxSpeed = Math.max(...speedHistory);
            const range = maxSpeed - minSpeed;
            speedChart.options.scales.y.min = Math.max(27000, minSpeed - Math.max(100, range * 0.1));
            speedChart.options.scales.y.max = Math.min(28000, maxSpeed + Math.max(100, range * 0.1));
            
            speedChart.update('none'); // 'none' для плавной анимации

            altChart.data.labels = timeHistory;
            altChart.data.datasets[0].data = altHistory;
            
            // Настраиваем масштаб для высоты (динамически, но с разумными пределами)
            const minAlt = Math.min(...altHistory);
            const maxAlt = Math.max(...altHistory);
            const altRange = maxAlt - minAlt;
            altChart.options.scales.y.min = Math.max(400, minAlt - Math.max(5, altRange * 0.1));
            altChart.options.scales.y.max = Math.min(420, maxAlt + Math.max(5, altRange * 0.1));
            
            altChart.update('none');
          }
        }

        // Пробуем также получить данные из trend для дополнительной информации
        try {
          const trendR = await fetch('/api/iss/trend');
          const trendJs = await trendR.json();
          
          // Если есть points в ответе, используем их
          if (trendJs.points && Array.isArray(trendJs.points) && trendJs.points.length > 0) {
            const pts = trendJs.points.map(p => [p.lat, p.lon]);
            if (pts.length) {
              trail.setLatLngs(pts);
              if (pts.length > 0) {
                marker.setLatLng(pts[pts.length-1]);
                map.setView(pts[pts.length-1], 3);
              }
            }
            const t = trendJs.points.map(p => new Date(p.at).toLocaleTimeString());
            speedChart.data.labels = t;
            speedChart.data.datasets[0].data = trendJs.points.map(p => p.velocity);
            speedChart.update();
            altChart.data.labels = t;
            altChart.data.datasets[0].data = trendJs.points.map(p => p.altitude);
            altChart.update();
          }
        } catch(e) {
          // Игнорируем ошибки trend, используем накопленные данные
        }
      } catch(e) {
        console.error('Error loading ISS data:', e);
      }
    }
    
    // Загружаем сразу и затем каждые 5 секунд для более частого обновления
    loadTrend();
    setInterval(loadTrend, 5000);
  }

  // JWST Галерея
  const track = document.getElementById('jwstTrack');
  const info  = document.getElementById('jwstInfo');
  const form  = document.getElementById('jwstFilter');
  const srcSel = document.getElementById('srcSel');
  const sfxInp = document.getElementById('suffixInp');
  const progInp= document.getElementById('progInp');

  function toggleInputs(){
    sfxInp.style.display  = (srcSel.value==='suffix')  ? '' : 'none';
    progInp.style.display = (srcSel.value==='program') ? '' : 'none';
  }
  srcSel.addEventListener('change', toggleInputs); toggleInputs();

  async function loadFeed(qs){
    track.innerHTML = '<div class="loading-state"><i class="bi bi-hourglass-split"></i> Загрузка...</div>';
    info.textContent= '';
    try{
      const url = '/api/jwst/feed?'+new URLSearchParams(qs).toString();
      const r = await fetch(url);
      const js = await r.json();
      track.innerHTML = '';
      (js.items||[]).forEach(it=>{
        const fig = document.createElement('figure');
        fig.className = 'jwst-gallery-item';
        fig.innerHTML = `
          <a href="${it.link||it.url}" target="_blank" rel="noreferrer" class="gallery-link">
            <img loading="lazy" src="${it.url}" alt="JWST">
            <div class="gallery-overlay">
              <div class="gallery-caption">${(it.caption||'').replaceAll('<','&lt;')}</div>
            </div>
          </a>`;
        track.appendChild(fig);
      });
      info.textContent = `Источник: ${js.source} · Показано ${js.count||0}`;
    }catch(e){
      track.innerHTML = '<div class="error-state"><i class="bi bi-exclamation-triangle"></i> Ошибка загрузки</div>';
    }
  }

  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form);
    const q = Object.fromEntries(fd.entries());
    loadFeed(q);
  });

  document.querySelector('.gallery-prev').addEventListener('click', ()=> track.scrollBy({left:-600, behavior:'smooth'}));
  document.querySelector('.gallery-next').addEventListener('click', ()=> track.scrollBy({left: 600, behavior:'smooth'}));

  loadFeed({source:'jpg', perPage:24});

  // Астрономические события
  let allAstroRows = [];
  let currentSortCol = -1;
  let sortAsc = true;

  function normalize(node){
    const name = node.name || node.body || node.object || node.target || '';
    const type = node.type || node.event_type || node.category || node.kind || '';
    const when = node.time || node.date || node.occursAt || node.peak || node.instant || '';
    const extra = node.magnitude || node.mag || node.altitude || node.note || '';
    return {name, type, when, extra};
  }

  function collect(root){
    const rows = [];
    (function dfs(x){
      if (!x || typeof x !== 'object') return;
      if (Array.isArray(x)) { x.forEach(dfs); return; }
      if ((x.type || x.event_type || x.category) && (x.name || x.body || x.object || x.target)) {
        rows.push(normalize(x));
      }
      Object.values(x).forEach(dfs);
    })(root);
    return rows;
  }

  function sortTable(colIndex) {
    if (currentSortCol === colIndex) {
      sortAsc = !sortAsc;
    } else {
      currentSortCol = colIndex;
      sortAsc = true;
    }
    renderAstroTable();
  }

  function filterTable() {
    renderAstroTable();
  }

  function renderAstroTable() {
    const searchTerm = document.getElementById('astroSearch').value.toLowerCase();
    let filtered = allAstroRows.filter(r => {
      if (!searchTerm) return true;
      const text = `${r.name} ${r.type} ${r.when} ${r.extra}`.toLowerCase();
      return text.includes(searchTerm);
    });

    if (currentSortCol >= 0) {
      filtered.sort((a, b) => {
        let aVal = '', bVal = '';
        if (currentSortCol === 0) { aVal = String(a.name || ''); bVal = String(b.name || ''); }
        else if (currentSortCol === 1) { aVal = String(a.name || ''); bVal = String(b.name || ''); }
        else if (currentSortCol === 2) { aVal = String(a.type || ''); bVal = String(b.type || ''); }
        else if (currentSortCol === 3) { aVal = String(a.when || ''); bVal = String(b.when || ''); }
        return sortAsc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
      });
    }

    const body = document.getElementById('astroBody');
    if (!filtered.length) {
      body.innerHTML = '<tr><td colspan="5" class="text-center text-muted">События не найдены</td></tr>';
      return;
    }
    body.innerHTML = filtered.slice(0,200).map((r,i)=>`
      <tr>
        <td>${i+1}</td>
        <td><strong>${r.name || '—'}</strong></td>
        <td>${r.type || '—'}</td>
        <td><code class="time-code">${r.when || '—'}</code></td>
        <td>${r.extra || ''}</td>
      </tr>
    `).join('');
  }

  const astroForm = document.getElementById('astroForm');
  const astroBody = document.getElementById('astroBody');
  const astroRaw  = document.getElementById('astroRaw');

  async function loadAstro(q){
    astroBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Загрузка...</td></tr>';
    const url = '/api/astro/events?' + new URLSearchParams(q).toString();
    try{
      const r  = await fetch(url);
      const js = await r.json();
      astroRaw.textContent = JSON.stringify(js, null, 2);

      if (js.error) {
        astroBody.innerHTML = `<tr><td colspan="5" class="text-center text-warning">Ошибка API: ${js.error}</td></tr>`;
        return;
      }

      allAstroRows = collect(js);
      renderAstroTable();
    }catch(e){
      astroBody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Ошибка загрузки</td></tr>';
    }
  }

  astroForm.addEventListener('submit', ev=>{
    ev.preventDefault();
    const q = Object.fromEntries(new FormData(astroForm).entries());
    loadAstro(q);
  });

  document.getElementById('astroSearch').addEventListener('input', filterTable);

  loadAstro({lat: astroForm.lat.value, lon: astroForm.lon.value, days: astroForm.days.value});
});
</script>
@endsection
