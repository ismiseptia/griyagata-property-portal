<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asisten AI GriyaGata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .chat-container { height: calc(100vh - 160px); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <div class="max-w-4xl mx-auto mt-5 px-4">
        <div class="bg-white shadow-sm border rounded-t-2xl p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-lg">
                    <i class="fa-solid fa-robot text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">Asisten GriyaGata</h2>
                    <p class="text-xs text-green-500 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Online
                    </p>
                </div>
            </div>
            <a href="<?= base_url('/') ?>" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-house"></i></a>
        </div>

        <div id="chat-box" class="bg-white border-x p-6 overflow-y-auto chat-container flex flex-col gap-4">
            <div class="flex gap-3 max-w-[80%]">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex-shrink-0 flex items-center justify-center">
                    <i class="fa-solid fa-robot text-slate-500 text-xs"></i>
                </div>
                <div class="bg-slate-100 p-3 rounded-2xl rounded-tl-none text-slate-700 text-sm">
                    Halo! Saya Asisten AI GriyaGata. Ada yang bisa saya bantu terkait properti atau hunian hari ini?
                </div>
            </div>
        </div>

        <div class="bg-white border shadow-lg rounded-b-2xl p-4">
            <form id="chat-form" class="flex gap-2">
                <input type="text" id="user-input" placeholder="Tanyakan sesuatu..." 
                    class="flex-1 bg-slate-100 border-none focus:ring-2 focus:ring-blue-500 rounded-xl px-4 py-3 text-sm outline-none">
                <button type="submit" class="bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition-all">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const chatBox = $('#chat-box');

            function appendMessage(role, text) {
                const isUser = role === 'user';
                const html = `
                    <div class="flex gap-3 ${isUser ? 'justify-end' : ''} animate-fade-in">
                        ${!isUser ? '<div class="w-8 h-8 rounded-full bg-slate-200 flex-shrink-0 flex items-center justify-center"><i class="fa-solid fa-robot text-slate-500 text-xs"></i></div>' : ''}
                        <div class="${isUser ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-slate-100 text-slate-700 rounded-tl-none'} p-3 rounded-2xl text-sm max-w-[80%] shadow-sm">
                            ${text}
                        </div>
                    </div>
                `;
                chatBox.append(html);
                chatBox.scrollTop(chatBox[0].scrollHeight);
            }

            $('#chat-form').on('submit', function(e) {
                e.preventDefault();
                const input = $('#user-input');
                const message = input.val().trim();

                if (!message) return;

                appendMessage('user', message);
                input.val('');

                // Loading Indicator
                const loadingId = 'loading-' + Date.now();
                chatBox.append(`<div id="${loadingId}" class="text-xs text-slate-400 italic">Asisten sedang mengetik...</div>`);

                $.ajax({
                    url: "<?= base_url('ai/chat') ?>",
                    type: "POST",
                    data: { 
                        pesan: message,
                        "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
                    },
                    dataType: "json",
                    success: function(response) {
                        $(`#${loadingId}`).remove();
                        if (response.jawaban) {
                            appendMessage('ai', response.jawaban);
                        } else {
                            appendMessage('ai', 'Maaf, AI tidak merespons. Silakan coba lagi.');
                        }
                    },
                    error: function(xhr) {
                        $(`#${loadingId}`).remove();
                        var pesanError = 'Maaf, sepertinya ada masalah koneksi.';
                        if (xhr.responseJSON && xhr.responseJSON.jawaban) {
                            pesanError = xhr.responseJSON.jawaban;
                        }
                        appendMessage('ai', pesanError);
                    }
                });
            });
        });
    </script>
</body>
</html>