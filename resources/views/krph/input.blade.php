@extends('layouts.krph')
@section('title', 'Input Data Lapangan')
@section('content')
  <div class="topbar">
    <div><h1>Input realisasi progres</h1><p class="sub">Naik talang tempurung — petak di wilayah kerja Anda</p></div>
    <div class="date mono">{{ now()->translatedFormat('d M Y') }}</div>
  </div>

  <div class="grid-2col krph-input-grid">
    <div>
      <div class="panel">
        <div class="panel-head"><h3>Formulir input petak</h3></div>

        <form method="GET" id="petakPickForm" class="petak-pick-form">
          <div class="field">
            <label>Petak</label>
            <div class="select-wrap">
              <select name="petak" onchange="this.form.submit()">
                @foreach ($petakList as $p)
                  <option value="{{ $p->id_petak }}" @selected($petakSelected && $petakSelected->id_petak === $p->id_petak)>
                    {{ $p->kode_petak }} — {{ $p->total_pohon ?? 0 }} pohon
                  </option>
                @endforeach
              </select>
              <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M6 9l6 6 6-6"/></svg>
            </div>
          </div>
        </form>

        @if ($latestPetakStatus && $latestPetakStatus->status_validasi === 'Tidak Valid')
          <p class="capaian-result" style="background:var(--danger-bg); color:var(--danger);">Input terakhir petak ini <strong>tidak valid</strong>: {{ $latestPetakStatus->alasan_tidak_valid ?? 'data tidak lengkap' }}. Silakan lengkapi ulang di bawah.</p>
        @endif

        <form method="POST" action="{{ route('krph.input.store') }}" enctype="multipart/form-data" class="form-grid krph-input-form">
          @csrf
          <input type="hidden" name="id_petak" value="{{ $petakSelected?->id_petak }}">

          @if ($errors->any())
            <div class="capaian-result" style="background:var(--danger-bg); color:var(--danger);">
              @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
              @endforeach
            </div>
          @endif

          <div class="form-section">
            <p class="form-section-label">Informasi wilayah</p>
            <div class="form-section-body two-col">
              <div class="field">
                <label>BKPH / RPH</label>
                <div class="readonly-box">{{ $rph->bkph?->nama_bkph }} · {{ $rph->nama_rph }}</div>
              </div>
              <div class="field">
                <label>Mandor sadap / alur kerja</label>
                <div class="select-wrap">
                  <select name="id_mandor" required>
                    <option value="">— pilih mandor —</option>
                    @foreach ($mandorList as $m)
                      <option value="{{ $m->id_mandor }}" @selected(old('id_mandor') == $m->id_mandor)>{{ $m->nama_mandor }} — {{ $m->alur_kerja }}</option>
                    @endforeach
                  </select>
                  <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M6 9l6 6 6-6"/></svg>
                </div>
              </div>
            </div>
          </div>

          <div class="form-section">
            <p class="form-section-label">Periode & target</p>
            <div class="form-section-body two-col">
              <div class="field">
                <label>Tanggal update</label>
                <input type="date" name="tanggal_update" value="{{ old('tanggal_update', now()->format('Y-m-d')) }}" required>
              </div>
              <div class="field">
                <label>Target periode berjalan</label>
                <div class="target-badge" title="Target periode berjalan">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                  {{ $targetPersen }}% — {{ now()->translatedFormat('F Y') }}
                </div>
              </div>
            </div>
          </div>

          <div class="form-section">
            <p class="form-section-label">Realisasi</p>
            <div class="form-section-body">
              <div class="capaian-grid">
                <div class="field">
                  <label>Jumlah pohon tambahan </label>
                  <input type="number" name="jumlah_pohon_realisasi" id="pohonRealisasi" min="0" value="{{ old('jumlah_pohon_realisasi') }}" oninput="hitungCapaian()" required>
                </div>
                <div class="field">
                  <label>Rencana pohon petak ini</label>
                  <div class="rencana-display mono" id="rencanaDisplay">{{ $petakSelected?->total_pohon ?? 0 }} pohon</div>
                </div>
              </div>
              <span class="capaian-result" id="capaianHasil">—</span>
            </div>
          </div>

          <div class="form-section">
            <p class="form-section-label">Dokumentasi & catatan</p>
            <div class="form-section-body">
              <div class="field">
                <label>Dokumentasi foto <span style="color:var(--danger); font-weight:400;">(wajib)</span></label>
                <input type="file" name="foto" accept="image/*" required>
              </div>
              <div class="field">
                <label>Catatan lapangan (opsional)</label>
                <textarea name="catatan_lapangan">{{ old('catatan_lapangan') }}</textarea>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn-primary" type="submit" id="btnSubmitRealisasi">Simpan data</button>
            <button class="btn-secondary" type="reset" onclick="setTimeout(hitungCapaian)">Batal</button>
          </div>
        </form>
      </div>
    </div>

    <div>
      <div class="panel">
        <div class="panel-head">
          <h3>Status & petak di {{ $rph->nama_rph }}</h3>
          <a class="btn-export" href="{{ route('krph.export.unduh', ['id_rph' => $rph->id_rph]) }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
            Ekspor ke Excel (.csv)
          </a>
        </div>

        <div class="table-scroll">
          <table>
            <tr>
              <th>Petak</th>
              <th>Target</th>
              <th>Realisasi</th>
              <th>Tanggal update</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
            @forelse ($riwayatTerbaru ?? collect() as $latest)
              @php $p = $latest->petak; @endphp
              <tr>
                <td class="mono">{{ $p->kode_petak }}</td>
                <td class="mono">{{ $targetPersen }}%</td>
                <td class="mono">{{ $latest->persentase_capaian }}%</td>
                <td class="mono">{{ $latest->tanggal_update->translatedFormat('d M Y') }}</td>
                <td>
                  @if ($latest->status_validasi === 'Valid')
                    <span class="status-label ok">Tersimpan</span>
                  @elseif ($latest->status_validasi === 'Menunggu')
                    <span class="status-label" style="color:var(--warning, #b8860b);">Menunggu validasi</span>
                  @else
                    <span class="status-label bad">Tidak Valid</span>
                    <div class="alasan-note">{{ $latest->alasan_tidak_valid ?? 'Data belum lengkap.' }}</div>
                  @endif
                </td>
                <td class="aksi-cell">
                  @if ($latest->status_validasi === 'Tidak Valid')
                    <a class="btn-ghost" href="{{ route('krph.input', ['petak' => $p->id_petak]) }}">Perbaiki</a>
                  @else
                    <span class="aksi-empty">—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" style="text-align:center; color:var(--ink-faint); padding:1rem 0;">Belum ada data yang diinput di RPH ini.</td>
              </tr>
            @endforelse
          </table>
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    // Baseline = baris terakhir yang tersimpan di database. Input di form = TAMBAHAN sejak update terakhir.
    const TOTAL_SEBELUMNYA = {{ $latestPetakStatus->jumlah_pohon_realisasi ?? 0 }};
    const RENCANA_POHON = {{ $petakSelected?->total_pohon ?? 0 }};

    function hitungCapaian(){
      const inputBaru = parseInt(document.getElementById('pohonRealisasi').value || '0', 10);
      const totalBaru = TOTAL_SEBELUMNYA + inputBaru;
      const hasil = document.getElementById('capaianHasil');
      const btnSubmit = document.getElementById('btnSubmitRealisasi');

      if (RENCANA_POHON <= 0){
        hasil.style.color = '';
        hasil.textContent = 'Rencana pohon petak ini belum diisi KPH.';
        btnSubmit.disabled = false;
        return;
      }

      if (TOTAL_SEBELUMNYA >= RENCANA_POHON) {
        hasil.style.color = 'var(--danger)';
        hasil.textContent = `⚠ Petak ini sudah mencapai 100% realisasi (${TOTAL_SEBELUMNYA}/${RENCANA_POHON} pohon). Tidak bisa menambah input baru.`;
        btnSubmit.disabled = true;
        return;
      }

      const pct = Math.round(totalBaru / RENCANA_POHON * 100);

      if (totalBaru > RENCANA_POHON) {
        const sisaKuota = RENCANA_POHON - TOTAL_SEBELUMNYA;
        hasil.style.color = 'var(--danger)';
        hasil.textContent = `⚠ Total akan jadi ${totalBaru}/${RENCANA_POHON} pohon (${pct}%) — melebihi rencana! Sisa kuota yang bisa ditambahkan: ${sisaKuota} pohon.`;
        btnSubmit.disabled = true;
        return;
      }

      hasil.style.color = '';
      hasil.textContent = `Total setelah ditambah: ${totalBaru}/${RENCANA_POHON} pohon (${pct}%) — sisa kuota: ${RENCANA_POHON - totalBaru} pohon`;
      btnSubmit.disabled = false;
    }
    hitungCapaian();
  </script>
  @endpush

  @push('styles')
  <style>
    /* Form kiri sedikit lebih ramping, tabel kanan dapat ruang lebih */
    .krph-input-grid {
      grid-template-columns: 1.05fr 1.2fr;
      align-items: start;
    }

    .petak-pick-form { margin-bottom: 1rem; }

    .krph-input-form { display: flex; flex-direction: column; gap: 1.1rem; }
    .form-section-label {
      font-size: 0.76rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--ink-soft);
      margin: 0 0 0.5rem;
    }
    .form-section-body { display: flex; flex-direction: column; gap: 0.75rem; }
    .form-section-body.two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.85rem;
      align-items: end;
    }

    .capaian-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.85rem;
      margin-bottom: 0.5rem;
    }

    .target-badge {
      display: flex;
      align-items: center;
      gap: 6px;
      background: var(--accent-bg, #f3f2ff);
      color: var(--accent, #6C63FF);
      border-radius: 8px;
      padding: 0.5rem 0.7rem;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .target-badge svg { width: 15px; height: 15px; flex-shrink: 0; }

    .panel-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.6rem; }

    .alasan-note {
      font-size: 0.74rem;
      color: var(--danger);
      margin-top: 2px;
    }

    .table-scroll { overflow-x: auto; }
    .table-scroll table { width: 100%; font-size: 0.85rem; }

    /* Ikon dropdown custom untuk select Petak & Mandor */
    .select-wrap {
      position: relative;
      display: block;
    }
    .select-wrap select {
      width: 100%;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      padding-right: 34px;
    }
    .select-wrap .select-chevron {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      width: 16px;
      height: 16px;
      color: var(--ink-soft);
      pointer-events: none;
    }

    /* Tombol ekspor: blok hijau, teks putih */
    .btn-export {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 8px;
      background: #1F9254;
      color: #ffffff;
      font-size: 0.85rem;
      font-weight: 600;
      text-decoration: none;
      white-space: nowrap;
      transition: background .15s ease;
    }
    .btn-export:hover { background: #187a45; color: #ffffff; }
    .btn-export svg { width: 16px; height: 16px; flex-shrink: 0; }

    /* Kolom Aksi: sekarang jadi tombol kecil solid ungu-muda + label jelas,
       supaya tidak "hilang" seperti sebelumnya */
    .aksi-cell { white-space: nowrap; }
    .btn-ghost {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 6px;
      background: var(--accent-bg, #f3f2ff);
      color: var(--accent, #6C63FF);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      border: 1px solid rgba(108,99,255,0.25);
      transition: background .15s ease, color .15s ease;
    }
    .btn-ghost:hover {
      background: var(--accent, #6C63FF);
      color: #ffffff;
    }
    .aksi-empty {
      color: var(--ink-faint, #b7bcc4);
      font-size: 0.82rem;
    }

    @media (max-width: 720px) {
      .form-section-body.two-col,
      .capaian-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 960px) {
      .krph-input-grid { grid-template-columns: 1fr; }
    }
  </style>
  @endpush
@endsection