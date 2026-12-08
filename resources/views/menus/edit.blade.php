<x-app-layout>
    <x-slot name="header">
        <h2 style="font-weight: 700; font-size: 1.25rem; color: #78350f;">
            Edit Menu: {{ $menu->name }}
        </h2>
    </x-slot>

    <div style="padding: 2.5rem 0; background-color: #fffbeb; min-height: 85vh;">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div style="background-color: #ffffff; overflow: hidden; border-radius: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #fde68a; padding: 1.75rem;">

                <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Menu</label>
                        <input type="text" name="name" value="{{ old('name', $menu->name) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        @error('name') <span style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            <option value="Kopi" {{ $menu->category == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                            <option value="Non-Kopi" {{ $menu->category == 'Non-Kopi' ? 'selected' : '' }}>Non-Kopi</option>
                            <option value="Makanan" {{ $menu->category == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Snack" {{ $menu->category == 'Snack' ? 'selected' : '' }}>Snack</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga (Rp) — ketik angka saja tanpa titik</label>
                        <input type="number" name="price" value="{{ old('price', $menu->price) }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        @error('price') <span style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                        <textarea name="description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('description', $menu->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ganti Foto Menu (Opsional)</label>
                        @if($menu->image)
                            <div style="margin: 0.5rem 0;">
                                <img src="{{ asset('storage/' . $menu->image) }}" style="width: 96px; height: 96px; object-fit: cover; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500">
                        @error('image') <span style="color: #dc2626; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_available" id="is_available" {{ $menu->is_available ? 'checked' : '' }}
                            class="rounded border-gray-300 text-amber-800 shadow-sm focus:ring-amber-500">
                        <label for="is_available" class="ml-2 text-sm text-gray-700">Menu Tersedia (Ready Stock)</label>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 1rem;">
                        <a href="{{ route('menus.index') }}"
                            style="padding: 0.6rem 1.1rem; background-color: #e5e7eb; color: #374151; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; text-decoration: none;">
                            Batal
                        </a>
                        <button type="submit"
                            style="padding: 0.6rem 1.25rem; background-color: #92400e; color: #ffffff; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(146, 64, 14, 0.25);">
                            Update Menu
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>