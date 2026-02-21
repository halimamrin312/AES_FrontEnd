<x-layout title="Ujian Sedang Berlangsung">
    {{-- Override Layout Style for Exam Mode --}}
    <style>
        /* Hide default navbar/sidebar if possible or overlay them */
        .drawer-content { max-width: 100vw !important; padding: 0 !important; }
        nav, .drawer-side { display: none !important; } 
    </style>

    <div x-data="examApp()" x-init="initData()" class="min-h-screen bg-base-200 flex flex-col font-sans">
        
        {{-- HEADER --}}
        <header class="bg-base-100 shadow-sm border-b border-base-200 h-16 flex items-center justify-between px-6 z-20">
            <div class="flex items-center gap-4">
                <div class="bg-primary/10 p-2 rounded-lg text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight uppercase tracking-wide">AES SMAN 16 PKU</h1>
                    <p class="text-xs text-base-content/60">Sesi Ujian: <span class="font-mono">{{ $token }}</span></p>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <!-- Timer Display -->
                <div class="flex items-center gap-2 bg-base-200 px-4 py-2 rounded-full font-mono font-medium text-lg" :class="{'text-warning': timeWarning}" x-show="step > 0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span x-text="formatTime(elapsedTime)">00:00:00</span>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 flex overflow-hidden relative">
            
            {{-- STEP 0: WELCOME & NAME INPUT --}}
            <div x-show="step === 0" class="absolute inset-0 bg-base-200 z-30 flex items-center justify-center p-4">
                <div class="card w-full max-w-lg bg-base-100 shadow-xl border border-base-200" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
                    <div class="card-body text-center space-y-6">
                        <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold">Selamat Datang</h2>
                            <p class="text-base-content/60 mt-2">Sebelum memulai ujian, silakan isi identitas Anda dengan benar.</p>
                        </div>
                        
                        <div class="form-control w-full text-left">
                            <label class="label"><span class="label-text font-bold">Nama Lengkap Siswa</span></label>
                            <input type="text" x-model="studentName" class="input input-lg input-bordered w-full" placeholder="Ketik nama lengkap Anda..." />
                        </div>

                        <div class="alert alert-info text-left text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Ujian ini terdiri dari <strong x-text="questions.length"></strong> soal. Waktu akan dihitung setelah Anda menekan tombol mulai.</span>
                        </div>

                        <button @click="startExam()" class="btn btn-primary btn-lg w-full" :disabled="!studentName.trim()">
                            Mulai Mengerjakan
                        </button>
                    </div>
                </div>
            </div>

            {{-- EXAM INTERFACE (Split View) --}}
            <div x-show="step > 0" class="flex w-full h-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                
                {{-- LEFT: QUESTION AREA --}}
                <div class="flex-1 flex flex-col h-full bg-base-100 overflow-hidden relative">
                    
                    {{-- Progress Bar Mobile --}}
                    <div class="h-1 bg-base-200 w-full">
                        <div class="h-full bg-primary transition-all duration-300" :style="`width: ${(currentIndex + 1) / questions.length * 100}%`"></div>
                    </div>

                    {{-- Question Container --}}
                    <div class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-8" id="question-container">
                        
                        <div class="flex items-start gap-4">
                            <div class="flex flex-row items-center gap-3">
                                <span class="badge badge-lg badge-primary font-bold px-4 py-3 text-lg">No. <span x-text="currentIndex + 1"></span></span>
                                <span class="badge badge-ghost text-xs">Bobot: <span x-text="currentQuestion.bobot"></span></span>
                            </div>
                        </div>

                        {{-- Question Text --}}
                        <div class="prose prose-lg max-w-none">
                            <p class="text-xl leading-relaxed font-medium text-base-content" x-text="currentQuestion.soal"></p>
                        </div>

                        <div class="divider"></div>

                        {{-- Answer Area --}}
                        <div class="form-control flex flex-col gap-3">
                            <textarea x-model="answers[currentIndex]" class="w-full textarea textarea-bordered h-48 text-lg leading-relaxed focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all" placeholder="Tuliskan jawaban lengkap di sini..."></textarea>
                            <label class="label">
                                <span class="label-text-alt text-base-content/60" x-text="answers[currentIndex] ? 'Terisi' : 'Belum diisi'"></span>
                            </label>
                        </div>

                    </div>

                    {{-- Bottom Navigation --}}
                    <div class="bg-base-100 p-4 border-t border-base-200 flex justify-between items-center z-10 shadow-[0_-5px_15px_rgba(0,0,0,0.05)]">
                        <button class="btn btn-outline gap-2" @click="prevQuestion()" :disabled="currentIndex === 0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            Sebelumnya
                        </button>

                        <div class="flex items-center gap-2">
                            <button class="btn btn-primary gap-2" @click="nextQuestion()" x-show="currentIndex < questions.length - 1">
                                Berikutnya
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </button>

                            <button class="btn btn-success gap-2 text-white" @click="confirmFinish()" x-show="currentIndex === questions.length - 1">
                                Selesai Ujian
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </main>

        {{-- FORM HIDDEN UNTUK SUBMIT KE BACKEND --}}
        <form id="exam-form" method="POST" action="{{ route('uji.submit', $token) }}">
            @csrf
            <!-- Data will be populated dynamically by JavaScript -->
        </form>

        {{-- Modals --}}
        <dialog id="modal_confirm" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg">Konfirmasi Selesai</h3>
                <p class="py-4">Apakah Anda yakin ingin menyelesaikan ujian ini? <br> Pastikan semua jawaban sudah terisi dengan benar.</p>
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn btn-ghost">Batal</button>
                    </form>
                    <button type="button" onclick="window.submitExamForm()" class="btn btn-primary">Ya, Kumpulkan Jawaban</button>
                </div>
            </div>
        </dialog>

    </div>

    {{-- SCRIPTS --}}
    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function examApp() {
            const rawData = @json($rows);
            const questionsCount = rawData.length;
            
            return {
                step: 0, // 0 = Name Input, 1 = Exam
                studentName: '',
                currentIndex: 0,
                questions: rawData.map(row => ({
                    no: row[0] ?? '-',
                    bobot: row[1] ?? 0,
                    soal: row[2] ?? '-',
                    refrensi: row[3] ?? ''
                })),
                // Inisialisasi jawaban langsung agar sinkron sejak awal
                answers: new Array(questionsCount).fill(''),
                timerInterval: null,
                elapsedTime: 0,
                timeWarning: false,

                initData() {
                    // Store reference globally for form submission
                    window.examData = this;
                    
                    // Prevent accidental leave
                    window.addEventListener('beforeunload', (e) => {
                        if (this.step > 0) {
                            e.preventDefault();
                            e.returnValue = '';
                        }
                    });
                },

                get currentQuestion() {
                    return this.questions[this.currentIndex];
                },

                // Menghitung jumlah yang sudah dijawab berdasarkan array soal
                get answeredCount() {
                    let count = 0;
                    for(let i = 0; i < this.questions.length; i++) {
                        if (this.answers[i] && typeof this.answers[i] === 'string' && this.answers[i].trim() !== '') {
                            count++;
                        }
                    }
                    return count;
                },

                // Mencari nomor soal yang belum dijawab dengan basis indeks yang sama
                getUnansweredNumbers() {
                    let missing = [];
                    for(let i = 0; i < this.questions.length; i++) {
                        if (!this.answers[i] || typeof this.answers[i] !== 'string' || this.answers[i].trim() === '') {
                            missing.push(i + 1);
                        }
                    }
                    return missing.join(', ');
                },

                get progressPercentage() {
                    return (this.answeredCount / this.questions.length) * 100;
                },

                startExam() {
                    this.step = 1;
                    this.startTimer();
                },

                startTimer() {
                    this.timerInterval = setInterval(() => {
                        this.elapsedTime++;
                        if (this.elapsedTime > 3600) this.timeWarning = true; 
                    }, 1000);
                },

                formatTime(seconds) {
                    const h = Math.floor(seconds / 3600).toString().padStart(2, '0');
                    const m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
                    const s = (seconds % 60).toString().padStart(2, '0');
                    return `${h}:${m}:${s}`;
                },

                nextQuestion() {
                    if (this.currentIndex < this.questions.length - 1) {
                        this.currentIndex++;
                        this.scrollToTop();
                    }
                },

                prevQuestion() {
                    if (this.currentIndex > 0) {
                        this.currentIndex--;
                        this.scrollToTop();
                    }
                },

                scrollToTop() {
                    // Slight delay to allow DOM update
                    setTimeout(() => {
                        const container = document.getElementById('question-container');
                        if (container) container.scrollTo({ top: 0, behavior: 'smooth' });
                    }, 50);
                },

                confirmFinish() {
                    document.getElementById('modal_confirm').showModal();
                },

                submitExam() {
                    // Close modal first
                    const modal = document.getElementById('modal_confirm');
                    if (modal) {
                        modal.close();
                    }
                    
                    // Small delay to ensure modal is closed, then submit
                    setTimeout(() => {
                        const form = document.getElementById('exam-form');
                        if (form) {
                            form.submit();
                        }
                    }, 100);
                }
            }
        }
    </script>
    
    <script>
        // Global function to submit exam form
        window.submitExamForm = function() {
            const data = window.examData;
            if (!data) {
                alert('Error: Exam data not found');
                return;
            }
            
            // Close modal
            const modal = document.getElementById('modal_confirm');
            if (modal) modal.close();
            
            // Get form
            const form = document.getElementById('exam-form');
            if (!form) {
                alert('Error: Form not found');
                return;
            }
            
            // Clear existing inputs (except CSRF)
            const existingInputs = form.querySelectorAll('input:not([name="_token"])');
            existingInputs.forEach(input => input.remove());
            
            // Add student name
            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'nama';
            nameInput.value = data.studentName;
            form.appendChild(nameInput);
            
            // Add all questions and answers
            data.questions.forEach((q, index) => {
                // No
                const noInput = document.createElement('input');
                noInput.type = 'hidden';
                noInput.name = `soal[${index}][no]`;
                noInput.value = q.no;
                form.appendChild(noInput);
                
                // Bobot
                const bobotInput = document.createElement('input');
                bobotInput.type = 'hidden';
                bobotInput.name = `soal[${index}][bobot]`;
                bobotInput.value = q.bobot;
                form.appendChild(bobotInput);
                
                // Soal
                const soalInput = document.createElement('input');
                soalInput.type = 'hidden';
                soalInput.name = `soal[${index}][soal]`;
                soalInput.value = q.soal;
                form.appendChild(soalInput);
                
                // Refrensi
                const refrensiInput = document.createElement('input');
                refrensiInput.type = 'hidden';
                refrensiInput.name = `soal[${index}][refrensi]`;
                refrensiInput.value = q.refrensi || '';
                form.appendChild(refrensiInput);
                
                // Jawaban
                const jawabanInput = document.createElement('input');
                jawabanInput.type = 'hidden';
                jawabanInput.name = `soal[${index}][jawaban]`;
                jawabanInput.value = data.answers[index] || '';
                form.appendChild(jawabanInput);
            });
            
            // Submit form
            setTimeout(() => {
                form.submit();
            }, 100);
        };
    </script>
</x-layout>
