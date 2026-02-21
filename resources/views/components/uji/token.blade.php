<x-layout title="Masukkan Token">
    <div class="max-w-md mx-auto mt-20">
        <form method="POST" action="{{ route('uji.cek') }}" class="space-y-4">
            @csrf

            <input type="text" name="token"
                class="input input-bordered w-full uppercase"
                placeholder="MASUKKAN TOKEN"
                required>

            <button class="btn btn-primary w-full">
                Mulai Ujian
            </button>

            @session('error')
                <div class="alert alert-error mt-4">{{ $value }}</div>
            @endsession
        </form>
    </div>
</x-layout>
