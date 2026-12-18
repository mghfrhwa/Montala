@extends('layouts.krph')
@section('title', 'Progres Wilayah Saya')
@section('content')
  @php
    $dash = 2 * M_PI * 21;
    $offset = $dash - ($dash * min($realisasiPersen, 100) / 100);

    // Cari nilai tertinggi (target atau realisasi) di seluruh petak,
    // dipakai untuk menskalakan tinggi bar supaya nilai >100% tetap muat rapi
    $maxVal = 100;
    foreach ($petakRows as $row) {
        $p = $row['latest'];
        if ($p) {
            $t = isset($p->target_persen) ? $p->target_persen : 100;
            $r = $p->persentase_capaian;
            $maxVal = max($maxVal, $t, $r);
        }
    }
    // beri sedikit ruang lapang di atas bar tertinggi supaya label angka tidak mepet
    $maxVal = $maxVal * 1.15;
  @endphp
  <div class="krph-hero">
    <div class="txt">
      <p class="eyebrow">Kerja lapangan · {{ $rph->nama_rph }}</p>
      <h1>Halo, {{ auth()->user()->nama }} 👋</h1>
      <p>Ringkasan capaian petak yang menjadi tanggung jawab Anda.</p>
    </div>
    <div class="ring-wrap">
      <svg width="52" height="52" viewBox="0 0 52 52">
        <circle cx="26" cy="26" r="21" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="6"/>
        <circle cx="26" cy="26" r="21" fill="none" stroke="#78BC98" stroke-width="6" stroke-linecap="round" stroke-dasharray="{{ $dash }}" stroke-dashoffset="{{ $offset }}" transform="rotate(-90 26 26)"/>
      </svg>
      <div><div class="rv">{{ $realisasiPersen }}%</div><div class="rl">realisasi · target {{ $targetPersen }}%</div></div>
    </div>
  </div>

  <div class="cards-row krph-cards">
    <div class="metric-card mc-v2 mc-primary">
      <div class="icn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>
      <p class="label">Jumlah petak</p><p class="value">{{ $petakRows->count() }}</p>
    </div>
    <div class="metric-card mc-v2 mc-actual">
      <div class="icn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 17l6-6 4 4 8-8M21 7v6M21 7h-6"/></svg></div>
      <p class="label">Realisasi pohon bulan ini</p><p class="value">{{ number_format($totalRealPohon,0,',','.') }}</p>
      <span class="delta up">dari rencana {{ number_format($totalTargetPohon,0,',','.') }} pohon</span>
    </div>
    <div class="metric-card mc-v2 mc-good">
      <div class="icn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6L9 17l-5-5"/></svg></div>
      <p class="label">Petak selesai</p><p class="value">{{ $petakSelesai }}</p>
    </div>
    <div class="metric-card mc-v2 mc-warn">
      <div class="icn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L14.7 3.86a2 2 0 00-3.4 0z"/></svg></div>
      <p class="label">Perlu perbaikan data</p><p class="value">{{ $perluPerbaikan }}</p>
      @if ($perluPerbaikan > 0)<span class="delta warn">segera tindak lanjuti</span>@endif
    </div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Petak di {{ $rph->nama_rph }}</h3></div>

    <div class="bar-chart">
      <div class="bar-chart-bars">
        @forelse ($petakRows as $row)
          @php
            $p = $row['latest'];
            $realisasi = $p ? $p->persentase_capaian : 0;
            // Sesuaikan nama field ini dengan kolom target di model Anda
            $target = $p && isset($p->target_persen) ? $p->target_persen : 100;

            // Tinggi bar diskalakan relatif terhadap $maxVal, bukan langsung persen,
            // supaya nilai di atas 100% tidak meluap keluar kotak
            $targetHeight = max(($target / $maxVal) * 100, 2);
            $realisasiHeight = max(($realisasi / $maxVal) * 100, 2);
          @endphp

          <div class="bar-group">
            <div class="bar-pair">
              <div class="bar-col">
                <span class="bar-value target">{{ $target }}%</span>
                <div class="bar-track">
                  <div class="bar-fill target" style="height:{{ $targetHeight }}%"></div>
                </div>
              </div>
              <div class="bar-col">
                <span class="bar-value realisasi">{{ $realisasi }}%</span>
                <div class="bar-track">
                  <div class="bar-fill realisasi" style="height:{{ $realisasiHeight }}%"></div>
                </div>
              </div>
            </div>
            <span class="bar-label">{{ $row['petak']->kode_petak }}</span>
          </div>
        @empty
          <p style="color:var(--ink-soft);">Belum ada petak terdaftar di RPH ini.</p>
        @endforelse
      </div>

      <div class="bar-chart-legend">
        <span class="legend-item"><i class="dot target"></i> Target</span>
        <span class="legend-item"><i class="dot realisasi"></i> Realisasi</span>
      </div>
    </div>
  </div>
@endsection

@push('styles')
<style>
  .bar-chart {
    padding: 8px 8px 0;
  }
  .bar-chart-bars {
    display: flex;
    align-items: flex-end;
    gap: 28px;
    height: 240px;
    padding-top: 28px; /* ruang untuk label angka di atas bar tertinggi */
    overflow-x: auto;
    overflow-y: visible;
    border-bottom: 1px solid rgba(0,0,0,0.08);
  }
  .bar-group {
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    flex-shrink: 0;
    text-decoration: none;
    color: inherit;
  }
  .bar-pair {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    flex: 1;
    overflow: visible;
  }
  .bar-col {
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    justify-content: flex-end;
    overflow: visible;
  }
  .bar-value {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 4px;
    white-space: nowrap;
  }
  .bar-value.target { color: #6C63FF; }
  .bar-value.realisasi { color: #1F9254; }
  .bar-track {
    width: 26px;
    height: 100%;
    display: flex;
    align-items: flex-end;
    overflow: visible;
  }
  .bar-fill {
    width: 100%;
    border-radius: 6px 6px 0 0;
    transition: height .3s ease;
  }
  .bar-fill.target { background: #8B85FF; }
  .bar-fill.realisasi { background: #1F9254; }
  .bar-label {
    margin-top: 10px;
    font-size: 12px;
    text-align: center;
    display: flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
    color: var(--ink-soft);
  }
  .bar-group .cam {
    width: 13px; height: 13px;
    color: var(--ink-soft);
  }

  .bar-chart-legend {
    display: flex;
    gap: 16px;
    margin-top: 12px;
    font-size: 12px;
    color: var(--ink-soft);
  }
  .legend-item { display: flex; align-items: center; gap: 6px; }
  .legend-item .dot {
    width: 10px; height: 10px;
    border-radius: 3px;
    display: inline-block;
  }
  .legend-item .dot.target { background: #8B85FF; }
  .legend-item .dot.realisasi { background: #1F9254; }
</style>
@endpush