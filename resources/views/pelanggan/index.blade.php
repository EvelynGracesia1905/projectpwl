<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Daftar Pelanggan</h3>
                    <a href="{{ route('pelanggans.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Tambah Pelanggan</a>
                </div>

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Telepon</th>
                            <th class="border p-2">Alamat</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelanggans as $p)
                        <tr>
                            <td class="border p-2">{{ $p->nama_pelanggan }}</td>
                            <td class="border p-2">{{ $p->email }}</td>
                            <td class="border p-2">{{ $p->nomor_telepon }}</td>
                            <td class="border p-2">{{ $p->alamat }}</td>
                            <td class="border p-2 text-center">
                                <a href="{{ route('pelanggans.edit', $p->id) }}" class="text-yellow-600
                                ">Edit</a> |
                                <form action="{{ route('pelanggans.destroy', $p->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>