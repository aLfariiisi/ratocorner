@extends('layouts.frontend')
@section('title', 'Tentang Kami')

@section('content')
{{-- Header Banner --}}
<div class="bg-[#1a1311] py-16 text-center text-white">
    <h1 class="text-4xl font-serif font-bold italic mb-4">Tentang {{ $setting->name }}</h1>
    <p class="text-gray-400 max-w-2xl mx-auto px-4">
        {{ $setting->about_description ?: 'Menyajikan lebih dari sekadar secangkir kopi. Kami menghadirkan pengalaman dan kehangatan di setiap tegukan.' }}
    </p>
</div>

{{-- Konten Visi & Misi --}}
<div class="max-w-5xl mx-auto py-16 px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        {{-- Gambar: prioritas logo cafe jika ada foto about, fallback ke logo, lalu default --}}
        <div>
            @if($setting->about_image_path)
                <img src="{{ asset('storage/' . $setting->about_image_path) }}"
                     alt="Tentang {{ $setting->name }}"
                     class="rounded-lg shadow-lg object-cover h-96 w-full">
            @elseif($setting->logo_path)
                <div class="flex items-center justify-center h-96 w-full bg-[#fdfaf5] rounded-lg shadow-lg border border-orange-100">
                    <img src="{{ asset('storage/' . $setting->logo_path) }}"
                         alt="{{ $setting->name }}"
                         class="max-h-72 max-w-xs object-contain drop-shadow-lg">
                </div>
            @else
                <div class="flex items-center justify-center h-96 w-full bg-[#1a1311] rounded-lg shadow-lg">
                    <span class="text-white text-5xl font-serif font-bold italic opacity-40">{{ $setting->name }}</span>
                </div>
            @endif
        </div>

        {{-- Teks Visi Misi --}}
        <div>
            <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b-4 border-[#c28455] inline-block pb-2">Visi Kami</h2>
            <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                {{ $setting->about_vision ?: 'Menjadi kedai kopi dan penyedia biji kopi nusantara terkemuka yang diakui atas kualitas, pelayanan yang hangat, serta kontribusi positif terhadap komunitas pecinta kopi di seluruh Indonesia.' }}
            </p>

            <h2 class="text-3xl font-bold mb-6 text-gray-800 border-b-4 border-[#c28455] inline-block pb-2">Misi Kami</h2>
            @if($setting->about_mission)
                <div class="text-gray-600 text-lg leading-relaxed space-y-3">
                    @foreach(array_filter(explode("\n", $setting->about_mission)) as $misi)
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-[#c28455] mt-1 flex-shrink-0"></i>
                            <span>{{ trim($misi) }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <ul class="space-y-4 text-gray-600 text-lg">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-[#c28455] mt-1"></i>
                        <span>Menyajikan kopi dengan kualitas terbaik dari petani lokal pilihan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-[#c28455] mt-1"></i>
                        <span>Memberikan pelayanan pelanggan yang ramah, cepat, dan responsif.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-[#c28455] mt-1"></i>
                        <span>Menciptakan suasana kedai (corner) yang nyaman bagi setiap pengunjung.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-[#c28455] mt-1"></i>
                        <span>Berinovasi secara berkelanjutan dalam menghadirkan menu dan layanan baru.</span>
                    </li>
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
