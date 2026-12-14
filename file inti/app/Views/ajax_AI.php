<script>
$(document).ready(function() {
    // Gunakan selector ID agar lebih presisi, ganti #btn-ai-robot sesuai ID tombolmu
    $(document).on('click', '.group:has(.fa-robot), #btn-ai-robot', function(e) {
        e.preventDefault(); // Mencegah reload jika itu tag <a>

        const userPrompt = prompt("Halo! Ada yang bisa Asisten GriyaGata bantu hari ini?");
        
        if (userPrompt && userPrompt.trim() !== "") {
            console.log("Mengirim pesan ke AI...");
            
            $.ajax({
                url: "<?= base_url('ai/chat') ?>",
                type: "POST",
                data: { 
                    pesan: userPrompt,
                    "<?= csrf_token() ?>": "<?= csrf_hash() ?>" // Pengaman CI4
                },
                dataType: "json",
                beforeSend: function() {
                    // Opsional: Kasih loading sederhana di console
                    console.log("Sedang memproses...");
                },
                success: function(response) {
                    // Di Controller kamu tadi pake key 'jawaban' kan?
                    if (response.status === 'success' || response.jawaban) {
                        alert("Asisten AI: " + response.jawaban);
                    } else {
                        alert("AI tidak memberikan jawaban yang valid.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Detail Error: ", xhr.responseText);
                    alert("Gagal koneksi ke server. Pastikan Route 'ai/chat' sudah benar.");
                }
            });
        }
    });
});
</script>