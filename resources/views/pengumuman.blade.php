<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow border">
                
                <h2 class="text-2xl font-bold mb-4 text-primary">Kelola Pengumuman Desa (Fitur Bonus)</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Form Input Tambah Baru --}}
                <form action="{{ route('pengumuman.store') }}" method="POST" class="mb-8">
                    @csrf
                    <div class="mb-3">
                        <label class="fw-bold">Judul Pengumuman</label>
                        <input type="text" name="judul" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Isi Pengumuman</label>
                        <textarea name="isi" class="w-full border-gray-300 rounded" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Terbitkan</button>
                </form>

                <hr class="my-6">

                {{-- Tabel Data --}}
                <div class="overflow-x-auto">
                    <table class="w-full mt-4 border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2 text-left">Tanggal</th>
                                <th class="border p-2 text-left">Judul</th>
                                <th class="border p-2 text-left">Isi</th>
                                <th class="border p-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
@foreach($pengumuman as $p)
<tr>
    <td class="border p-2">{{ $p->tanggal }}</td>
    <td class="border p-2 font-bold">{{ $p->judul }}</td>
    <td class="border p-2">{{ Str::limit($p->isi, 50) }}</td>
    
    <td class="border p-2 text-center">
        <div class="flex justify-center gap-2">
            <a href="{{ url('/pengumuman/edit/'.$p->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                Edit
            </a>

            <a href="{{ url('/pengumuman/delete/'.$p->id) }}" 
               class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700"
               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                Hapus
            </a>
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
</x-app-layout>