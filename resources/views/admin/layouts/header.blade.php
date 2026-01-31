<header class="bg-white shadow-sm border-b px-6 py-4">
    <div class="flex justify-between items-center">
        <div class="flex items-center">
            <!-- Toggle Button untuk Mobile -->
            <button id="sidebarToggle" class="lg:hidden mr-4 p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        </div>
        <div class="flex items-center space-x-3">
            
            <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
    </div>
</header>