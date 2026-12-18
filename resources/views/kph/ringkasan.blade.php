@extends('layouts.kph')
@section('title', 'Ringkasan Progres')
@section('content')
  <div class="topbar">
    <div>
      <h1>Ringkasan progres — {{ now()->translatedFormat('F Y') }}
        <span class="live-badge" style="font-size:0.7rem; vertical-align:middle;"><span class="live-dot"></span>Data real-time</span>
      </h1>
      <p class="sub">Naik talang tempurung, seluruh BKPH KPH Kediri — {{ $bkphCount }} BKPH · {{ $rphCount }} RPH</p>
    </div>
    <div class="date mono"><span class="live-dot"></span>Diperbarui real-time · {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>
  </div>

  <div class="cards-row">
    <div class="metric-card">
      <p class="label">Total petak dipantau <span style="color:var(--ink-faint); font-weight:400;">(real-time)</span></p>
      <p class="value">{{ $totalPetak }}</p>
      <span class="delta flat">{{ $bkphCount }} BKPH · {{ $rphCount }} RPH</span>
    </div>
    <div class="metric-card">
      <p class="label">Realisasi pohon bulan ini <span style="color:var(--ink-faint); font-weight:400;">(real-time)</span></p>
      <p class="value">{{ number_format($realisasiBulanIni, 0, ',', '.') }}</p>
      <span class="delta up">dari target {{ number_format($targetPohonBulanIni, 0, ',', '.') }} pohon</span>
    </div>
    <div class="metric-card">
      <p class="label">Petak selesai (≥80%)</p>
      <p class="value">{{ $petakSelesai }}</p>
      <span class="delta up">{{ $totalPetak > 0 ? round($petakSelesai / $totalPetak * 100) : 0 }}% dari total petak · real-time</span>
    </div>
    <div class="metric-card">
      <p class="label">Realisasi rendah (&lt;40%)</p>
      <p class="value">{{ $petakRendah }}</p>
      <span class="delta warn">perlu ditindaklanjuti — real-time</span>
    </div>
  </div>

  <div class="stack-full">
    <div class="panel" style="margin-bottom:0;">
      <div class="panel-head">
        <h3 id="chartPanelTitle">Realisasi vs target</h3>
        <div class="legend"><span><i class="dot" style="background:var(--tgt-green)"></i>Target</span><span><i class="dot" style="background:var(--real-yellow-bar)"></i>Realisasi</span></div>
      </div>

      <div id="chartMonthly" class="chart-box chart-box-full">
        @foreach ($chart as $i => $c)
          <div class="chart-col" style="cursor:pointer;" onclick="tampilkanRincianBkph({{ $i + 1 }}, '{{ $c['label'] }}')">
            <div class="bar-pair">
              <div class="bar target" style="height:{{ max($c['target'],4) }}%"><span class="bar-val t-val">{{ $c['target'] }}%</span></div>
              @if ($c['real'] === null)
                <div class="bar actual future" style="height:4%"><span class="bar-val a-val future-val">belum</span></div>
              @else
                <div class="bar actual" style="height:{{ max($c['real'],4) }}%"><span class="bar-val a-val">{{ $c['real'] }}%</span></div>
              @endif
            </div>
            <span class="m">{{ $c['label'] }}</span>
          </div>
        @endforeach
      </div>

      <div id="chartBkph" class="chart-box chart-box-full" style="display:none;"></div>

      <p id="kembaliBulanan" style="display:none; margin:12px 2px 0; font-size:0.85rem; color:var(--wood-600, #8A6A3B); cursor:pointer;" onclick="kembaliKeBulanan()">
        <i class="ti ti-arrow-left" style="vertical-align:middle;"></i> Kembali ke ringkasan bulanan
      </p>
    </div>
  </div>

  <script>
    const chartByBkph = @json($chartByBkph);
    const judulPanelAsal = 'Realisasi vs target';

    function tampilkanRincianBkph(bulanKe, labelBulan){
      const data = chartByBkph[bulanKe] || [];
      const box = document.getElementById('chartBkph');
      box.innerHTML = data.map(d => {
        const realHtml = (d.real === null)
          ? '<div class="bar actual future" style="height:4%"><span class="bar-val a-val future-val">belum</span></div>'
          : `<div class="bar actual" style="height:${Math.max(d.real,4)}%"><span class="bar-val a-val">${d.real}%</span></div>`;
        return `<div class="chart-col">
                  <div class="bar-pair">
                    <div class="bar target" style="height:${Math.max(d.target,4)}%"><span class="bar-val t-val">${d.target}%</span></div>
                    ${realHtml}
                  </div>
                  <span class="m">${d.nama_bkph}</span>
                </div>`;
      }).join('');

      document.getElementById('chartMonthly').style.display = 'none';
      box.style.display = 'flex';
      document.getElementById('kembaliBulanan').style.display = 'block';
      document.getElementById('chartPanelTitle').textContent = judulPanelAsal + ' — per BKPH, ' + labelBulan;
    }

    function kembaliKeBulanan(){
      document.getElementById('chartBkph').style.display = 'none';
      document.getElementById('kembaliBulanan').style.display = 'none';
      document.getElementById('chartMonthly').style.display = 'flex';
      document.getElementById('chartPanelTitle').textContent = judulPanelAsal;
    }
  </script>
@endsection
