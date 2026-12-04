<div class="eo-tix-cta">
    <div class="eo-tix-cta-text">
        <h3>Siap Jual Tiket Event di BuyleTIX? (0% Platform Fee EO)</h3>
        <p>Buat halaman penjualan tiket, pembayaran QRIS &amp; Virtual Account otomatis, serta scan QR gate via browser HP panitia.</p>
    </div>
    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
        <a href="{{ url('/tix/info#simulasi-biaya') }}" class="eo-btn-secondary">Simulasi Biaya Tiket</a>
        <a href="{{ url('/tix/auth') }}" class="eo-btn-primary">Buat Event Gratis</a>
    </div>
</div>
<div id="eoToast" class="eo-toast" role="status" aria-live="polite"></div>
<script>
    window.eoShowToast = function (msg) {
        var el = document.getElementById('eoToast');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
        clearTimeout(window._eoToastTimer);
        window._eoToastTimer = setTimeout(function () { el.classList.remove('show'); }, 2400);
    };
</script>
