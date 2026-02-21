<x-layout title="Pengaturan Akun">
    <x-sidebar title="Pengaturan Akun">
        <div class="max-w-4xl mx-auto p-6 lg:p-10">
            
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-base-content">Pengaturan Akun</h1>
                <p class="text-base-content/60 mt-1">Kelola informasi profil dan keamanan akun Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Info Column --}}
                <div class="space-y-4">
                    <div class="bg-base-100 p-6 rounded-2xl border border-base-200 shadow-sm text-center">
                        <div class="w-24 h-24 bg-indigo-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-3xl font-bold shadow-lg shadow-indigo-200">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <h3 class="font-bold text-lg">{{ $user->name }}</h3>
                        <p class="text-sm text-base-content/50 uppercase tracking-widest font-semibold mt-1">{{ $user->role }}</p>
                    </div>

                    <div class="alert alert-info text-sm rounded-2xl border-none bg-indigo-50 text-indigo-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Biarkan field password kosong jika tidak ingin mengubahnya.</span>
                    </div>
                </div>

                {{-- Form Column --}}
                <div class="md:col-span-2">
                    <div class="bg-base-100 p-8 rounded-2xl border border-base-200 shadow-sm">
                        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                            @csrf

                            {{-- Name --}}
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-semibold">Nama Lengkap</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input input-bordered w-full focus:input-primary transition-all rounded-xl" required />
                                @error('name')<p class="text-error text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Email --}}
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-semibold">Alamat Email</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered w-full focus:input-primary transition-all rounded-xl" required />
                                @error('email')<p class="text-error text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div class="divider">Keamanan</div>

                            {{-- New Password --}}
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-semibold">Password Baru</span></label>
                                <input type="password" name="password" class="input input-bordered w-full focus:input-primary transition-all rounded-xl" placeholder="••••••••" />
                                @error('password')<p class="text-error text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="form-control w-full">
                                <label class="label"><span class="label-text font-semibold">Konfirmasi Password Baru</span></label>
                                <input type="password" name="password_confirmation" class="input input-bordered w-full focus:input-primary transition-all rounded-xl" placeholder="••••••••" />
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="btn btn-primary w-full md:w-auto px-8 rounded-xl shadow-lg shadow-indigo-100">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-sidebar>
</x-layout>
