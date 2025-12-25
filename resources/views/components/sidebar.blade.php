<aside id="sidebar"
class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-gray-200 transform
       -translate-x-full md:translate-x-0 transition duration-200 z-40">

    <div class="h-14 flex items-center px-4 font-bold border-b border-gray-800">
        POS ADMIN
    </div>

    <nav class="p-3 space-y-1 text-sm">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md
                  hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-gray-800' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l9-9 9 9M4 10v10h5v-5h6v5h5V10"/>
            </svg>
            Dashboard
        </a>

        <div class="mt-4 text-xs text-gray-400 uppercase px-3">
            Operasional
        </div>

        <a href="#"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            🧾 Penjualan
        </a>

        @permission('stok.penyesuaian')
        <a href="{{route('stok.penyesuaian.index')}}"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            🧾 Mutasi Stok
        </a>
        @endpermission

        @permission('produk.lihat')
        <a href="{{route('categories.index')}}"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            📦 Kategori
        </a>
        <a href="{{route('products.index')}}"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            📦 Produk
        </a>
        @endpermission

        @permission('user.lihat')
        <div class="mt-4 text-xs text-gray-400 uppercase px-3">
            Management
        </div>

        <a href="{{route('users.index')}}"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            👤 User & Akses
        </a>
        @endpermission
        @if(auth()->user()->is_super_admin)
        <a href="{{route('roles.index')}}"
           class="flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-800">
            👤 Roles & Permissions
        </a>
        @endif
        

    </nav>
</aside>
