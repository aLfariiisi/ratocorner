@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Pelanggan</h1>
        <p class="text-sm text-gray-500">Kelola informasi kontak, catatan, dan riwayat pesanan pelanggan.</p>
    </div>
    <button type="button" onclick="openAddCustomerModal()" class="bg-primary hover:bg-opacity-90 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
        <i class="fa-solid fa-plus mr-1"></i> Tambah Pelanggan
    </button>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-emerald-700 text-sm">
    <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-red-700 text-sm">
    <div class="font-bold mb-1">
        <i class="fa-solid fa-circle-exclamation mr-1"></i> Periksa kembali inputan kamu:
    </div>
    <ul class="list-inside list-disc text-xs space-y-0.5">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Pencarian -->
<div class="mb-4 bg-white rounded-xl shadow-sm border border-orange-100 p-4">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
        <input type="text" name="search" value="{{ $search ?? '' }}" class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary" placeholder="Cari nama, no. HP, atau email pelanggan...">
        <div class="flex gap-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-900 transition">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
            </button>
            @if(!empty($search))
                <a href="{{ route('admin.customers.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-200 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-orange-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-orange-50 text-gray-700 text-xs uppercase tracking-wider border-b border-orange-100">
                    <th class="py-3 px-6">Nama Pelanggan</th>
                    <th class="py-3 px-6">No. HP / WA</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6 text-center">Total Order</th>
                    <th class="py-3 px-6">Catatan</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6 font-semibold text-gray-800">
                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="hover:text-primary transition">
                            {{ $customer->name }}
                        </a>
                    </td>
                    <td class="py-4 px-6 text-gray-600 text-xs">{{ $customer->phone ?? '-' }}</td>
                    <td class="py-4 px-6 text-gray-600 text-xs">{{ $customer->email ?? '-' }}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="bg-orange-50 text-primary border border-orange-200 px-2.5 py-0.5 rounded-full text-xs font-bold">
                            {{ $customer->orders_count ?? 0 }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-500 text-xs max-w-xs truncate">{{ $customer->notes ?? '-' }}</td>
                    <td class="py-4 px-6 text-center">
                        <div class="flex justify-center items-center gap-2">
                            <a href="{{ route('admin.customers.show', $customer->id) }}" class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded text-xs font-medium hover:bg-gray-200">
                                Detail
                            </a>
                            <button type="button"
                                onclick='openEditCustomerModal(@json($customer->id), @json($customer->name), @json($customer->phone), @json($customer->email), @json($customer->notes))'
                                class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded text-xs font-medium hover:bg-amber-200">
                                Edit
                            </button>
                            <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ addslashes($customer->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-red-100 text-red-700 rounded text-xs font-medium hover:bg-red-200">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-gray-400">Belum ada data pelanggan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">
        {{ $customers->links() }}
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="addCustomerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-lg">
        <h2 class="text-lg font-bold mb-4 text-gray-800">Tambah Pelanggan Baru</h2>
        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pelanggan</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary" placeholder="Contoh: Andi Pratama">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP / WhatsApp (Opsional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary" placeholder="Contoh: 081234567890">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary" placeholder="Contoh: andi@email.com">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary" placeholder="Preferensi kopi, alergi, dll.">{{ old('notes') }}</textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeAddCustomerModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-opacity-90">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="editCustomerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-lg">
        <h2 class="text-lg font-bold mb-4 text-gray-800">Edit Data Pelanggan</h2>
        <form id="editCustomerForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pelanggan</label>
                <input type="text" id="editCustomerName" name="name" required class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP / WhatsApp (Opsional)</label>
                <input type="text" id="editCustomerPhone" name="phone" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary">
            </div>
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email (Opsional)</label>
                <input type="email" id="editCustomerEmail" name="email" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan (Opsional)</label>
                <textarea id="editCustomerNotes" name="notes" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditCustomerModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-opacity-90">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddCustomerModal() {
        document.getElementById('addCustomerModal')?.classList.remove('hidden');
    }

    function closeAddCustomerModal() {
        document.getElementById('addCustomerModal')?.classList.add('hidden');
    }

    function openEditCustomerModal(id, name, phone, email, notes) {
        const form = document.getElementById('editCustomerForm');
        if (form) {
            form.action = "{{ url('admin/customers') }}/" + id;
        }
        document.getElementById('editCustomerName').value = name ?? '';
        document.getElementById('editCustomerPhone').value = phone ?? '';
        document.getElementById('editCustomerEmail').value = email ?? '';
        document.getElementById('editCustomerNotes').value = notes ?? '';
        document.getElementById('editCustomerModal')?.classList.remove('hidden');
    }

    function closeEditCustomerModal() {
        document.getElementById('editCustomerModal')?.classList.add('hidden');
    }
</script>
@endpush
