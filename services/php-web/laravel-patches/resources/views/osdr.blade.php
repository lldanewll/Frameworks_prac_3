@extends('layouts.app')

@section('content')
<div class="space-container">
  <div class="page-header">
    <h2 class="page-title">
      <i class="bi bi-database"></i>
      <span>NASA OSDR</span>
    </h2>
    <div class="page-subtitle">
      Источник: <code>{{ $src }}</code>
    </div>
  </div>

  <div class="content-card neon-cyan">
    <div class="card-header-space">
      <h5 class="card-title-space">
        <i class="bi bi-list-ul"></i>
        <span>Данные OSDR</span>
      </h5>
    </div>
    <div class="card-body-space">
      <div class="search-bar">
        <input type="text" id="osdrSearch" class="search-input" placeholder="Поиск по ключевым словам...">
      </div>
      <div class="table-wrapper">
        <table class="space-table" id="osdrTable">
          <thead>
            <tr>
              <th onclick="sortOsdrTable(0)"># <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortOsdrTable(1)">dataset_id <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortOsdrTable(2)">title <i class="bi bi-arrow-down-up"></i></th>
              <th>REST_URL</th>
              <th onclick="sortOsdrTable(4)">updated_at <i class="bi bi-arrow-down-up"></i></th>
              <th onclick="sortOsdrTable(5)">inserted_at <i class="bi bi-arrow-down-up"></i></th>
              <th>raw</th>
            </tr>
          </thead>
          <tbody id="osdrBody">
          @forelse($items as $row)
            <tr class="osdr-row" data-row-id="{{ $row['id'] }}">
              <td><strong>{{ $row['id'] }}</strong></td>
              <td><code class="dataset-code">{{ $row['dataset_id'] ?? '—' }}</code></td>
              <td style="max-width:420px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                {{ $row['title'] ?? '—' }}
              </td>
              <td>
                @if(!empty($row['rest_url']))
                  <a href="{{ $row['rest_url'] }}" target="_blank" rel="noopener" class="link-space">
                    <i class="bi bi-box-arrow-up-right"></i> открыть
                  </a>
                @else — @endif
              </td>
              <td><code class="time-code">{{ $row['updated_at'] ?? '—' }}</code></td>
              <td><code class="time-code">{{ $row['inserted_at'] ?? '—' }}</code></td>
              <td>
                <button class="btn-space btn-secondary-space" data-bs-toggle="collapse" data-bs-target="#raw-{{ $row['id'] }}-{{ md5($row['dataset_id'] ?? (string)$row['id']) }}">
                  <i class="bi bi-code-square"></i> JSON
                </button>
              </td>
            </tr>
            <tr class="collapse" id="raw-{{ $row['id'] }}-{{ md5($row['dataset_id'] ?? (string)$row['id']) }}">
              <td colspan="7">
                <pre class="json-preview">{{ json_encode($row['raw'] ?? [], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted">нет данных</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="neon-glow"></div>
  </div>
</div>

<script>
let osdrData = @json($items);
let osdrSortCol = -1;
let osdrSortAsc = true;

function sortOsdrTable(colIndex) {
  if (osdrSortCol === colIndex) {
    osdrSortAsc = !osdrSortAsc;
  } else {
    osdrSortCol = colIndex;
    osdrSortAsc = true;
  }
  renderOsdrTable();
}

function filterOsdrTable() {
  renderOsdrTable();
}

function renderOsdrTable() {
  const searchTerm = document.getElementById('osdrSearch').value.toLowerCase();
  let filtered = osdrData.filter(r => {
    if (!searchTerm) return true;
    const text = `${r.id} ${r.dataset_id || ''} ${r.title || ''} ${r.rest_url || ''} ${r.updated_at || ''} ${r.inserted_at || ''}`.toLowerCase();
    return text.includes(searchTerm);
  });

  if (osdrSortCol >= 0) {
    filtered.sort((a, b) => {
      let aVal = '', bVal = '';
      if (osdrSortCol === 0) { aVal = String(a.id || ''); bVal = String(b.id || ''); }
      else if (osdrSortCol === 1) { aVal = String(a.dataset_id || ''); bVal = String(b.dataset_id || ''); }
      else if (osdrSortCol === 2) { aVal = String(a.title || ''); bVal = String(b.title || ''); }
      else if (osdrSortCol === 4) { aVal = String(a.updated_at || ''); bVal = String(b.updated_at || ''); }
      else if (osdrSortCol === 5) { aVal = String(a.inserted_at || ''); bVal = String(b.inserted_at || ''); }
      return osdrSortAsc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
    });
  }

  const tbody = document.getElementById('osdrBody');
  if (!filtered.length) {
    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">нет данных</td></tr>';
    return;
  }

  tbody.innerHTML = filtered.map((row, i) => {
    const rowId = row.id;
    const hash = btoa(row.dataset_id || String(row.id)).replace(/[^a-zA-Z0-9]/g, '').substring(0, 8);
    return `
      <tr class="osdr-row" data-row-id="${rowId}">
        <td><strong>${row.id}</strong></td>
        <td><code class="dataset-code">${row.dataset_id || '—'}</code></td>
        <td style="max-width:420px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${row.title || '—'}</td>
        <td>${row.rest_url ? `<a href="${row.rest_url}" target="_blank" rel="noopener" class="link-space"><i class="bi bi-box-arrow-up-right"></i> открыть</a>` : '—'}</td>
        <td><code class="time-code">${row.updated_at || '—'}</code></td>
        <td><code class="time-code">${row.inserted_at || '—'}</code></td>
        <td>
          <button class="btn-space btn-secondary-space" data-bs-toggle="collapse" data-bs-target="#raw-${rowId}-${hash}">
            <i class="bi bi-code-square"></i> JSON
          </button>
        </td>
      </tr>
      <tr class="collapse" id="raw-${rowId}-${hash}">
        <td colspan="7">
          <pre class="json-preview">${JSON.stringify(row.raw || {}, null, 2)}</pre>
        </td>
      </tr>
    `;
  }).join('');
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('osdrSearch').addEventListener('input', filterOsdrTable);
});
</script>
@endsection
