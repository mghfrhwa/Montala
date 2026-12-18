{{-- Modal popup dokumentasi foto. Include sekali per halaman: @include('partials.dokumentasi-foto-modal') --}}
<div class="df-modal-overlay" id="dfModalOverlay">
  <div class="df-modal">
    <button type="button" class="df-close-x" onclick="dfCloseModal()">✕</button>
    <div id="dfModalBody">
      <p style="text-align:center; padding:2rem 0; color:var(--ink-soft);">Memuat...</p>
    </div>
  </div>
</div>

<style>
  .df-modal-overlay{
    display:none; position:fixed; inset:0; background:rgba(20,30,24,.6); z-index:1000;
    align-items:flex-start; justify-content:center; padding:48px 20px; overflow-y:auto;
  }
  .df-modal-overlay.open{display:flex;}
  .df-modal{
    background:#fff; border-radius:14px; max-width:30rem; width:100%; padding:24px;
    box-shadow:0 20px 60px rgba(0,0,0,.25); position:relative;
  }
  .df-close-x{position:absolute; top:12px; right:14px; border:none; background:none; font-size:18px; cursor:pointer; color:var(--ink-soft);}
  .df-modal img{width:100%; border-radius:0.7rem; margin-bottom:1rem;}
</style>

<script>
  function dfOpenFoto(idFoto){
    const overlay = document.getElementById('dfModalOverlay');
    const body = document.getElementById('dfModalBody');
    body.innerHTML = '<p style="text-align:center; padding:2rem 0; color:var(--ink-soft);">Memuat...</p>';
    overlay.classList.add('open');

    fetch(`/foto/${idFoto}`, { headers: { 'Accept': 'application/json' } })
      .then(res => {
        if (!res.ok) throw new Error('Gagal memuat foto');
        return res.json();
      })
      .then(d => {
        body.innerHTML = `
          <img src="${d.url}" alt="Dokumentasi foto">
          <h4 style="margin:0 0 0.3rem;">${d.keterangan}</h4>
          <p style="margin:0 0 0.15rem; color:var(--ink-soft); font-size:0.9rem;">
            ${d.nama_bkph ?? ''} · ${d.nama_rph ?? ''} · Petak ${d.kode_petak ?? '—'}
          </p>
          <p style="margin:0 0 0.15rem; color:var(--ink-soft); font-size:0.9rem;">
            Diunggah ${d.tanggal_upload} oleh ${d.diunggah_oleh ?? '—'}
          </p>
          <p style="margin:0.6rem 0 0; font-size:0.9rem;">
            Capaian: <strong>${d.persentase_capaian}%</strong> (${d.jumlah_pohon_realisasi} / ${d.total_pohon_petak} pohon)
          </p>
          ${d.catatan_lapangan ? `<p style="margin:0.4rem 0 0; font-size:0.88rem; color:var(--ink-soft);">Catatan: ${d.catatan_lapangan}</p>` : ''}
        `;
      })
      .catch(() => {
        body.innerHTML = '<p style="text-align:center; padding:2rem 0; color:var(--su-red, #a13d30);">Gagal memuat foto. Coba lagi.</p>';
      });
  }

  function dfCloseModal(){
    document.getElementById('dfModalOverlay').classList.remove('open');
  }

  document.getElementById('dfModalOverlay')?.addEventListener('click', function(e){
    if (e.target === this) dfCloseModal();
  });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') dfCloseModal();
  });
</script>