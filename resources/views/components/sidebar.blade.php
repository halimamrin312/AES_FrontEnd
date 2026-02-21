<div class="drawer lg:drawer-open">
    <input id="my-drawer-4" type="checkbox" class="drawer-toggle" />
    <div class="drawer-content flex flex-col min-h-screen">
        <!-- Navbar -->
        <nav class="navbar w-full bg-base-100/80 backdrop-blur-md sticky top-0 z-30 border-b border-base-200">
            <div class="flex-none lg:hidden">
                <label for="my-drawer-4" aria-label="open sidebar" class="btn btn-square btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </label>
            </div>
            <div class="flex-1 px-4">
                <h1 class="text-lg font-bold text-base-content/80">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex-none gap-2">
                 <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-9 rounded-full bg-indigo-500 text-white flex items-center justify-center">
                            <span class="text-sm font-bold">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</span>
                        </div>
                    </div>
                    <ul tabindex="0" class="mt-3 z-[1] p-2 shadow menu menu-sm dropdown-content bg-base-100 rounded-box w-52">
                        <li class="menu-title px-4 py-2 opacity-50">Hai, {{ auth()->user()->name ?? 'User' }}</li>
                        <li><a href="{{ route('profile') }}" class="py-2 active:bg-indigo-600">Pengaturan Akun</a></li>
                        <div class="divider my-1"></div>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-error w-full text-left py-2">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Page content here -->
        <main class="flex-1 bg-base-200/50 p-4 lg:p-6 overflow-x-hidden">
             <div class="w-full max-w-7xl mx-auto">
                 {{--ALERT COMPONEN--}}
                 <x-alert />
                 {{-- --}}
                 {{ $slot }}
             </div>
        </main>
    </div>

    <div class="drawer-side z-40">
        <label for="my-drawer-4" aria-label="close sidebar" class="drawer-overlay"></label>
        <div class="flex min-h-full flex-col w-72 bg-base-100 border-r border-base-200 text-base-content">
            <!-- Sidebar Header -->
            <div class="h-16 flex items-center px-6 border-b border-base-200 bg-base-100/50 backdrop-blur sticky top-0 z-10">
                <div class="flex items-center gap-2 font-bold text-xl text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="text-lg">AES SMAN 16 PKU</span>
                </div>
            </div>

            <!-- Sidebar content here -->
            <ul class="menu p-4 w-full text-base-content/70 gap-1.5">
                {{-- ITEM --}}
                <x-item />
                {{-- ITEM --}}
            </ul>
            
            <div class="mt-auto px-4 pt-4 border-t border-base-200">
                {{-- Toggle Mode Ujian --}}
                @php
                    $isExamActive = \Illuminate\Support\Facades\Cache::get('exam_mode_active', false);
                @endphp
                <div class="bg-base-200/50 p-3 rounded-xl mb-4 border border-base-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase opacity-60">Status Ujian</span>
                        <span class="badge badge-xs {{ $isExamActive ? 'badge-success' : 'badge-error' }} animate-pulse"></span>
                    </div>
                    <form action="{{ route('system.toggle-exam') }}" method="POST">
                        @csrf
                        <input type="hidden" name="active" value="{{ $isExamActive ? '0' : '1' }}">
                        <button type="submit" class="btn btn-sm w-full {{ $isExamActive ? 'btn-error btn-outline' : 'btn-primary' }}">
                            {{ $isExamActive ? 'Matikan Sesi' : 'Aktifkan Sesi' }}
                        </button>
                    </form>
                </div>
                
                 <div class="flex items-center gap-3 p-2 rounded-lg bg-base-200/50">
                    <div class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold text-xs">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                     <div class="text-xs overflow-hidden">
                         <p class="font-medium truncate">{{ auth()->user()->name ?? 'Guest' }}</p>
                         <p class="text-base-content/50 truncate">{{ auth()->user()->email ?? '' }}</p>
                         <span class="badge badge-xs badge-primary mt-1 capitalize">{{ auth()->user()->role ?? 'Visitor' }}</span>
                     </div>
                 </div>
            </div>
        </div>
    </div>
</div>