@php($isAuthPage = request()->routeIs('login', 'register'))

<nav class="flex items-center justify-end gap-2 text-[10px] uppercase tracking-wider sm:gap-4 sm:text-xs">
    @if (session()->has('token'))
        <span class="{{ $isAuthPage ? 'text-emerald-200' : 'text-emerald-800 dark:text-emerald-200' }}">Hola, {{ session('name') }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="rounded border px-3 py-2 transition {{ $isAuthPage ? 'border-emerald-400/30 text-emerald-300 hover:border-emerald-300 hover:bg-emerald-400/10' : 'border-emerald-800/30 text-emerald-800 hover:border-emerald-600 dark:border-emerald-400/30 dark:text-emerald-200 dark:hover:border-emerald-300' }}"
            >
                Cerrar sesión
            </button>
        </form>
    @else
        <a
            href="{{ route('login') }}"
            class="rounded border px-3 py-2 transition {{ $isAuthPage ? 'border-transparent text-emerald-300 hover:border-emerald-400/30 hover:bg-emerald-400/5' : 'border-transparent text-emerald-800 hover:border-emerald-800/30 dark:text-emerald-200 dark:hover:border-emerald-400/30' }}"
        >
            Iniciar sesión
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="rounded border px-3 py-2 transition {{ $isAuthPage ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300 hover:border-emerald-300' : 'border-emerald-800/30 text-emerald-800 hover:border-emerald-600 dark:border-emerald-400/30 dark:text-emerald-200 dark:hover:border-emerald-300' }}"
            >
                Crear cuenta
            </a>
        @endif
    @endif
</nav>
