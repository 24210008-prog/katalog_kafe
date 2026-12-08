<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-weight: 700; font-size: 1.25rem; color: #78350f;">
                Daftar Menu Kafe
            </h2>
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <a href="{{ url('/') }}"
                    style="background-color: #fef3c7; color: #78350f; border: 1px solid #f59e0b; font-size: 0.875rem; font-weight: 600; padding: 0.55rem 1rem; border-radius: 0.5rem; text-decoration: none;">
                    Lihat Katalog
                </a>
                <a href="{{ route('menus.create') }}"
                    style="background-color: #92400e; color: #ffffff; font-size: 0.875rem; font-weight: 600; padding: 0.6rem 1.1rem; border-radius: 0.5rem; text-decoration: none; box-shadow: 0 2px 6px rgba(146, 64, 14, 0.25);">
                    + Tambah Menu
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding: 2rem 0; background-color: #fffbeb; min-height: 85vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div style="margin-bottom: 1rem; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 0.85rem 1rem; border-radius: 0.5rem; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="background-color: #ffffff; overflow: hidden; border-radius: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #fde68a; padding: 1.25rem;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid #fde68a; background-color: #fef3c7; color: #78350f; font-size: 0.875rem;">
                                <th style="padding: 0.75rem 1rem; text-align: left; width: 90px;">Foto</th>
                                <th style="padding: 0.75rem 1rem; text-align: left;">Nama Menu</th>
                                <th style="padding: 0.75rem 1rem; text-align: left; width: 130px;">Kategori</th>
                                <th style="padding: 0.75rem 1rem; text-align: left; width: 140px;">Harga</th>
                                <th style="padding: 0.75rem 1rem; text-align: left; width: 120px;">Status</th>
                                <th style="padding: 0.75rem 1rem; text-align: right; width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($menus as $menu)
                                <tr style="border-bottom: 1px solid #fef3c7;">
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle;">
                                        @if($menu->image)
                                            <img src="{{ asset('storage/' . $menu->image) }}" style="width: 56px; height: 56px; object-fit: cover; border-radius: 0.5rem; border: 1px solid #e5e7eb; display: block;">
                                        @else
                                            <span style="font-size: 0.75rem; color: #9ca3af;">No Image</span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle; font-weight: 600; color: #1f2937;">
                                        {{ $menu->name }}
                                    </td>
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle;">
                                        <span style="background-color: #fef3c7; color: #92400e; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.65rem; border-radius: 0.375rem; display: inline-block;">
                                            {{ $menu->category }}
                                        </span>
                                    </td>
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle; font-weight: 500; color: #374151;">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle;">
                                        @if($menu->is_available)
                                            <span style="background-color: #dcfce7; color: #166534; font-size: 0.75rem; padding: 0.25rem 0.65rem; border-radius: 9999px; font-weight: 600; display: inline-block;">Tersedia</span>
                                        @else
                                            <span style="background-color: #fee2e2; color: #991b1b; font-size: 0.75rem; padding: 0.25rem 0.65rem; border-radius: 9999px; font-weight: 600; display: inline-block;">Habis</span>
                                        @endif
                                    </td>
                                    <td style="padding: 0.75rem 1rem; vertical-align: middle; text-align: right; white-space: nowrap;">
                                        <a href="{{ route('menus.edit', $menu) }}"
                                            style="color: #b45309; font-size: 0.875rem; font-weight: 600; text-decoration: none; margin-right: 0.75rem;">
                                            Edit
                                        </a>
                                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="color: #dc2626; font-size: 0.875rem; font-weight: 600; background: none; border: none; cursor: pointer; padding: 0;">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 2rem 1rem; text-align: center; color: #6b7280;">
                                        Belum ada data menu. Silakan klik tombol "+ Tambah Menu" di pojok kanan atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>