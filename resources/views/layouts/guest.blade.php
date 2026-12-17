
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('imgs/np_favicon.png') }}?v=2">

    <title>{{ config('app.name', 'NotePadley') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950">

    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- Área de apresentação -->
        <section class="hidden lg:flex flex-col justify-between bg-violet-700 text-white p-12">

            <a href="/" class="text-3xl font-bold tracking-tight">
                NotePadley<span class="text-violet-300">.</span>
            </a>

            <div class="max-w-lg">
                <div class="w-16 h-1 bg-violet-300 rounded-full mb-8"></div>

                <h1 class="text-5xl font-bold leading-tight">
                    Suas ideias,
                    <span class="text-violet-300">organizadas.</span>
                </h1>

                <p class="mt-6 text-lg text-violet-100 leading-relaxed">
                    Um espaço para guardar suas anotações,
                    organizar seus conhecimentos e manter
                    tudo importante ao seu alcance.
                </p>
            </div>

            <p class="text-sm text-violet-200">
                © {{ date('Y') }} NotePadley. Todos os direitos reservados.
            </p>

        </section>

        <!-- Área do formulário -->
        <section class="flex items-center justify-center p-6 sm:p-10">

            <div class="w-full max-w-md">

                <div class="lg:hidden text-3xl font-bold text-violet-700 dark:text-violet-400 mb-10">
                    NotePadley<span class="text-violet-400">.</span>
                </div>

                {{ $slot }}

            </div>

        </section>

    </main>

</body>
</html>
