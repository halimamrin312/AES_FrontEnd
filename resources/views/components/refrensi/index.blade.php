<x-layout title={{$terima_title}}>
    <x-sidebar title={{$terima_title}}>
        
        <form action="{{ route('refrensi.store') }}" method="POST" enctype="multipart/form-data"
            class="mx-auto">
            @csrf

            <fieldset class="fieldset">
                <legend class="fieldset-legend">
                    Upload File Refrensi
                    <label class="label text-error"> * Max size 10MB | PDF</label>
                </legend>

                <input type="file" name="file" class="file-input w-full" required />

                <select name="jenisrefrensi" class="select w-full" required>
                    <option disabled {{ old('jenisrefrensi') ? '' : 'selected' }}>
                        Pilih Jenis Refrensi
                    </option>
                    @foreach ($data as $item)
                    <option value="{{ $item['name'] }}" {{ old('jenisrefrensi')==$item['name'] ? 'selected' : '' }}>
                        {{ $item['name'] }}
                    </option>
                    @endforeach
                </select>
            </fieldset>

            <button type="submit" class="btn mt-4 w-full">
                Upload
            </button>
        </form>

        {{-- --}}
    </x-sidebar>
</x-layout>