<div x-data="{ 
    open: false, 
    messages: [
        { role: 'assistant', content: 'Halo <strong>{{ Auth::user()->name }}</strong> 👋! Saya <strong>AI MASTA</strong>, asisten pintar Desa Digital. Ada yang bisa saya bantu?' }
    ],
    userInput: '',
    loading: false,
    quickSent: false,
    async sendMessage(text = null) {
        const userMsg = text ?? this.userInput;
        if (!userMsg.trim() || this.loading) return;

        this.messages.push({ role: 'user', content: userMsg });
        this.userInput = '';
        this.quickSent = true;
        this.loading = true;

        // Auto scroll after user sends
        this.$nextTick(() => {
            const c = this.$refs.chatContainer;
            c.scrollTop = c.scrollHeight;
        });

        try {
            const response = await fetch('{{ route('ai.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    message: userMsg,
                    history: this.messages.slice(1, -1)
                })
            });

            const data = await response.json();
            const aiMsg = data.choices?.[0]?.message?.content ?? 'Maaf, saya tidak mendapat respons saat ini.';
            this.messages.push({ role: 'assistant', content: aiMsg });
        } catch (e) {
            this.messages.push({ role: 'assistant', content: 'Maaf, terjadi gangguan koneksi. Silakan coba lagi nanti.' });
        } finally {
            this.loading = false;
            this.$nextTick(() => {
                const c = this.$refs.chatContainer;
                c.scrollTop = c.scrollHeight;
            });
        }
    }
}" class="fixed bottom-6 right-6 z-[9999]">
    
    <!-- Floating Toggle Button -->
    <div class="relative">
        <button @click="open = !open" 
                class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 hover:from-blue-500 hover:to-indigo-600 text-white rounded-full shadow-2xl flex flex-col items-center justify-center transition-all hover:scale-105 active:scale-95 gap-0.5">
            <span x-show="!open" class="text-[9px] font-black tracking-tight leading-none">AI</span>
            <span x-show="!open" class="text-[11px] font-black tracking-widest leading-none">MASTA</span>
            <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <!-- Ping dot -->
        <span x-show="!open" class="absolute -top-0.5 -right-0.5 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white"></span>
        </span>
    </div>

    <!-- Chat Box -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-8 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-8 scale-95"
         class="absolute bottom-20 right-0 w-[340px] sm:w-[380px] bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-gray-100/50" 
         style="max-height: 550px;"
         x-cloak>
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <!-- AI Avatar -->
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex flex-col items-center justify-center shadow-inner">
                    <span class="text-[8px] font-black tracking-tight leading-none">AI</span>
                    <span class="text-[9px] font-black tracking-widest leading-none">MASTA</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm">AI MASTA</h4>
                    <p class="text-[10px] text-blue-100 flex items-center gap-1 mt-0.5">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                        Online • Asisten Desa Digital
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <!-- Clear Chat -->
                <button @click="messages = [{ role: 'assistant', content: 'Halo lagi 👋! Ada lagi yang bisa saya bantu?' }]; quickSent = false" 
                        title="Hapus percakapan"
                        class="text-blue-200 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
                <button @click="open = false" class="text-blue-200 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
        </div>

        <!-- Messages Container -->
        <div x-ref="chatContainer" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50/80 scroll-smooth" style="min-height: 300px; max-height: 340px;">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start items-end gap-2'">
                    <!-- AI Avatar for messages -->
                    <template x-if="msg.role === 'assistant'">
                        <div class="w-7 h-7 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex flex-col items-center justify-center shrink-0 shadow mb-0.5">
                            <span class="text-[5px] font-black text-white leading-none">AI</span>
                            <span class="text-[6px] font-black text-white tracking-wider leading-none">MASTA</span>
                        </div>
                    </template>
                    <div :class="msg.role === 'user' 
                                ? 'bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-t-2xl rounded-bl-2xl rounded-br-sm shadow-sm' 
                                : 'bg-white text-gray-800 rounded-t-2xl rounded-br-2xl rounded-bl-sm shadow-sm border border-gray-100'" 
                         class="max-w-[82%] px-3.5 py-2.5 text-sm leading-relaxed">
                        <div x-html="msg.content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>')"></div>
                    </div>
                </div>
            </template>
            
            <!-- Loading Bubble -->
            <div x-show="loading" class="flex justify-start items-end gap-2">
                <div class="w-7 h-7 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex flex-col items-center justify-center shrink-0 shadow">
                    <span class="text-[5px] font-black text-white leading-none">AI</span>
                    <span class="text-[6px] font-black text-white tracking-wider leading-none">MASTA</span>
                </div>
                <div class="bg-white rounded-t-2xl rounded-br-2xl rounded-bl-sm shadow-sm border border-gray-100 px-4 py-3 flex items-center gap-1">
                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-bounce [animation-delay:0.15s]"></div>
                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-bounce [animation-delay:0.3s]"></div>
                </div>
            </div>
        </div>

        <!-- Quick Buttons -->
        <div x-show="!quickSent" class="px-4 py-2 bg-white border-t border-gray-100 flex gap-2 overflow-x-auto shrink-0 scrollbar-hide">
            <button @click="sendMessage('Cek status pengajuan saya')" 
                    class="shrink-0 text-[10px] font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 border border-blue-100 px-3 py-1.5 rounded-full transition-all whitespace-nowrap">
                📋 Cek Status
            </button>
            <button @click="sendMessage('Cara mengajukan surat?')" 
                    class="shrink-0 text-[10px] font-semibold text-green-600 bg-green-50 hover:bg-green-100 border border-green-100 px-3 py-1.5 rounded-full transition-all whitespace-nowrap">
                📄 Ajukan Surat
            </button>
            <button @click="sendMessage('Apa saja layanan yang tersedia?')" 
                    class="shrink-0 text-[10px] font-semibold text-purple-600 bg-purple-50 hover:bg-purple-100 border border-purple-100 px-3 py-1.5 rounded-full transition-all whitespace-nowrap">
                🏛️ Lihat Layanan
            </button>
            <button @click="sendMessage('Berita terbaru desa?')" 
                    class="shrink-0 text-[10px] font-semibold text-orange-600 bg-orange-50 hover:bg-orange-100 border border-orange-100 px-3 py-1.5 rounded-full transition-all whitespace-nowrap">
                📰 Berita Desa
            </button>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-gray-100 shrink-0">
            <form @submit.prevent="sendMessage()" class="flex items-center gap-2">
                <input type="text" 
                       x-model="userInput" 
                       @keydown.enter.prevent="sendMessage()"
                       placeholder="Ketik pertanyaan Anda..." 
                       class="flex-1 bg-gray-100 border-none rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none"
                       :disabled="loading">
                <button type="submit" 
                        :disabled="loading || !userInput.trim()"
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-xl flex items-center justify-center hover:from-blue-600 hover:to-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all shadow-sm shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
            <p class="text-[9px] text-center text-gray-400 mt-1.5">AI MASTA • Asisten Desa Digital • Powered by AI</p>
        </div>
    </div>
</div>
