<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md mt-8">
        <h1 class="text-3xl font-bold mb-6">{{ isset($asset) ? 'Edit Asset' : 'Tambah Asset' }}</h1>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form
            action="{{ isset($asset) ? route('assets.update', $asset) : route('assets.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @if(isset($asset))
            @method('PUT')
            @endif

            <div>
                <label for="nama" class="block mb-2 font-semibold text-gray-700">Nama Asset</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $asset->nama ?? '') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Masukkan nama asset">
            </div>

            <!-- kategori -->
            <div>
                <label for="kategori_id" class="block mb-2 font-semibold text-gray-700">Kategori</label>
                <select name="kategori_id" id="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option> {{-- <- Tambahkan baris ini --}}
                    @foreach ($kategoriList as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                    @endforeach
                </select>

                @error('kategori_id')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                @enderror
            </div>
            <!-- Search -->
            <script>
                $(document).ready(function() {
                    $('#kategori_id').select2({
                        placeholder: "-- Pilih Kategori --",
                        allowClear: true,
                        width: '100%'
                    });
                });
            </script>


            <div>
                <label for="lokasi" class="block mb-2 font-semibold text-gray-700">Lokasi</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="{{ old('lokasi', $asset->lokasi ?? '') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Masukkan lokasi asset">
            </div>

            <div style="display: flex; flex-direction: column; max-width: 300px;">
                <label for="pemilik_id" style="margin-bottom: 5px; font-weight: 600;">Pemilik:</label>
                <select
                    name="pemilik_id" <!-- Ganti "pemilik" menjadi "pemilik_id" sesuai dengan nama kolom di database -->
                    id="pemilik_id"
                    required
                    style="padding: 8px; font-size: 1rem; width: 100%; border: 1px solid #D1D5DB; border-radius: 0.375rem; outline: none; box-sizing: border-box;">
                    <option value="">-- Pilih Pemilik --</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('pemilik_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>

                @if ($errors->has('pemilik_id')) <!-- Ganti "pemilik" menjadi "pemilik_id" -->
                <span class="text-danger" style="margin-top: 5px;">{{ $errors->first('pemilik_id') }}</span>
                @endif
            </div>

            <script>
                $(document).ready(function() {
                    $('#pemilik').select2({
                        placeholder: "-- Pilih Pemilik --",
                        allowClear: true,
                        width: '100%'
                    });
                });
            </script>

            <div>
                <label for="kondisi" class="block mb-2 font-semibold text-gray-700">Kondisi</label>
                <select
                    name="kondisi"
                    id="kondisi"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">-- Pilih Kondisi --</option>
                    @php
                    $kondisis = \App\Models\Asset::$kondisis;
                    $selectedKondisi = old('kondisi', $asset->kondisi ?? '');
                    @endphp
                    @foreach($kondisis as $kondisi)
                    <option value="{{ $kondisi }}" {{ $selectedKondisi == $kondisi ? 'selected' : '' }}>{{ $kondisi }}</option>
                    @endforeach
                </select>

                @error('kondisi')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                @enderror
            </div>


            <script>
                $(document).ready(function() {
                    $('#kondisi').select2({
                        placeholder: "-- Pilih Kondisi --",
                        allowClear: true,
                        width: '100%'
                    });
                });
            </script>



            <div>
                <label for="foto" class="block mb-2 font-semibold text-gray-700">Foto</label>

                @if(isset($asset) && $asset->foto)
                <img src="{{ asset('storage/' . $asset->foto) }}" alt="Foto Asset" class="mb-4 w-48 rounded shadow-md">
                @endif

                <input
                    type="file"
                    id="foto"
                    name="foto"
                    accept="image/*"
                    class="block w-full text-gray-700">
                <small class="text-gray-500">
                    {{ isset($asset) ? 'Kosongkan jika tidak ingin mengganti foto' : 'Upload foto asset' }}
                </small>
            </div>

            <div class="flex space-x-4">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded font-semibold hover:bg-blue-700 transition">
                    {{ isset($asset) ? 'Update' : 'Simpan' }}
                </button>

                <a href="{{ route('assets.index') }}"
                    class="inline-block px-6 py-2 border border-gray-400 rounded text-gray-700 hover:bg-gray-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>