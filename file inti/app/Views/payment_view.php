<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran GriyaGata</title>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="YOUR_MIDTRANS_CLIENT_KEY"></script>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Konfirmasi Pembayaran</h2>
    <p>Paket <?= esc($packageLabel) ?> - GriyaGata</p>
    <p>Total: <strong>Rp <?= number_format($amount, 0, ',', '.') ?></strong></p>
    <button id="pay-button">Bayar Sekarang </button>
</div>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        // Panggil popup Midtrans menggunakan snapToken dari Controller
        window.snap.pay('<?= $snapToken ?>', {
            onSuccess: function(result){
                // Redirect ke halaman sukses setelah payment berhasil
                window.location.href = "<?= base_url('payment/success') ?>?order_id=" + encodeURIComponent(result.order_id) + "&package=<?= urlencode(strtolower($packageLabel)) ?>&amount=<?= $amount ?>&type=<?= urlencode($type ?? 'iklan') ?>&property_id=<?= urlencode($propertyId ?? '') ?>";
            },
            onPending: function(result){
                alert("Menunggu pembayaran...");
            },
            onError: function(result){
                alert("Pembayaran gagal!");
            }
        });
    });
</script>

</body>
</html>