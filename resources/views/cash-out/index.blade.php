@extends('layouts.app')

@section('title', 'Daftar Cash Out')
@section('page-title', 'Daftar Cash Out')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Daftar Cash Out</h2>
            <a href="{{ route('cash-out.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Cash Out
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="cashOutTable">
                    <!-- Data akan dimuat via JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    async function loadCashOuts() {
        try {
            const response = await fetch('/cash-out');
            const cashOuts = await response.json();

            const tableBody = document.getElementById('cashOutTable');
            tableBody.innerHTML = '';

            cashOuts.forEach(cashOut => {
                const row = `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cashOut.id}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${cashOut.description}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cashOut.category}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cashOut.date}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp ${parseFloat(cashOut.amount).toLocaleString('id-ID')}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cashOut.user ? cashOut.user.name : '-'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/cash-out/${cashOut.id}/edit" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <button onclick="deleteCashOut(${cashOut.id})" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        } catch (error) {
            console.error('Error loading cash outs:', error);
        }
    }

    async function deleteCashOut(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus cash out ini?')) return;

        try {
            const response = await fetch(`/cash-out/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                loadCashOuts();
                alert('Cash out berhasil dihapus');
            }
        } catch (error) {
            console.error('Error deleting cash out:', error);
            alert('Gagal menghapus cash out');
        }
    }

    // Load cash outs on page load
    loadCashOuts();
</script>
@endsection
