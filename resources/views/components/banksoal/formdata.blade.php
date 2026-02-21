@props(['data'])

<form id="form-soal" action="{{ route('banksoal.csvstore') }}" method="POST" class="w-full max-w-4xl mx-auto">
    @csrf

    <div class="flex flex-col gap-6">

        {{-- Section Header Input --}}
        <div class="bg-base-200/50 p-6 rounded-xl border border-base-200">
            <h4 class="font-bold text-base mb-4">Informasi Paket Soal</h4>
            <div class="form-control w-full">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="label">
                            <span class="label-text font-medium text-xs opacity-70">Pilih Mata Pelajaran</span>
                        </label>
                        <select name="jenissoal" required class="select select-bordered w-full">
                            <option disabled selected value="">-- Pilih Mata Pelajaran --</option>
                            @forelse ($data as $item)
                                <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                            @empty
                                <option disabled>Koneksi Data Refrensi Terputus</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="label">
                            <span class="label-text font-medium text-xs opacity-70">Sub-nama Mapel (Opsional)</span>
                        </label>
                        <input type="text" name="sub_nama" placeholder="Contoh: UTS_Semester_1" class="input input-bordered w-full" maxlength="50">
                    </div>
                </div>
                <label class="label">
                    <span class="label-text-alt text-base-content/60">Format nama file: <span class="badge badge-ghost badge-xs font-mono">{MataPelajaran}_{SubNama}</span></span>
                </label>
            </div>
            
            {{-- Mode Input Selection --}}
            <div class="form-control w-full mt-2">
                <label class="label">
                    <span class="label-text font-medium">Mode Input</span>
                </label>
                <div class="flex flex-col sm:flex-row gap-4">
                    <label class="cursor-pointer border p-3 rounded-lg flex items-center gap-3 hover:bg-base-200 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5 ring-1 ring-base-200 has-[:checked]:ring-primary">
                        <input type="radio" name="input_mode" value="simple" class="radio radio-primary radio-sm" checked />
                        <span class="label-text font-medium">Hanya Soal</span>
                    </label>
                    <label class="cursor-pointer border p-3 rounded-lg flex items-center gap-3 hover:bg-base-200 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5 ring-1 ring-base-200 has-[:checked]:ring-primary">
                        <input type="radio" name="input_mode" value="with_ref" class="radio radio-primary radio-sm" />
                        <span class="label-text font-medium">Soal + Referensi (Wajib)</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Wrapper Soal --}}
        <div id="soal-wrapper" class="space-y-4">
            
            {{-- Soal Item Template (Akan diclone oleh JS) --}}
            <div class="soal-item card bg-base-100 border border-base-300 shadow-sm transition-all hover:shadow-md group">
                <div class="card-body p-6 gap-4">
                    
                    {{-- Header Item: Nomor & Tombol Hapus --}}
                    <div class="flex justify-between items-center border-b border-base-200 pb-3 mb-1">
                        <div class="flex items-center gap-2 cursor-move handle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-base-content/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                            <span class="font-bold text-lg text-primary heading-nomor">Butir Soal #1</span>
                        </div>
                        <button type="button" class="btn btn-square btn-ghost btn-sm text-error opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity remove-soal" title="Hapus Soal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>

                    <div class="flex flex-col md:flex-row gap-6">
                        {{-- Kolom Kiri: Input Soal --}}
                        <div class="flex-1 space-y-4">
                            <div class="form-control">
                                <label class="label py-0 mb-1">
                                    <span class="label-text font-medium">Pertanyaan</span>
                                </label>
                                <textarea name="soal[]" class="textarea textarea-bordered h-24 text-base leading-relaxed" placeholder="Tuliskan pertanyaan di sini..." required></textarea>
                            </div>
                            
                            <div class="form-control ref-container hidden">
                                <label class="label py-0 mb-1">
                                    <span class="label-text font-medium flex items-center gap-2">
                                        Referensi / Sumber
                                        <span class="badge badge-warning badge-sm font-normal text-xs badge-ref-label">Wajib</span>
                                    </span>
                                </label>
                                <textarea name="refrensi[]" class="textarea textarea-bordered h-16 text-sm" placeholder="Contoh: Buku Paket Hal. 45, atau Link Website"></textarea>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Bobot --}}
                        <div class="w-full md:w-48 bg-base-200/50 rounded-lg p-4 h-fit border border-base-200">
                             <div class="form-control">
                                <label class="label py-0 mb-1">
                                    <span class="label-text font-bold">Bobot Nilai</span>
                                </label>
                                <div class="join">
                                    <input name="bobot[]" type="number" min="0" max="100" step="1" class="input input-bordered w-full join-item font-mono text-lg text-center" placeholder="0" required>
                                    <div class="join-item btn btn-active cursor-default">%</div>
                                </div>
                                <label class="label">
                                    <span class="label-text-alt text-base-content/60">Dari total 100</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Footer Sticky Actions --}}
        <div class="sticky bottom-6 z-20 bg-base-100/80 backdrop-blur-md p-4 rounded-xl border border-base-300 shadow-lg flex flex-col sm:flex-row justify-between items-center gap-4 mt-8">
            
            <div class="flex items-center gap-4">
                <button type="button" id="add-soal" class="btn btn-outline btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Tambah Butir Soal
                </button>
            </div>

            <div class="flex items-center gap-6">
                 <div class="text-right">
                    <p class="text-xs text-base-content/60 uppercase tracking-wider font-semibold">Total Bobot</p>
                    <div class="flex items-baseline justify-end gap-1">
                        <span id="total-bobot" class="text-2xl font-bold font-mono">0</span>
                        <span class="text-base-content/50 font-medium">/ 100</span>
                    </div>
                </div>
                
                <div class="h-10 w-px bg-base-300 mx-2"></div>

                <div class="flex gap-2">
                    <button class="btn btn-success min-w-[120px]" type="submit" disabled id="btn-submit">
                        <span class="loading loading-spinner loading-sm hidden"></span>
                        SIMPAN PAKET
                    </button>
                </div>
            </div>
        </div>
        
        <p id="bobot-warning" class="text-error text-center text-sm font-medium hidden animate-pulse">
            ⚠ Peringatan: Total bobot harus persis 100 untuk menyimpan.
        </p>

    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('soal-wrapper');
        const addBtn = document.getElementById('add-soal');
        const form = document.getElementById('form-soal');
        const submitBtn = document.getElementById('btn-submit');
        const totalBobotEl = document.getElementById('total-bobot');
        const warningEl = document.getElementById('bobot-warning');

        // Template item pertama (sebagai master clone)
        // Kita tidak menghapus item pertama dari DOM agar form selalu punya minimal 1 soal
        // Tapi kita akan clone strukturnya.
        
        function updateNomorUrut() {
            wrapper.querySelectorAll('.soal-item').forEach((item, index) => {
                const head = item.querySelector('.heading-nomor');
                if(head) head.textContent = `Butir Soal #${index + 1}`;
                
                // Button hapus disable jika cuma 1 item
                const btnRemove = item.querySelector('.remove-soal');
                if(btnRemove) {
                    if (wrapper.querySelectorAll('.soal-item').length === 1) {
                         btnRemove.classList.add('hidden');
                    } else {
                         btnRemove.classList.remove('hidden');
                    }
                }
            });
        }

        function hitungTotal() {
            let total = 0;
            const inputs = form.querySelectorAll('input[name="bobot[]"]');
            inputs.forEach(inp => {
                total += parseInt(inp.value) || 0;
            });

            totalBobotEl.textContent = total;
            
            // Validasi & Update Warna Text
            if(total === 100) {
                totalBobotEl.classList.remove('text-error', 'text-warning');
                totalBobotEl.classList.add('text-success');
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-disabled');
                warningEl.classList.add('hidden');
            } else if (total > 100) {
                totalBobotEl.classList.add('text-error');
                totalBobotEl.classList.remove('text-success', 'text-warning');
                submitBtn.disabled = true;
                warningEl.textContent = `⚠ Kelebihan bobot! Total saat ini ${total} (Harus 100)`;
                warningEl.classList.remove('hidden');
            } else {
                totalBobotEl.classList.add('text-warning');
                totalBobotEl.classList.remove('text-success', 'text-error');
                 submitBtn.disabled = true;
                warningEl.textContent = `⚠ Kurang bobot. Total saat ini ${total} (Target 100)`;
                warningEl.classList.remove('hidden');
            }
        }

        function attachEvents(item) {
            // Event Bobot Change
            const bobotInput = item.querySelector('input[name="bobot[]"]');
            if(bobotInput) {
                bobotInput.addEventListener('input', hitungTotal);
            }

            // Event Remove
            const removeBtn = item.querySelector('.remove-soal');
            if(removeBtn) {
                removeBtn.addEventListener('click', () => {
                    if (wrapper.querySelectorAll('.soal-item').length > 1) {
                        item.remove(); // Hapus elemen, bukan cuma visibilitas
                        updateNomorUrut();
                        hitungTotal();
                    }
                });
            }
        }

        const inputModes = document.querySelectorAll('input[name="input_mode"]');

        function updateModeUI() {
            const selectedMode = document.querySelector('input[name="input_mode"]:checked').value;
            const refContainers = wrapper.querySelectorAll('.ref-container');
            
            refContainers.forEach(container => {
                const textarea = container.querySelector('textarea');
                
                if (selectedMode === 'simple') {
                    container.classList.add('hidden');
                    if(textarea) {
                        textarea.required = false;
                        textarea.value = ''; // Reset value to avoid sending hidden data
                    }
                } else {
                    container.classList.remove('hidden');
                    if(textarea) {
                        textarea.required = true;
                    }
                }
            });
        }

        // Init Events untuk item pertama yang sudah ada di HTML
        const firstItem = wrapper.querySelector('.soal-item');
        if(firstItem) attachEvents(firstItem);

        // Event Listener Mode Change
        inputModes.forEach(radio => {
            radio.addEventListener('change', updateModeUI);
        });

        // Add New Logic
        addBtn.addEventListener('click', () => {
             // Clone item pertama
             const clone = firstItem.cloneNode(true);
             
             // Reset Values
             clone.querySelector('textarea[name="soal[]"]').value = '';
             clone.querySelector('textarea[name="refrensi[]"]').value = ''; // Reset value
             clone.querySelector('input[name="bobot[]"]').value = '';
             
             wrapper.appendChild(clone);
             attachEvents(clone);
             updateNomorUrut();
             hitungTotal();
             updateModeUI(); // Apply logic mode ke item baru
             
             // Fokus ke textarea soal baru
             clone.querySelector('textarea[name="soal[]"]').focus();
             
             // Scroll ke item baru smooth
             clone.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        // Run Init
        updateNomorUrut();
        hitungTotal();
        updateModeUI(); // Run initial mode check
        
        // Prevent submit kalau invalid (double check)
        form.addEventListener('submit', (e) => {
            if(submitBtn.disabled) {
                e.preventDefault();
                alert('Pastikan total bobot pas 100!');
            } else {
                // Show loading state
                submitBtn.querySelector('.loading').classList.remove('hidden');
            }
        });
    });
</script>