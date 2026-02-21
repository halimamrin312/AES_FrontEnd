<x-layout title="Akses Ujian">
    <div class="min-h-screen flex items-center justify-center bg-base-200/50 relative overflow-hidden">
        
        {{-- Background Decoration --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary/20 rounded-full blur-3xl"></div>
            <div class="absolute top-40 -left-20 w-60 h-60 bg-secondary/20 rounded-full blur-3xl"></div>
        </div>

        {{-- User Header --}}
        <div class="absolute top-4 right-4 flex items-center gap-4 z-20">
            <div class="text-right hidden sm:block">
                <p class="font-bold text-sm">{{ auth()->user()->name ?? 'Guest' }}</p>
                <p class="text-xs text-base-content/60">{{ auth()->user()->email ?? '' }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-ghost text-error" title="Keluar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>

        <div class="card w-full max-w-lg bg-base-100 shadow-2xl border border-base-200">
            <div class="card-body p-8 text-center">
                
                {{-- Icon / Illustration --}}
                <div class="mx-auto bg-gradient-to-tr from-primary to-primary-focus w-20 h-20 rounded-2xl flex items-center justify-center shadow-lg mb-6 text-white rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>

                <h1 class="text-3xl font-bold mb-2 tracking-tight">AES SMAN 16 PKU</h1>
                <p class="text-base-content/60 mb-8">Automated Essay Scoring System</p>

                <form method="POST" action="{{ route('uji.cek') }}" class="space-y-6">
                    @csrf

                    <div class="form-control">
                        <input type="text" name="token"
                            class="input input-lg input-bordered w-full text-center font-mono text-2xl tracking-[0.5em] uppercase focus:tracking-[0.7em] transition-all placeholder:tracking-normal placeholder:text-base placeholder:font-sans"
                            placeholder="Masukan Token"
                            required
                            autocomplete="off">
                    </div>

                    <button class="btn btn-primary btn-lg w-full gap-2 group">
                        Mulai Ujian
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </button>

                    @session('error')
                        <div class="alert alert-error text-sm py-2 rounded-lg mt-4 animate-shake">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span>{{ $value }}</span>
                        </div>
                    @endsession
                </form>

                <div class="divider my-6"></div>
                <p class="text-xs text-base-content/40">Pastikan koneksi internet lancar sebelum memulai.</p>
            </div>
        </div>
    </div>
</x-layout>
