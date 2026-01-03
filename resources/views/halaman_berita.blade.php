<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-2xl font-bold mb-4">Form Kelola Berita Desa</h2>

                <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block">Judul Berita</label>
                        <input type="text" name="judul" class="w-full rounded border-gray-300" required>
                    </div>

                    <div class="mb-4">
                        <label class="block">Isi Berita</label>
                        <textarea name="isi" rows="5" class="w-full rounded border-gray-300" required></textarea>
                    </div>

                    <div class="mb-4 text-red-600 font-bold">
                        <label class="block text-black font-normal">Upload Foto (Syarat Tugas)</label>
                        <input type="file" name="gambar" class="block w-full" required>
                    </div>

                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold shadow">
                        SIMPAN BERITA
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>