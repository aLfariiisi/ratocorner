@extends('layouts.frontend')
@section('title', 'Beranda')

@section('content')
<section class="relative bg-black bg-opacity-60 h-[500px] flex items-center justify-center text-center overflow-hidden">
    <div class="absolute inset-0 flex items-center">
        <div class="animate-slide">
            @forelse ($products as $product)
                <div class="flex-shrink-0 w-[500px] h-[500px]">
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover">
                </div>
            @empty
                <div class="flex-shrink-0 w-[500px] h-[500px]">
                    <img src="{{ asset('images/coffee-cup-1.png') }}" alt="Default Image"
                        class="w-full h-full object-cover">
                </div>
            @endforelse

            {{-- Duplikasi produk untuk membuat animasi seamless --}}
            @forelse ($products as $product)
                <div class="flex-shrink-0 w-[500px] h-[500px]">
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover">
                </div>
            @empty
                {{-- Jika tidak ada produk, tambahkan gambar default lagi --}}
                <div class="flex-shrink-0 w-[500px] h-[500px]">
                    <img src="{{ asset('images/coffee-cup-1.png') }}" alt="Default Image"
                        class="w-full h-full object-cover">
                </div>
            @endforelse
        </div>
    </div>

    <div class="absolute inset-0 bg-black bg-opacity-60"></div>

    <div class="relative z-10 text-white max-w-2xl px-4">
        <p class="text-yellow-500 tracking-widest text-sm font-bold uppercase mb-2">Best Coffee Shop</p>
        <h1 class="text-5xl font-serif font-bold italic mb-6">Coffee from the Best Sunny Plantations</h1>
        <a href="{{ route('products.index') }}"
            class="bg-[#c28455] hover:bg-[#a66a40] text-white px-8 py-3 rounded-full font-semibold transition">Lihat
            Semua Menu</a>
    </div>
</section>

<section class="py-16 px-8 max-w-6xl mx-auto text-center">
    <h2 class="text-4xl font-serif font-bold italic text-gray-800 mb-2">Best Seller Product This Week!</h2>
    <p class="text-gray-500 mb-12 max-w-xl mx-auto">Nikmati pilihan kopi terbaik kami yang paling banyak diminati minggu
        ini, diseduh dari biji kopi pilihan kualitas premium.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse ($products as $product)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group">
            <a href="{{ route('products.show', $product->id) }}" class="relative bg-gray-50 h-56 flex items-center justify-center p-4 block overflow-hidden">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                @else
                    <img src="{{ asset('images/coffee-cup-1.png') }}" alt="{{ $product->name }}" class="h-full object-contain group-hover:scale-105 transition duration-300">
                @endif
                <span class="absolute top-2 right-2 bg-green-100 text-green-700 text-xs px-2 py-1 rounded font-bold">SKU: {{ $product->sku }}</span>
            </a>
            
            <div class="p-5">
                <div class="mb-2">
                    <span class="text-xs uppercase tracking-wider text-[#c28455] font-semibold">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>
                </div>
                <a href="{{ route('products.show', $product->id) }}">
                    <h3 class="font-bold text-lg text-gray-800 mb-1 hover:text-[#c28455] transition">{{ $product->name }}</h3>
                </a>
                <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $product->description ?? 'Belum ada deskripsi produk.' }}</p>
                
                <div class="flex justify-between items-center mt-4">
                    <p class="font-bold text-xl text-[#c28455]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    <button type="button" 
                            onclick="addToCart({{ $product->id }})" 
                            class="bg-[#1a1311] hover:bg-[#c28455] text-white h-10 w-10 rounded-full flex items-center justify-center transition focus:outline-none focus:ring-2 focus:ring-[#c28455] focus:ring-offset-2">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="text-gray-400 text-5xl mb-4"><i class="fas fa-box-open"></i></div>
            <p class="text-gray-500 text-lg">Belum ada produk dalam kategori ini.</p>
            <p class="text-sm text-gray-400 mt-1">Silakan pilih kategori lain atau tambahkan produk baru melalui panel admin ERP.</p>
        </div>
        @endforelse
    </div>
</section>

    <style>
        @keyframes slide {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%); /* Geser setengah dari total lebar untuk seamless looping */
            }
        }
    
        .animate-slide {
            display: flex;
            animation: slide 20s linear infinite; /* Durasi animasi 20 detik */
            width: calc(200%); /* Pastikan lebar kontainer mencakup dua kali isi untuk seamless looping */
        }
    
        .animate-slide > div {
            flex-shrink: 0;
            width: 500px; /* Pastikan semua gambar memiliki lebar tetap */
            height: 500px; /* Pastikan semua gambar memiliki tinggi tetap */
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function addToCart(productId) {
            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById('header-cart-count');
                    const totalEl = document.getElementById('header-cart-total');
                    if (badge) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                        badge.classList.add('flex');
                    }
                    if (totalEl) {
                        totalEl.textContent = 'Rp ' + data.cart_total;
                    }

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Oops!', 'Terjadi kesalahan sistem.', 'error');
            });
        }
    </script>
@endsection