<div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 flex justify-between items-center px-6 py-3 z-50 lg:hidden pb-safe">
    <!-- Dashboard -->
    <a href="{{ route('chambeador.dashboard') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('chambeador.dashboard') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }}">
        <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
        <span class="text-[10px] font-medium">Inicio</span>
    </a>

    <!-- Buscar Chamba -->
    <a href="{{ route('chambeador.servicios') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('chambeador.servicios') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }}">
        <i data-lucide="search" class="w-6 h-6"></i>
        <span class="text-[10px] font-medium">Chambas</span>
    </a>

    <!-- Mis Trabajos (Center/Highlighted) -->
    <a href="{{ route('chambeador.propuestas') }}"
        class="flex flex-col items-center gap-1 -mt-6">
        <div class="{{ request()->routeIs('chambeador.propuestas') ? 'bg-yellow-400 text-blue-900 shadow-lg shadow-yellow-200' : 'bg-yellow-50 text-yellow-600' }} w-12 h-12 rounded-full flex items-center justify-center border-4 border-gray-50">
            <i data-lucide="briefcase" class="w-6 h-6"></i>
        </div>
        <span class="text-[10px] font-medium {{ request()->routeIs('chambeador.propuestas') ? 'text-blue-600' : 'text-gray-400' }}">Mis Trabajos</span>
    </a>

    <!-- Mensajes -->
    <a href="{{ route('chambeador.mensajes') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('chambeador.mensajes') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }} relative">
        <div class="relative">
            <i data-lucide="message-square" class="w-6 h-6"></i>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
        </div>
        <span class="text-[10px] font-medium">Chat</span>
    </a>

    <!-- Perfil -->
    <a href="{{ route('chambeador.miperfil') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('chambeador.miperfil') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }}">
        <i data-lucide="user" class="w-6 h-6"></i>
        <span class="text-[10px] font-medium">Perfil</span>
    </a>
</div>
