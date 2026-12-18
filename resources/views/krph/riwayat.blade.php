@extends('layouts.krph')
@section('title', 'Riwayat Input')

@push('styles')
<style>
  /* ===== Tombol Aksi (Edit / Hapus) ===== */
  .riwayat-aksi{display:flex; gap:8px; align-items:center;}

  .riwayat-btn{
    font-family:'Inter', sans-serif;
    font-size:12.5px;
    font-weight:600;
    padding:7px 14px;
    border-radius:8px;
    cursor:pointer;
    line-height:1;
    border:none;
    transition:opacity .15s ease, transform .1s ease;
  }
  .riwayat-btn:hover{ opacity:.88; }
  .riwayat-btn:active{ transform:scale(.97); }

  .riwayat-btn-edit{
    background:#c9962e;
    color:#fff;
  }

  .riwayat-btn-delete{
    background:#a13d30;
    color:#fff;
  }

  .riwayat-aksi-locked{
    display:inline-flex; align-items:center; gap:6px;
    padding:6px 10px; border-radius:8px;
    background:#f3efe4; border:1px solid #e4dfd0;
    color:#8a8f86; font-size:12px; font-family:'Inter', sans-serif;
    white-space:nowrap;
  }
  .riwayat-aksi-locked svg{ width:14px; height:14px; flex-shrink:0; }

  /* ===== Modal Edit Riwayat ===== */
  #modal-riwayat-edit .pw-modal{max-width:480px;}

  #modal-riwayat-edit .field{margin-bottom:14px;}
  #modal-riwayat-edit .field label{
    display:block; font-size:13px; font-weight:600; margin-bottom:5px; color:#1e2a24;
    font-family:'Inter', sans-serif;
  }
  #modal-riwayat-edit .field input,
  #modal-riwayat-edit .field select,
  #modal-riwayat-edit .field textarea{
    width:100%;
    border:1px solid #e4dfd0;
    border-radius:8px;
    padding:9px 12px;
    font-size:14px;
    background:#f3efe4;
    box-sizing:border-box;
    font-family:'Inter', sans-serif;
    color:#1e2a24;
  }
  #modal-riwayat-edit .field input:focus,
  #modal-riwayat-edit .field select:focus,
  #modal-riwayat-edit .field textarea:focus{
    outline:none;
    border-color:#c9962e;
    background:#fff;
  }
  #modal-riwayat-edit .field textarea{resize:vertical;}

  #modal-riwayat-edit .field-readonly{
    background:#f3efe4;
    border:1px solid #e4dfd0;
    border-radius:8px;
    padding:9px 12px;
    font-size:14px;
    color:#5c6b62;
  }

  #modal-riwayat-edit .info-row{
    display:flex; gap:16px; margin-bottom:14px;
    font-size:12.5px; color:#5c6b62; font-family:'Inter', sans-serif;
  }
  #modal-riwayat-edit .info-row strong{color:#1e2a24;}

  #modal-riwayat-edit .foto-row{
    display:flex; align-items:center; gap:12px; margin-bottom:14px;
  }
  #modal-riwayat-edit .foto-current-btn{
    width:52px; height:52px; border-radius:10px; flex-shrink:0;
    background:rgba(201,150,46,.14); border:1px solid rgba(201,150,46,.35);
    font-size:20px; cursor:pointer;
  }
  #modal-riwayat-edit .foto-current-empty{
    width:52px; height:52px; border-radius:10px; flex-shrink:0;
    background:#f3efe4; border:1px solid #e4dfd0;
    display:flex; align-items:center; justify-content:center;
    color:#8a8f86; font-size:12px;
  }
  #modal-riwayat-edit .foto-hint{font-size:12px; color:#5c6b62; font-family:'Inter', sans-serif;}

  #modal-riwayat-edit .riwayat-modal-errors{
    background:rgba(161,61,48,.08);
    border:1px solid rgba(161,61,48,.25);
    border-radius:8px;
    padding:10px 14px;
    margin-bottom:16px;
  }
  #modal-riwayat-edit .riwayat-modal-errors p{
    margin:2px 0;
    color:#a13d30;
    font-size:13px;
  }
</style>
@endpush

@section('content')
  <div class="topbar"><div><h1>Riwayat input</h1><p class="sub">Semua data yang pernah Anda masukkan, lengkap dengan foto dokumentasi tiap inputan</p></div></div>

  <div class="panel">
    <form method="GET" class="form-grid cols-4" style="margin-bottom:0;">
      <div class="field" style="margin-bottom:0;">
        <label>Bulan</label>
        <select name="bulan" onchange="this.form.submit()">
          <option value="">Semua bulan</option>
          @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $m)
            <option value="{{ $m }} {{ now()->year }}" @selected(request('bulan') === $m.' '.now()->year)>{{ $m }} {{ now()->year }}</option>
          @endforeach
        </select>
      </div>
      <div class="field" style="margin-bottom:0;">
        <label>Petak</label>
        <select name="petak" onchange="this.form.submit()">
          <option value="">Semua petak</option>
          @foreach ($petakList as $p)
            <option value="{{ $p->kode_petak }}" @selected(request('petak') === $p->kode_petak)>{{ $p->kode_petak }}</option>
          @endforeach
        </select>
      </div>
    </form>
  </div>

  <div class="panel">
    <table id="riwayatTable">
      <tr><th>Tanggal</th><th>BKPH</th><th>RPH</th><th>Petak</th><th>Mandor</th><th>Capaian</th><th>Foto</th><th>Aksi</th></tr>
      @foreach ($riwayat as $r)
        <tr>
          <td class="mono">{{ $r->tanggal_update->translatedFormat('d M Y') }}</td>
          <td>{{ $r->petak?->rph?->bkph?->nama_bkph }}</td>
          <td>{{ $r->petak?->rph?->nama_rph }}</td>
          <td class="mono">{{ $r->petak?->kode_petak }}</td>
          <td>{{ $r->mandor?->nama_mandor ?? '—' }}</td>
          <td class="mono">{{ $r->persentase_capaian }}%</td>
          <td>
            @if ($r->dokumentasiFoto->isNotEmpty())
              <button type="button" class="thumb-sq" style="background:var(--primary-light); border:none; cursor:pointer;"
                onclick="dfOpenFoto({{ $r->dokumentasiFoto->first()->id_foto }})">📷</button>
            @else
              <span class="thumb-sq empty">—</span>
            @endif
          </td>
          <td>
            @if (in_array($r->id_realisasi, $latestRealisasiIds))
              <div class="riwayat-aksi">
                <button type="button" class="riwayat-btn riwayat-btn-edit riwayat-edit-btn"
                  data-id="{{ $r->id_realisasi }}"
                  data-kode-petak="{{ $r->petak?->kode_petak }}"
                  data-total-pohon="{{ $r->total_pohon_petak }}"
                  data-persentase="{{ $r->persentase_capaian }}"
                  data-id-mandor="{{ $r->id_mandor }}"
                  data-tanggal-update="{{ $r->tanggal_update->format('Y-m-d') }}"
                  data-jumlah-pohon="{{ $r->jumlah_pohon_realisasi }}"
                  data-catatan="{{ $r->catatan_lapangan }}"
                  data-id-foto="{{ $r->dokumentasiFoto->first()->id_foto ?? '' }}">
                  Edit
                </button>

                <form action="{{ route('krph.riwayat.destroy', $r->id_realisasi) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="riwayat-btn riwayat-btn-delete" title="Hapus">Hapus</button>
                </form>
              </div>
            @else
              <span class="riwayat-aksi-locked" title="Sudah ada input baru untuk petak ini, data lama tidak bisa diubah">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <span>Sudah ada input baru</span>
              </span>
            @endif
          </td>
        </tr>
      @endforeach
    </table>
    @if ($riwayat->isEmpty())
      <p style="text-align:center; color:var(--ink-soft); padding:1rem 0;">Tidak ada data yang cocok dengan filter.</p>
    @endif
    <div style="margin-top:1rem;">{{ $riwayat->links() }}</div>
  </div>

  {{-- ===== MODAL EDIT RIWAYAT — lengkap seperti form input pertama kali ===== --}}
  <div class="pw-modal-overlay" id="modal-riwayat-edit">
    <div class="pw-modal">
      <button type="button" class="pw-close-x" onclick="closeModal('modal-riwayat-edit')">✕</button>
      <h3>Edit Riwayat</h3>
      <p class="sub">Petak <span id="riwayatEditKodePetak"></span></p>

      @if ($errors->any())
        <div class="riwayat-modal-errors">
          @foreach ($errors->all() as $e)
            <p>{{ $e }}</p>
          @endforeach
        </div>
      @endif

      <div class="info-row">
        <span>Total rencana pohon: <strong id="riwayatEditTotalPohon">—</strong></span>
        <span>Capaian saat ini: <strong id="riwayatEditPersentase">—</strong></span>
      </div>

      <form id="riwayatEditForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
          <label>Petak</label>
          <div class="field-readonly" id="riwayatEditPetakDisplay">—</div>
        </div>

        <div class="field">
          <label for="riwayatEditTanggal">Tanggal Update</label>
          <input type="date" name="tanggal_update" id="riwayatEditTanggal" required>
        </div>

        <div class="field">
          <label for="riwayatEditMandor">Mandor</label>
          <select name="id_mandor" id="riwayatEditMandor">
            <option value="">— Tidak ada —</option>
            @foreach ($mandorList as $m)
              <option value="{{ $m->id_mandor }}">{{ $m->nama_mandor }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="riwayatEditJumlah">Jumlah Pohon Realisasi (total kumulatif)</label>
          <input type="number" name="jumlah_pohon_realisasi" id="riwayatEditJumlah" min="0" required>
        </div>

        <div class="field">
          <label for="riwayatEditCatatan">Catatan Lapangan</label>
          <textarea name="catatan_lapangan" id="riwayatEditCatatan" rows="3"></textarea>
        </div>

        <div class="field">
          <label>Foto Dokumentasi</label>
          <div class="foto-row">
            <button type="button" class="foto-current-btn" id="riwayatEditFotoBtn" onclick="riwayatOpenCurrentFoto()">📷</button>
            <span class="foto-hint">Klik ikon untuk lihat foto saat ini. Unggah file di bawah kalau ingin menggantinya.</span>
          </div>
          <input type="file" name="foto" id="riwayatEditFoto" accept="image/*">
        </div>

        <div class="pw-modal-actions">
          <button type="button" class="pw-btn-cancel" onclick="closeModal('modal-riwayat-edit')">Batal</button>
          <button type="submit" class="pw-btn-save">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  @include('partials.dokumentasi-foto-modal')
@endsection

@push('scripts')
<script>
  let riwayatEditCurrentFotoId = null;

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.riwayat-edit-btn');
    if (!btn) return;

    const form = document.getElementById('riwayatEditForm');
    form.action = "{{ url('/input/riwayat') }}/" + btn.dataset.id;

    document.getElementById('riwayatEditKodePetak').textContent = btn.dataset.kodePetak ?? '';
    document.getElementById('riwayatEditPetakDisplay').textContent = btn.dataset.kodePetak ?? '—';
    document.getElementById('riwayatEditTotalPohon').textContent = (btn.dataset.totalPohon || '0') + ' pohon';
    document.getElementById('riwayatEditPersentase').textContent = (btn.dataset.persentase || '0') + '%';
    document.getElementById('riwayatEditTanggal').value = btn.dataset.tanggalUpdate ?? '';
    document.getElementById('riwayatEditMandor').value = btn.dataset.idMandor ?? '';
    document.getElementById('riwayatEditJumlah').value = btn.dataset.jumlahPohon ?? 0;
    document.getElementById('riwayatEditCatatan').value = btn.dataset.catatan ?? '';
    document.getElementById('riwayatEditFoto').value = '';

    riwayatEditCurrentFotoId = btn.dataset.idFoto || null;
    const fotoBtn = document.getElementById('riwayatEditFotoBtn');
    fotoBtn.style.display = riwayatEditCurrentFotoId ? 'flex' : 'none';

    document.getElementById('modal-riwayat-edit').classList.add('open');
  });

  function riwayatOpenCurrentFoto() {
    if (riwayatEditCurrentFotoId) {
      dfOpenFoto(riwayatEditCurrentFotoId);
    }
  }

  @if ($errors->any())
    document.addEventListener('DOMContentLoaded', function () {
      document.getElementById('modal-riwayat-edit').classList.add('open');
    });
  @endif
</script>
@endpush