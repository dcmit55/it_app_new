<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Maintenance Submission List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Tombol Add Pengajuan -->
                    <div class="mb-4 text-right">
                        <a href="{{ route('maintenance.create') }}" class="inline-block px-6 py-2 text-white bg-green-600 hover:bg-green-700 rounded-md">
                            Add Submission
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto text-sm text-gray-800 border-separate border-spacing-0">
                            <thead class="bg-gray-100 text-left text-gray-600">
                                <tr>
                                    <th class="px-6 py-3 font-medium border-b">No</th>
                                    <th class="px-6 py-3 font-medium border-b">User</th>
                                    <th class="px-6 py-3 font-medium border-b">Category</th>
                                    <th class="px-6 py-3 font-medium border-b">Description</th>
                                    <th class="px-6 py-3 font-medium border-b">Date Submission</th>
                                    <th class="px-6 py-3 font-medium border-b">Status</th>
                                    <th class="px-6 py-3 font-medium border-b text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenanceRequests as $request)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4">{{ $request->user->name ?? 'Tidak ada pemilik' }}</td>
                                    <td class="px-6 py-4">{{ $request->kategori->nama_kategori ?? 'Tidak ada kategori' }}</td>
                                    <td class="px-6 py-4">{{ $request->description }}</td>
                                    <td class="px-6 py-4">{{ $request->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="px-6 py-4 capitalize">
                                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                                @if($request->status == 'pending') bg-yellow-200 text-yellow-800
                                                @elseif($request->status == 'progress') bg-blue-200 text-blue-800
                                                @elseif($request->status == 'done') bg-green-200 text-green-800
                                                @endif">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex space-x-2 justify-center">
                                            <!-- Tombol Edit hanya jika pengguna adalah super admin atau pemilik data -->
                                            @if(auth()->user()->role == 'SUPER ADMIN' || auth()->user()->id == $request->user_id)
                                            <a href="{{ route('maintenance.edit', $request) }}" class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                                Edit
                                            </a>
                                            @endif

                                            <!-- Dropdown untuk memilih status, hanya untuk Super Admin -->
                                            @if(auth()->user()->role == 'SUPER ADMIN')
                                            <form action="{{ route('maintenance.updateStatus', $request) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="px-4 py-2 text-white bg-indigo-600 hover:bg-indigo-700 rounded-md" onchange="this.form.submit()">
                                                    <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="progress" {{ $request->status == 'progress' ? 'selected' : '' }}>Progress</option>
                                                    <option value="done" {{ $request->status == 'done' ? 'selected' : '' }}>Done</option>
                                                </select>
                                            </form>
                                            @endif

                                            <!-- Tombol Hapus hanya untuk Super Admin atau pemilik data -->
                                            @if(auth()->user()->role == 'SUPER ADMIN' || auth()->user()->id == $request->user_id)
                                            <form action="{{ route('maintenance.destroy', $request) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 text-white bg-red-600 hover:bg-red-700 rounded-md" onclick="return confirm('Yakin hapus pengajuan ini?')">
                                                    Delete
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>