# Integrasi Chatbot Asisten AI di Landing Page

Panduan ini menjelaskan cara menambahkan chatbot widget Asisten AI di halaman beranda GriyaGata.

## 📍 Opsi 1: Floating Chatbot Widget (Recommended)

Tambahkan kode berikut sebelum closing `</body>` tag di `app/Views/landing_page.php`:

### HTML untuk Widget

```html
<!-- Floating AI Chatbot Widget -->
<div id="ai-widget" class="fixed bottom-6 right-6 z-40">
    <!-- Toggle Button -->
    <button id="ai-toggle-btn" 
        class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center text-2xl hover:scale-110 animate-bounce"
        title="Chat dengan Asisten AI">
        <i class="fa-solid fa-robot"></i>
    </button>

    <!-- Chat Window -->
    <div id="ai-chat-window" class="hidden absolute bottom-20 right-0 w-96 max-w-[calc(100vw-24px)] bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden flex flex-col max-h-[500px]">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-robot text-lg"></i>
                <div>
                    <h3 class="font-bold text-sm">Asisten GriyaGata</h3>
                    <p class="text-xs opacity-90">Siap membantu</p>
                </div>
            </div>
            <button id="ai-close-btn" class="hover:bg-blue-500 p-1 rounded transition">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <!-- Chat Messages -->
        <div id="ai-widget-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50" style="max-height: 300px;">
            <div class="flex gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-robot text-blue-600 text-xs"></i>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl rounded-tl-none p-3 text-sm text-gray-700">
                    <p class="font-semibold mb-1">Halo! 👋</p>
                    <p class="text-xs">Tanya saya tentang properti di Surabaya. Saya siap bantu cari rumah impian Anda!</p>
                </div>
            </div>
        </div>

        <!-- Input Form -->
        <div class="border-t border-gray-200 p-3 bg-white">
            <form id="ai-widget-form" class="flex gap-2">
                <input type="text" 
                    id="ai-widget-input" 
                    placeholder="Tanya sesuatu..." 
                    class="flex-1 bg-gray-100 border-none focus:ring-2 focus:ring-blue-500 rounded-full px-4 py-2 text-sm outline-none"
                    autocomplete="off">
                <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full transition-all text-sm font-semibold"
                    id="ai-widget-send">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>
```

### CSS Tambahan (di bagian `<style>` atau Tailwind config)

```html
<style>
    #ai-widget-messages {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    
    #ai-widget-messages::-webkit-scrollbar {
        width: 6px;
    }
    
    #ai-widget-messages::-webkit-scrollbar-track {
        background: transparent;
    }
    
    #ai-widget-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    @media (max-width: 640px) {
        #ai-chat-window {
            width: calc(100vw - 32px) !important;
            right: 16px !important;
            bottom: 100px !important;
        }
    }
</style>
```

### JavaScript untuk Widget (Tambahkan sebelum closing `</body>`)

```html
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('ai-toggle-btn');
    const chatWindow = document.getElementById('ai-chat-window');
    const closeBtn = document.getElementById('ai-close-btn');
    const form = document.getElementById('ai-widget-form');
    const input = document.getElementById('ai-widget-input');
    const sendBtn = document.getElementById('ai-widget-send');
    const messagesBox = document.getElementById('ai-widget-messages');

    // Toggle chat window
    toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        chatWindow.classList.toggle('hidden');
        if (!chatWindow.classList.contains('hidden')) {
            input.focus();
        }
    });

    // Close chat window
    closeBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        chatWindow.classList.add('hidden');
    });

    // Close on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#ai-widget')) {
            chatWindow.classList.add('hidden');
        }
    });

    // Handle form submit
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = input.value.trim();
        
        if (!message) return;

        // Add user message to chat
        const userMsgHtml = `
            <div class="flex justify-end">
                <div class="bg-blue-600 text-white rounded-2xl rounded-tr-none p-3 text-sm max-w-[70%]">
                    ${escapeHtml(message)}
                </div>
            </div>
        `;
        messagesBox.insertAdjacentHTML('beforeend', userMsgHtml);
        input.value = '';
        
        // Disable send button
        sendBtn.disabled = true;
        
        // Show typing indicator
        const typingHtml = `
            <div id="typing-indicator" class="flex gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-robot text-blue-600 text-xs"></i>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl rounded-tl-none p-3">
                    <div class="flex gap-1">
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-pulse"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></span>
                    </div>
                </div>
            </div>
        `;
        messagesBox.insertAdjacentHTML('beforeend', typingHtml);
        messagesBox.scrollTop = messagesBox.scrollHeight;

        // Send to server
        fetch("<?= base_url('ai/chat') ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'pesan=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('typing-indicator').remove();
            
            if (data.status === 'success' && data.jawaban) {
                const aiMsgHtml = `
                    <div class="flex gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-robot text-blue-600 text-xs"></i>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-2xl rounded-tl-none p-3 text-sm text-gray-700 max-w-[70%]">
                            ${escapeHtml(data.jawaban).replace(/\n/g, '<br>')}
                        </div>
                    </div>
                `;
                messagesBox.insertAdjacentHTML('beforeend', aiMsgHtml);
            } else {
                const errorHtml = `
                    <div class="flex gap-2">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-exclamation text-red-600 text-xs"></i>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-2xl rounded-tl-none p-3 text-sm text-red-700 max-w-[70%]">
                            ${escapeHtml(data.jawaban || 'Maaf, terjadi kesalahan')}
                        </div>
                    </div>
                `;
                messagesBox.insertAdjacentHTML('beforeend', errorHtml);
            }
            
            messagesBox.scrollTop = messagesBox.scrollHeight;
        })
        .catch(error => {
            document.getElementById('typing-indicator').remove();
            console.error('Error:', error);
            const errorHtml = `
                <div class="flex gap-2">
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-exclamation text-red-600 text-xs"></i>
                    </div>
                    <div class="bg-red-50 border border-red-200 rounded-2xl rounded-tl-none p-3 text-sm text-red-700">
                        Ada masalah koneksi. Coba lagi nanti ya!
                    </div>
                </div>
            `;
            messagesBox.insertAdjacentHTML('beforeend', errorHtml);
            messagesBox.scrollTop = messagesBox.scrollHeight;
        })
        .finally(() => {
            sendBtn.disabled = false;
            input.focus();
        });
    });

    // Helper: Escape HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
});
</script>
```

---

## 📍 Opsi 2: Link ke Halaman Chatbot Penuh

Jika ingin link ke halaman chatbot lengkap, tambahkan di "Asisten AI" card:

```php
['icon' => 'fa-robot', 'label' => 'Asisten AI', 'url' => base_url('asisten-ai')],
```

---

## 🎨 Customization

### Ubah Warna Tombol
```html
<!-- Ganti class dari:
class="... bg-gradient-to-br from-blue-500 to-blue-700 ..."
ke:
class="... bg-gradient-to-br from-rumah123 to-blue-700 ..."
-->
```

### Ubah Pesan Welcome
```javascript
// Di HTML chat window, ubah text:
<p class="text-xs">Tanya saya tentang properti di Surabaya...</p>
```

### Ubah Posisi Widget
```html
<!-- Ganti bottom-6 right-6 dengan:
bottom-4 left-4  -> Bottom left
top-20 right-6   -> Top right
-->
<div id="ai-widget" class="fixed bottom-6 right-6 ...">
```

---

## ✅ Testing Checklist

- [ ] Toggle button works (open/close chat)
- [ ] Chat window responsive di mobile
- [ ] Send message works
- [ ] Typing indicator shows
- [ ] AI response displayed correctly
- [ ] Close button works
- [ ] Outside click closes window
- [ ] No console errors

---

Selamat! Widget chatbot sudah siap digunakan! 🚀
