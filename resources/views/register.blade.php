<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Crear cuenta - {{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="relative min-h-screen overflow-x-hidden bg-[#050807] font-mono text-[#d1fae5] selection:bg-emerald-400/30 selection:text-emerald-100">
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,rgba(16,185,129,0.12),transparent_55%)]"></div>
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 bg-[linear-gradient(rgba(16,185,129,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(16,185,129,0.035)_1px,transparent_1px)] bg-[size:42px_42px]"></div>

        <div class="relative flex min-h-screen flex-col px-5 py-5 sm:px-8">
            <header class="mx-auto flex w-full max-w-6xl items-center justify-between border-b border-emerald-500/15 pb-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-bold tracking-widest text-emerald-200 sm:text-base">
                    <span class="grid size-9 place-items-center rounded border border-emerald-400/40 bg-emerald-400/10 text-emerald-300 shadow-[0_0_18px_rgba(16,185,129,0.12)]">&gt;_</span>
                    <span>SYS<span class="text-emerald-500">://</span>ACCESS</span>
                </a>
                @include('partials.header')
            </header>

            <main class="mx-auto my-auto w-full max-w-5xl py-8">
                <div class="overflow-hidden rounded-2xl border border-emerald-500/20 bg-[#080e0a]/95 shadow-[0_0_80px_rgba(16,185,129,0.08)]">
                    <div class="grid md:grid-cols-[1fr_0.9fr]">
                        <section class="hidden flex-col justify-between border-r border-emerald-500/15 bg-gradient-to-br from-[#0b1810] via-[#07100a] to-[#050807] p-10 md:flex lg:p-14">
                            <div>
                                <div class="mb-14 flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-emerald-500">
                                    <span class="size-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.8)]"></span>
                                    New identity // 02
                                </div>
                                <h2 class="text-4xl font-semibold leading-tight tracking-tight text-emerald-50 lg:text-5xl">
                                    Entra en<br>
                                    <span class="text-emerald-400">la red.</span>
                                </h2>
                                <p class="mt-5 max-w-sm text-sm leading-7 text-emerald-100/55">
                                    Crea tu acceso y prepara tu espacio personal en unos pocos pasos.
                                </p>
                            </div>

                            <div class="rounded-xl border border-emerald-500/15 bg-black/30 p-5 text-xs">
                                <div class="mb-4 flex items-center gap-2 text-emerald-500/70">
                                    <span class="size-2 rounded-full bg-red-400/80"></span>
                                    <span class="size-2 rounded-full bg-amber-300/80"></span>
                                    <span class="size-2 rounded-full bg-emerald-400/80"></span>
                                    <span class="ml-auto">new_user.sh</span>
                                </div>
                                <p class="text-emerald-300"><span class="text-emerald-500">$</span> create --identity</p>
                                <div class="mt-3 flex justify-between border-t border-emerald-500/10 pt-3 text-emerald-100/45">
                                    <span>ACCESS LEVEL</span>
                                    <span class="text-emerald-400">PERSONAL</span>
                                </div>
                            </div>
                        </section>

                        <section class="p-7 sm:p-10 lg:p-12">
                            <div class="mb-8 flex items-center justify-between text-[10px] uppercase tracking-[0.2em] text-emerald-500/65">
                                <span>Identity / Register</span>
                                <span class="rounded border border-emerald-500/20 px-2 py-1 text-emerald-400">New user</span>
                            </div>

                            <h1 class="text-3xl font-semibold tracking-tight text-emerald-50">Crear cuenta</h1>
                            <p class="mt-2 text-sm text-emerald-100/50">Configura tus credenciales de acceso.</p>

                            <form action="{{ route('register.store') }}" method="POST" class="mt-8 flex flex-col gap-5">
                                @csrf

                                <div class="flex flex-col gap-2">
                                    <label for="name" class="text-xs uppercase tracking-[0.16em] text-emerald-300/75">Nombre</label>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        required
                                        autocomplete="name"
                                        placeholder="Tu nombre"
                                        class="rounded-lg border border-emerald-900/80 bg-[#050807] px-4 py-3 text-sm text-emerald-100 outline-none transition placeholder:text-emerald-900 focus:border-emerald-400/70 focus:ring-2 focus:ring-emerald-400/10"
                                    >
                                    @error('name')
                                        <p role="alert" class="text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label for="email" class="text-xs uppercase tracking-[0.16em] text-emerald-300/75">Correo electrónico</label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        placeholder="tu@correo.com"
                                        class="rounded-lg border border-emerald-900/80 bg-[#050807] px-4 py-3 text-sm text-emerald-100 outline-none transition placeholder:text-emerald-900 focus:border-emerald-400/70 focus:ring-2 focus:ring-emerald-400/10"
                                    >
                                    @error('email')
                                        <p role="alert" class="text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label for="password" class="text-xs uppercase tracking-[0.16em] text-emerald-300/75">Contraseña</label>
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Mínimo 8 caracteres"
                                        class="rounded-lg border border-emerald-900/80 bg-[#050807] px-4 py-3 text-sm text-emerald-100 outline-none transition placeholder:text-emerald-900 focus:border-emerald-400/70 focus:ring-2 focus:ring-emerald-400/10"
                                    >
                                    @error('password')
                                        <p role="alert" class="text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label for="password_confirmation" class="text-xs uppercase tracking-[0.16em] text-emerald-300/75">Confirmar contraseña</label>
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Repite la contraseña"
                                        class="rounded-lg border border-emerald-900/80 bg-[#050807] px-4 py-3 text-sm text-emerald-100 outline-none transition placeholder:text-emerald-900 focus:border-emerald-400/70 focus:ring-2 focus:ring-emerald-400/10"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="mt-2 rounded-lg border border-emerald-300/50 bg-emerald-400 px-5 py-3 text-sm font-bold uppercase tracking-[0.16em] text-[#041109] transition hover:border-emerald-200 hover:bg-emerald-300 hover:shadow-[0_0_24px_rgba(16,185,129,0.28)] focus:outline-none focus:ring-2 focus:ring-emerald-300/50 focus:ring-offset-2 focus:ring-offset-[#080e0a]"
                                >
                                    Crear cuenta <span aria-hidden="true">→</span>
                                </button>
                            </form>

                            <div class="mt-8 border-t border-emerald-500/10 pt-6 text-xs text-emerald-100/50">
                                ¿Ya tienes cuenta?
                                <a href="{{ route('login') }}" class="font-semibold text-emerald-300 transition hover:text-emerald-100">Iniciar sesión</a>
                            </div>
                        </section>
                    </div>
                </div>

                <p class="mt-5 text-center text-[10px] uppercase tracking-[0.22em] text-emerald-900">
                    Local session protocol <span class="text-emerald-700">//</span> v1.0
                </p>
            </main>
        </div>
    </body>
</html>
