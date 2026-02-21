<x-layout title="Masuk Akun">
    <div class="min-h-screen flex items-center justify-center bg-base-200/50 relative overflow-hidden">
        
        {{-- Background Decoration --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute top-[-20%] right-[-10%] w-[600px] h-[600px] bg-primary/20 rounded-full blur-3xl opacity-50"></div>
            <div class="absolute bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-secondary/20 rounded-full blur-3xl opacity-50"></div>
        </div>

        <div class="card w-full max-w-md bg-base-100 shadow-2xl border border-base-200">
            <div class="card-body p-8">
                
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-accent">AES SMAN 16 PKU</h1>
                    <p class="text-base-content/60 mt-2">Automated Essay Scoring System</p>
                </div>

                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Email</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="input input-bordered w-full focus:input-primary transition-all @error('email') input-error @enderror" 
                               placeholder="nama@email.com" required autofocus />
                        @error('email')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Password</span>
                        </label>
                        <input type="password" name="password" 
                               class="input input-bordered w-full focus:input-primary transition-all" 
                               placeholder="••••••••" required />
                    </div>

                    <div class="form-control mt-6">
                        <button type="submit" class="btn btn-primary w-full shadow-lg shadow-primary/20">
                            Masuk Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
