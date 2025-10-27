<x-app-layout>
    <div class="container" style="padding: 20px;">
        <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 20px;">List Assets</h1>

        @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
        @endif

        @if(auth()->user()->role == 'HR'|| auth()->user()->role == 'SUPER ADMIN')
        <form action="{{ route('assets.create') }}" method="GET" style="display: inline; margin-bottom: 20px;">
            <button type="submit"
                style="
                    background-color: #1D4ED8; 
                    color: white; 
                    padding: 8px 16px; 
                    border: none; 
                    border-radius: 4px; 
                    cursor: pointer; 
                    font-weight: 600;
                ">
                Add Asset
            </button>
        </form>
        @endif
        <div class="container" style="padding: 20px;">

            <!-- FORM FILTER -->
            <form action="{{ url()->current() }}" method="GET">
                @csrf
                <div style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-start;">
                    <!-- Kategori -->
                    <select name="kategori" class="select2" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="" {{ request('kategori') == '' ? 'selected' : '' }}>-- Select Category --</option>
                        @foreach($kategoriList as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                        @endforeach
                    </select>

                    <!-- Pemilik -->
                    <select name="pemilik" class="select2" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="" {{ request('pemilik') == '' ? 'selected' : '' }}>-- Select Owner --</option>
                        @foreach($pemilikList as $pemilik)
                        <option value="{{ $pemilik->id }}" {{ request('pemilik') == $pemilik->id ? 'selected' : '' }}>
                            {{ $pemilik->name }}
                        </option>
                        @endforeach
                    </select>

                    <!-- Kondisi -->
                    <select name="kondisi" class="select2" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="" {{ request('kondisi') == '' ? 'selected' : '' }}>-- Select Condition --</option>
                        @foreach($kondisis as $key => $label)
                        <option value="{{ $key }}" {{ request('kondisi') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" style="background-color: #1D4ED8; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                        Filter
                    </button>
                </div>
            </form>


            <script>
                $(document).ready(function() {

                    $('select[name="kategori"]').select2({
                        placeholder: "-- Select Category --",
                        allowClear: true,
                        width: '20%'
                    });

                    $('select[name="pemilik"]').select2({
                        placeholder: "-- Select Owner --",
                        allowClear: true,
                        width: '20%'
                    });

                    $('select[name="kondisi"]').select2({
                        placeholder: "-- Select Condition --",
                        allowClear: true,
                        width: '20%'
                    });
                });
            </script>

            <table id="assets-table" class="display" style="width: 100%; border-collapse: collapse; margin-left: 10px;">
                <thead style="background-color: #f3f4f6;">
                    <tr>
                        <th style="padding: 10px; width: 50px; text-align: center;">No</th>
                        <th style="padding: 10px; text-align: left;">Name</th>
                        <th style="padding: 10px; text-align: left;">Category</th>
                        <th style="padding: 10px; text-align: left;">Location</th>
                        <th style="padding: 10px; text-align: center;">Condition</th>
                        <th style="padding: 10px; text-align: center;">Owner</th>
                        <th style="padding: 10px; text-align: center;">Image</th>
                        @if(auth()->user()->role == 'HR' || auth()->user()->role == 'SUPER ADMIN')
                        <th style="padding: 10px; text-align: center; min-width: 120px;">Action</th>
                        @endif

                        <a href="{{ route('assets.exportPdf', request()->query()) }}"
                            style="background-color: #f62b10ff; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px;">
                            Export PDF
                        </a>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assets as $index => $asset)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 8px; text-align: center;">{{ $index + 1 }}</td>
                        <td style="padding: 8px; text-align: left;">{{ $asset->nama }}</td>
                        <td style="padding: 8px; text-align: left;">{{ $asset->kategori->nama_kategori ?? 'Tidak ada kategori' }}</td>
                        <td style="padding: 8px; text-align: left;">{{ $asset->lokasi }}</td>
                        <td style="padding: 8px; text-align: center;">{{ ucfirst($asset->kondisi) }}</td>
                        <td style="padding: 8px; text-align: center;">{{ $asset->pemilikUser->name ?? 'Tidak ada pemilik' }}</td>
                        <td style="padding: 8px; text-align: center;">
                            @if($asset->foto)
                            <img src="{{ asset('storage/' . $asset->foto) }}" alt="foto" width="80" style="border-radius: 5px;">
                            @else
                            No yet image
                            @endif
                        </td>
                        @if(auth()->user()->role == 'HR'|| auth()->user()->role == 'SUPER ADMIN')
                        <td style="padding: 8px; text-align: center;">
                            <a href="{{ route('assets.edit', $asset) }}" style="margin-right: 10px; color: #2563EB; font-weight: 600;">Edit</a>
                            <form action="{{ route('assets.destroy', $asset) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')" type="submit"
                                    style="background:none; border:none; color: red; cursor:pointer; font-weight: 600;">
                                    Delete
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div style="margin-top: 20px;">
                {{ $assets->withQueryString()->links() }}
            </div>
        </div>

        <script>
            $(document).ready(function() {
                $('#assets-table').DataTable({
                    responsive: true,
                    autoWidth: false,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        paginate: {
                            previous: "Sebelumnya",
                            next: "Berikutnya"
                        }
                    },

                    paging: false,
                    info: false,
                    searching: false,
                });
            });
        </script>
</x-app-layout>