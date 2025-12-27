<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Desa NamaDesa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold text-gray-900">Profil Desa NamaDesa</h1>
                    <p class="text-gray-600 mt-2">Mengenal lebih dekat sejarah, visi, dan tata pamong desa kami.</p>
                    <div class="mt-4 mx-auto w-24 h-1 bg-blue-600"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-2 space-y-8">
                        <section>
                            <h3 class="text-xl font-semibold text-blue-700 mb-3 border-b pb-2">Sejarah Desa</h3>
                            <p class="text-gray-700 leading-relaxed">
                                Desa NamaDesa didirikan pada tahun XXXX oleh... (Tuliskan ringkasan sejarah desa Anda di sini). 
                                Sejak dahulu, desa ini dikenal dengan semangat gotong royong dan kekayaan sumber daya alamnya.
                            </p>
                        </section>

                        <section>
                            <h3 class="text-xl font-semibold text-blue-700 mb-3 border-b pb-2">Visi & Misi</h3>
                            <div class="bg-blue-50 p-4 border-l-4 border-blue-600 mb-4">
                                <h4 class="font-bold text-gray-800">Visi:</h4>
                                <p class="italic text-gray-700">"Terwujudnya Desa NamaDesa yang Mandiri, Sejahtera, dan Berakhlak Mulia."</p>
                            </div>
                            
                            <h4 class="font-bold text-gray-800 mb-2">Misi:</h4>
                            <ul class="list-decimal list-inside space-y-2 text-gray-700">
                                <li>Meningkatkan kualitas pelayanan publik berbasis teknologi.</li>
                                <li>Memberdayakan ekonomi kerakyatan melalui UMKM desa.</li>
                                <li>Pembangunan infrastruktur desa yang merata dan berkelanjutan.</li>
                            </ul>
                        </section>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-blue-600 text-white p-5 rounded-lg shadow-md">
                            <h3 class="text-lg font-bold mb-4">Info Singkat</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between border-b border-blue-500 pb-1">
                                    <span>Luas Wilayah</span>
                                    <span class="font-semibold">150 Ha</span>
                                </div>
                                <div class="flex justify-between border-b border-blue-500 pb-1">
                                    <span>Populasi</span>
                                    <span class="font-semibold">2.500 Jiwa</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Kecamatan</span>
                                    <span class="font-semibold">NamaKecamatan</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-200 text-center shadow-sm">
                            <h3 class="font-bold text-gray-800 mb-4">Kepala Desa</h3>
                            <img src="https://via.placeholder.com/150" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover border-4 border-white shadow-md" alt="Foto Kades">
                            <h4 class="font-bold text-gray-900">Bapak Nama Kades</h4>
                            <p class="text-sm text-gray-500">Periode 2021 - 2027</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>