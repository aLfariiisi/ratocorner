@extends('layouts.admin')

@section('title', 'Pesan Kontak Website')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Pesan Kontak Website</h1>
        <p class="text-sm text-gray-500">Pesan yang dikirim oleh pengunjung melalui halaman Kontak.</p>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-orange-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-orange-50 text-gray-700 text-xs uppercase tracking-wider border-b border-orange-100">
                <th class="py-3 px-6">Pengirim</th>
                <th class="py-3 px-6">Subjek</th>
                <th class="py-3 px-6">Pesan</th>
                <th class="py-3 px-6 text-center">Status</th>
                <th class="py-3 px-6 text-center">Waktu</th>
                <th class="py-3 px-6 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-sm">
            @forelse($messages as $msg)
            <tr class="hover:bg-gray-50 transition {{ !$msg->is_read ? 'bg-orange-50/40' : '' }}">
                <td class="py-4 px-6">
                    <p class="font-semibold text-gray-800 flex items-center gap-1">
                        @if(!$msg->is_read)
                            <span class="inline-block w-2 h-2 rounded-full bg-primary flex-shrink-0"></span>
                        @endif
                        {{ $msg->name }}
                    </p>
                    <p class="text-xs text-gray-500">{{ $msg->email }}</p>
                </td>
                <td class="py-4 px-6">
                    <span class="px-2 py-1 bg-orange-100 text-primary text-xs font-semibold rounded-full">{{ $msg->subject }}</span>
                </td>
                <td class="py-4 px-6 max-w-xs">
                    <p class="text-gray-600 truncate">{{ Str::limit($msg->message, 80) }}</p>
                </td>
                <td class="py-4 px-6 text-center">
                    @if($msg->is_read)
                        <span class="text-xs text-gray-400"><i class="fas fa-check-double"></i> Dibaca</span>
                    @else
                        <span class="text-xs text-primary font-semibold"><i class="fas fa-envelope"></i> Baru</span>
                    @endif
                </td>
                <td class="py-4 px-6 text-center text-xs text-gray-500 whitespace-nowrap">
                    {{ $msg->created_at->diffForHumans() }}
                </td>
                <td class="py-4 px-6 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.contact-messages.show', $msg->id) }}"
                            class="bg-primary text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-opacity-90 transition">
                            Lihat
                        </a>
                        <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST"
                            onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-100 text-red-600 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-200 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-10 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2 block opacity-30"></i>
                    Belum ada pesan masuk dari website.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-100">
        {{ $messages->links() }}
    </div>
</div>
@endsection
