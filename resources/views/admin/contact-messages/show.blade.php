@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Detail Pesan Kontak</h1>
        <p class="text-sm text-gray-500">Pesan dari {{ $contactMessage->name }}</p>
    </div>
    <a href="{{ route('admin.contact-messages.index') }}"
        class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-orange-100 p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Nama Pengirim</p>
            <p class="font-semibold text-gray-800">{{ $contactMessage->name }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Email</p>
            <a href="mailto:{{ $contactMessage->email }}" class="text-primary font-medium hover:underline">
                {{ $contactMessage->email }}
            </a>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Subjek</p>
            <span class="px-3 py-1 bg-orange-100 text-primary text-sm font-semibold rounded-full">
                {{ $contactMessage->subject }}
            </span>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Diterima</p>
            <p class="text-gray-700 text-sm">{{ $contactMessage->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>

    <div class="border-t border-gray-100 pt-4">
        <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Isi Pesan</p>
        <div class="bg-gray-50 rounded-lg p-4 text-gray-700 leading-relaxed whitespace-pre-wrap text-sm">{{ $contactMessage->message }}</div>
    </div>

    <div class="mt-6 flex justify-between items-center">
        <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ $contactMessage->subject }}"
            class="px-5 py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
            <i class="fas fa-reply mr-1.5"></i> Balas via Email
        </a>
        <form action="{{ route('admin.contact-messages.destroy', $contactMessage->id) }}" method="POST"
            onsubmit="return confirm('Hapus pesan ini secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="px-4 py-2 bg-red-100 text-red-600 rounded-lg text-sm font-medium hover:bg-red-200 transition">
                <i class="fas fa-trash mr-1"></i> Hapus Pesan
            </button>
        </form>
    </div>
</div>
@endsection
