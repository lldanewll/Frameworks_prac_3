@extends('layouts.app')

@section('content')
<div class="space-container">
  <div class="page-header">
    <h2 class="page-title">
      <i class="bi bi-table"></i>
      <span>CSV Viewer — Legacy Telemetry</span>
    </h2>
  </div>

  <div class="content-card neon-blue">
    <div class="card-header-space">
      <h5 class="card-title-space">
        <i class="bi bi-file-earmark-spreadsheet"></i>
        <span>Данные телеметрии</span>
      </h5>
      <button class="btn-space btn-primary-space" onclick="loadCsvData()">
        <i class="bi bi-arrow-clockwise"></i> Обновить
      </button>
    </div>
    <div class="card-body-space">
      <div class="filters-row">
        <div class="filter-group">
          <label class="filter-label">Поиск:</label>
          <input type="text" id="csvSearch" class="search-input" placeholder="Поиск по ключевым словам...">
        </div>
        <div class="filter-group">
          <label class="filter-label">Сортировка:</label>
          <select id="csvSortCol" class="form-control-space">
            <option value="">Без сортировки</option>
            <option value="0">ID</option>
            <option value="1">Дата/Время</option>
            <option value="2">Напряжение</option>
            <option value="3">Температура</option>
            <option value="4">Активен</option>
            <option value="5">Файл</option>
          </select>
        </div>
        <div class="filter-group">
          <label class="filter-label">Порядок:</label>
          <select id="csvSortOrder" class="form-control-space">
            <option value="asc">По возрастанию</option>
            <option value="desc">По убыванию</option>
          </select>
        </div>
      </div>
      <div class="table-wrapper">
        <table class="space-table" id="csvTable">
          <thead>
            <tr>
              <th onclick="sortCsvTable(0)">ID <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortCsvTable(1)">Дата/Время <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortCsvTable(2)">Напряжение <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortCsvTable(3)">Температура <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortCsvTable(4)">Активен <i class="bi bi-arrow-down-up"></i></th>
              <th>Файл</th>
            </tr>
          </thead>
          <tbody id="csvBody">
            <tr><td colspan="6" class="text-center text-muted">Загрузка данных...</td></tr>
          </tbody>
        </table>
      </div>
      <div id="csvInfo" class="gallery-info"></div>
    </div>
    <div class="neon-glow"></div>
  </div>
</div>

<script>
let csvData = [];
let csvSortCol = -1;
let csvSortAsc = true;

async function loadCsvData() {
  const tbody = document.getElementById('csvBody');
  const info = document.getElementById('csvInfo');
  tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Загрузка...</td></tr>';
  
  try {
    const r = await fetch('/api/csv/telemetry');
    const js = await r.json();
    csvData = Array.isArray(js.data) ? js.data : [];
    renderCsvTable();
    info.textContent = `Загружено записей: ${csvData.length}`;
  } catch(e) {
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Ошибка загрузки данных</td></tr>';
    info.textContent = 'Ошибка: ' + e.message;
  }
}

function sortCsvTable(colIndex) {
  if (csvSortCol === colIndex) {
    csvSortAsc = !csvSortAsc;
  } else {
    csvSortCol = colIndex;
    csvSortAsc = true;
  }
  renderCsvTable();
}

function filterCsvTable() {
  renderCsvTable();
}

function renderCsvTable() {
  const searchTerm = document.getElementById('csvSearch').value.toLowerCase();
  const sortCol = parseInt(document.getElementById('csvSortCol').value) || -1;
  const sortOrder = document.getElementById('csvSortOrder').value === 'desc' ? false : true;
  
  let filtered = csvData.filter(r => {
    if (!searchTerm) return true;
    const text = `${r.id || ''} ${r.recorded_at || ''} ${r.voltage || ''} ${r.temp || ''} ${r.is_active || ''} ${r.source_file || ''}`.toLowerCase();
    return text.includes(searchTerm);
  });

  if (sortCol >= 0 || csvSortCol >= 0) {
    const col = sortCol >= 0 ? sortCol : csvSortCol;
    const asc = sortCol >= 0 ? sortOrder : csvSortAsc;
    filtered.sort((a, b) => {
      let aVal = '', bVal = '';
      if (col === 0) { aVal = String(a.id || ''); bVal = String(b.id || ''); }
      else if (col === 1) { aVal = String(a.recorded_at || ''); bVal = String(b.recorded_at || ''); }
      else if (col === 2) { aVal = parseFloat(a.voltage || 0); bVal = parseFloat(b.voltage || 0); }
      else if (col === 3) { aVal = parseFloat(a.temp || 0); bVal = parseFloat(b.temp || 0); }
      else if (col === 4) { aVal = String(a.is_active || ''); bVal = String(b.is_active || ''); }
      else if (col === 5) { aVal = String(a.source_file || ''); bVal = String(b.source_file || ''); }
      if (typeof aVal === 'number' && typeof bVal === 'number') {
        return asc ? aVal - bVal : bVal - aVal;
      }
      return asc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
    });
  }

  const tbody = document.getElementById('csvBody');
  if (!filtered.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">нет данных</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map((row, i) => `
    <tr>
      <td><strong>${row.id || '—'}</strong></td>
      <td><code class="time-code">${row.recorded_at || '—'}</code></td>
      <td><span class="value-highlight voltage">${row.voltage || '—'}</span></td>
      <td><span class="value-highlight temp">${row.temp || '—'}</span></td>
      <td><span class="status-badge ${row.is_active === 'ИСТИНА' ? 'active' : 'inactive'}">${row.is_active || '—'}</span></td>
      <td><small class="text-muted">${row.source_file || '—'}</small></td>
    </tr>
  `).join('');
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('csvSearch').addEventListener('input', filterCsvTable);
  document.getElementById('csvSortCol').addEventListener('change', () => {
    csvSortCol = parseInt(document.getElementById('csvSortCol').value) || -1;
    renderCsvTable();
  });
  document.getElementById('csvSortOrder').addEventListener('change', renderCsvTable);
  loadCsvData();
  setInterval(loadCsvData, 60000); // обновление каждую минуту
});
</script>
@endsection

