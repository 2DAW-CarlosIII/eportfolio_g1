<nav class="flex items-center gap-8 text-sm">
    <div class="mx-auto flex max-w-5xl items-center gap-6 px-6 py-3">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/logo-eportfolio.svg') }}" alt="eportfolio" class="h-12">
        </a>
        <a href="{{ route('familias-profesionales.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('familias-profesionales.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('familias-profesionales.*'),
        ])>Familias Profesionales</a>
        <a href="{{ route('ciclos-formativos.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('ciclos-formativos.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('ciclos-formativos.*'),
        ])>Ciclos formativos</a>
        <a href="{{ route('modulos-formativos.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('modulos-formativos.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('modulos-formativos.*'),
        ])>Módulos Formativos</a>
        <a href="{{ route('evidencias.index') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('evidencias.*'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('evidencias.*'),
        ])>Evidencias</a>
        <a href="{{ route('perfil') }}" @class([
            'font-semibold',
            'text-blue-700' => request()->routeIs('perfil'),
            'text-gray-600 hover:text-gray-900' => ! request()->routeIs('perfil'),
        ])>Mi perfil</a>
        
        <div class="flex items-center gap-4 ml-auto">
            @auth
                <span class="font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center bg-gray-300 gap-2 p-2 px-5 text-black rounded-full hover:text-white hover:bg-gray-600 transition">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Salir</span>
                    </button>
                </form>
            @endauth

            @guest
                <a class="flex items-center bg-gray-300 gap-2 p-2 px-5 text-black rounded-full hover:text-white hover:bg-gray-600 transition"
                   href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Entrar</span>
                </a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                    Registrarse
                </a>
            @endguest
        </div>
    </div>
</nav>