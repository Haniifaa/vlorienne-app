@extends('layouts.app')

@section('title', 'Edit Cash Out')
@section('page-title', 'Edit Cash Out')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Edit Cash Out</h2>
            <a href="{{ route('cash-out.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>

        <form id="cashOutForm" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" id="cash_out_id" value="{{ $cashOut->id }}">

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <input type="text" name="description" id="description" value="{{ $cashOut->description }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Kategori</label>
                <input type="text" name="category" id="category" value="{{ $cashOut->category }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700">Tanggal</label>
                <input type="date" name="date" id="date" value="{{ $cashOut->date }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">Jumlah</label>
                <input type="number" name="amount" id="amount" value="{{ $cashOut->amount }}" step="0.01" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
            </div>

            <div>
                <label for="proof" class="block text-sm font-medium text-gray-700">URL Bukti</label>
                <input type="text" name="proof" id="proof" value="{{ $cashOut->proof }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
            </div>

            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700">User ID</label>
                <input type="number" name="user_id" id="user_id" value="{{ $cashOut->user_id }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2 border">
                <p class="mt-1 text-sm text-gray-500">Masukkan ID user yang melakukan cash out</p>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('cashOutForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const cashOutId = document.getElementById('cash_out_id').value;
        const formData = {
            description: document.getElementById('description').value,
            category: document.getElementById('category').value,
            date: document.getElementById('date').value,
            amount: parseFloat(document.getElementById('amount').value),
            proof: document.getElementById('proof').value,
            user_id: parseInt(document.getElementById('user_id').value)
        };

        try {
            const response = await fetch(`/cash-out/${cashOutId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                alert('Cash out berhasil diupdate');
                window.location.href = '/cash-out';
            } else {
                const error = await response.json();
                alert('Gagal mengupdate cash out: ' + JSON.stringify(error));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupdate cash out');
        }
    });
</script>
@endsection
