@extends('layouts.kph')
@section('title', 'Progres Realisasi')
@section('content')
  <div class="topbar">
    <div>
      <h1>Progres realisasi
        <span class="live-badge" style="font-size:0.7rem; vertical-align:middle;"><span class="live-dot"></span>Data real-time</span>
      </h1>
      <p class="sub">BKPH {{ auth()->user()->bkph->nama_bkph ?? '-' }} — input realisasi dari seluruh RPH di wilayah ini</p>
    </div>
    <div class="date mono"><span class="live-dot"></span>Diperbarui real-time · {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>
  </div>

  <div class="stack-full">
    <div class="panel">
      <div class="panel-head">
        <h3>Daftar realisasi masuk</h3>
      </div>

      @if($progres->isEmpty())
        <p class="sub" style="padding:16px 2px;">Belum ada realisasi yang diinput di wilayah ini.</p>
      @else
        <table class="table" style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              <th style="text-align:left; padding:10px 8px;">RPH</th>
              <th style="text-align:left; padding:10px 8px;">Petak</th>
              <th style="text-align:left; padding:10px 8px;">Diinput oleh</th>
              <th style="text-align:right; padding:10px 8px;">Realisasi (pohon)</th>
              <th style="text-align:right; padding:10px 8px;">Capaian</th>
              <th style="text-align:left; padding:10px 8px;">Tanggal</th>
              <th style="text-align:left; padding:10px 8px;">Status</th>
              <th style="text-align:left; padding:10px 8px;">Foto</th>
            </tr>
          </thead>
          <tbody>
            @foreach($progres as $r)
              <tr style="border-top:1px solid var(--line, #e5e0d5);">
                <td style="padding:10px 8px;">{{ $r->petak->rph->nama_rph ?? '-' }}</td>
                <td style="padding:10px 8px;">{{ $r->petak->kode_petak ?? '-' }}</td>
                <td style="padding:10px 8px;">{{ $r->user->nama ?? '-' }}</td>
                <td style="padding:10px 8px; text-align:right;">{{ number_format($r->jumlah_pohon_realisasi, 0, ',', '.') }}</td>
                <td style="padding:10px 8px; text-align:right;">
                  <span class="delta {{ $r->status_warna === 'hijau' ? 'up' : ($r->status_warna === 'kuning' ? 'flat' : 'warn') }}">
                    {{ $r->persentase_capaian }}%
                  </span>
                </td>
                <td style="padding:10px 8px;">{{ $r->tanggal_update->translatedFormat('d M Y') }}</td>
                <td style="padding:10px 8px;">
                  @if($r->status_validasi === 'Valid')
                    <span class="delta up">Valid</span>
                  @elseif($r->status_validasi === 'Tidak Valid')
                    <span class="delta warn" title="{{ $r->alasan_tidak_valid }}">Tidak valid</span>
                  @else
                    <span class="delta flat">Menunggu</span>
                  @endif
                </td>
                <td style="padding:10px 8px;">
                  @if($r->dokumentasiFoto->isNotEmpty())
                    <div style="display:flex; gap:6px;">
                      @foreach($r->dokumentasiFoto as $foto)
                        <button type="button" onclick="dfOpenFoto({{ $foto->id_foto }})"
                                style="padding:0; border:none; background:none; cursor:pointer;">
                          <img src="{{ asset('storage/'.$foto->path_foto) }}" alt="{{ $foto->keterangan }}"
                              style="width:40px; height:40px; object-fit:cover; border-radius:6px; border:1px solid var(--line,#e5e0d5);">
                        </button>
                      @endforeach
                    </div>
                  @else
                    <span class="sub">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div style="margin-top:16px;">
          {{ $progres->links() }}
        </div>
      @endif
    </div>
  </div>
  @include('partials.dokumentasi-foto-modal')
@endsection
