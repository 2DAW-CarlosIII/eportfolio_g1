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
        @guest
    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900">
        Entrar
    </a>

    <a href="{{ route('register') }}" class="font-semibold text-gray-600 hover:text-gray-900">
        Registrarse
    </a>
        @endguest

        @auth
    <a href="{{ route('perfil') }}" class="font-semibold text-gray-600 hover:text-gray-900">
        Mi perfil
    </a>

    <span>{{ auth()->user()->name }}</span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="font-semibold text-gray-600 hover:text-gray-900">
            Salir
        </button>
    </form>
        @endauth

        </a>
    </div>
</nav>