<header class="h-14 bg-white border-b flex items-center justify-between px-4">
    <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="md:hidden text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <span class="font-semibold text-gray-800">POS Warkop</span>
    </div>

    <div class="flex items-center gap-4 text-sm text-gray-700">
        <span class="hidden sm:block">{{ auth()->user()->nama }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-500 hover:text-red-700">
                Logout
            </button>
        </form>
    </div>
</header>
