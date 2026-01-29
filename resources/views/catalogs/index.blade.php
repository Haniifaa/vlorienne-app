@extends('layouts.app')

@section('title', 'Daftar Katalog')
@section('page-title', 'Daftar Katalog')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Daftar Katalog</h2>
            <a href="{{ route('catalogs.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Katalog
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="catalogTable">
                    <!-- Data akan dimuat via JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    async function loadCatalogs() {
        try {
            const response = await fetch('/catalogs');
            const catalogs = await response.json();

            const tableBody = document.getElementById('catalogTable');
            tableBody.innerHTML = '';

            catalogs.forEach(catalog => {
                const row = `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${catalog.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
${catalog.image_url ? `<img src="${catalog.image_url}" alt="${catalog.name}" class="h-12 w-12 object-cover rounded">` : '<span class="text-gray-400">No image</span>'}                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp ${parseFloat(catalog.price).toLocaleString('id-ID')}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${catalog.status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${catalog.status}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/catalogs/${catalog.id}/edit" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <button onclick="deleteCatalog(${catalog.id})" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        } catch (error) {
            console.error('Error loading catalogs:', error);
        }
    }

    async function deleteCatalog(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus katalog ini?')) return;

        try {
            const response = await fetch(`/catalogs/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                loadCatalogs();
                alert('Katalog berhasil dihapus');
            }
        } catch (error) {
            console.error('Error deleting catalog:', error);
            alert('Gagal menghapus katalog');
        }
    }

    // Load catalogs on page load
    loadCatalogs();
</script>
@endsection
