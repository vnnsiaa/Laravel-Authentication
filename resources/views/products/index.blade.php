<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="mb-4 text-2xl">Daftar Produk</h1>

                    @if (session('success'))
                        <div class="mb-4 text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('products.create') }}"
                           class="inline-block mb-3 px-4 py-2 bg-blue-600 text-white rounded">
                            Tambah Produk
                        </a>
                    @endif

                    <table class="table-auto w-full border-collapse">
                        <thead>
                            <tr>
                                <th class="border px-4 py-2">Nama</th>
                                <th class="border px-4 py-2">Harga</th>
                                <th class="border px-4 py-2">Stok</th>
                                <th class="border px-4 py-2">SKU</th>
                                <th class="border px-4 py-2" width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="border px-4 py-2">{{ $product->name }}</td>
                                    <td class="border px-4 py-2">Rp {{ number_format($product->price) }}</td>
                                    <td class="border px-4 py-2">{{ $product->stock }}</td>
                                    <td class="border px-4 py-2">{{ $product->sku }}</td>
                                    <td class="border px-4 py-2">
                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="inline-block px-3 py-1 bg-yellow-500 text-white rounded text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST"
                                                  style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded text-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-sm">No Action</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
