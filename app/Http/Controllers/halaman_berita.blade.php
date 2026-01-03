<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-2xl font-bold mb-4">Kelola Berita Desa</h2>

                {{-- Form untuk memenuhi poin 2 tugas: Input Data Berita & Gambar --}}
                <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label>Judul Berita</label>
                        <input type="text" name="judul" class="w-full rounded border-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label>Isi Berita</label>
                        <textarea name="isi" class="w-full rounded border-gray-300" rows="5" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label>Foto Berita (Wajib Gambar)</label>
                        <input type="file" name="gambar" class="block w-full text-sm" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                        Terbitkan Berita
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>