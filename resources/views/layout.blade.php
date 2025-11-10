<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IoT Central')</title>

    <!-- Tailwind CDN para prototipo rápido -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen bg-gray-50 text-gray-900">
<div class="h-full flex">
    <!-- Sidebar -->
    <aside class="w-72 bg-white border-r border-gray-200 flex flex-col">
        <div class="h-16 px-6 flex items-center gap-3 border-b">
            <div class="w-9 h-9 bg-brand-600 rounded-md flex items-center justify-center text-white font-semibold">IoT</div>
            <div>
                <div class="text-sm text-gray-500">Azure-like</div>
                <div class="font-semibold">IoT Central</div>
            </div>
        </div>
        <nav class="flex-1 py-4">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('web.dashboard') }}" class="group flex items-center gap-3 px-6 py-3 text-sm rounded-md {{ request()->routeIs('web.dashboard') ? 'bg-brand-50 text-brand-700' : 'hover:bg-gray-100' }}">
                        <span class="w-5 h-5 text-brand-600">
                            <!-- Home icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.125 1.125 0 011.592 0L21.75 12M4.5 9.75v10.125A1.125 1.125 0 005.625 21h12.75A1.125 1.125 0 0019.5 19.875V9.75" />
                            </svg>
                        </span>
                        <span>Inicio</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('web.plantillas.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm rounded-md {{ request()->routeIs('web.plantillas.*') ? 'bg-brand-50 text-brand-700' : 'hover:bg-gray-100' }}">
                        <span class="w-5 h-5 text-brand-600">
                            <!-- Templates icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6.75A2.25 2.25 0 015.25 4.5h9A2.25 2.25 0 0116.5 6.75v9a2.25 2.25 0 01-2.25 2.25h-9A2.25 2.25 0 013 15.75v-9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9h1.5A2.5 2.5 0 0122 11.5v6A2.5 2.5 0 0119.5 20h-6A2.5 2.5 0 0111 17.5V16" />
                            </svg>
                        </span>
                        <span>Plantillas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('web.dispositivos.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm rounded-md {{ request()->routeIs('web.dispositivos.*') ? 'bg-brand-50 text-brand-700' : 'hover:bg-gray-100' }}">
                        <span class="w-5 h-5 text-brand-600">
                            <!-- Devices icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-7.5 8.25h9A2.25 2.25 0 0018.75 18V6A2.25 2.25 0 0016.5 3.75h-9A2.25 2.25 0 005.25 6v12A2.25 2.25 0 007.5 20.25z" />
                            </svg>
                        </span>
                        <span>Dispositivos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('web.explorador.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm rounded-md {{ request()->routeIs('web.explorador.index') ? 'bg-brand-50 text-brand-700' : 'hover:bg-gray-100' }}">
                        <span class="w-5 h-5 text-brand-600">
                            <!-- Explorer icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                            </svg>
                        </span>
                        <span>Explorador de datos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('web.paneles.index') }}" class="group flex items-center gap-3 px-6 py-3 text-sm rounded-md {{ request()->routeIs('web.paneles.*') ? 'bg-brand-50 text-brand-700' : 'hover:bg-gray-100' }}">
                        <span class="w-5 h-5 text-brand-600">
                            <!-- Dashboards icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h7.5v7.5H3V3zm10.5 0H21v7.5h-7.5V3zM3 13.5h7.5V21H3v-7.5zm10.5 0H21V21h-7.5v-7.5z" />
                            </svg>
                        </span>
                        <span>Paneles</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="border-t p-4 text-xs text-gray-500">
            © {{ date('Y') }} IoT Central Demo
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 flex flex-col">
        <!-- Header -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
            <div>
                <h1 class="text-lg font-semibold">@yield('header', 'Inicio')</h1>
                <p class="text-sm text-gray-500">@yield('subheader')</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('web.plantillas.create') }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-brand-600 text-white rounded-md hover:bg-brand-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                    </svg>
                    Nueva plantilla
                </a>
                <button class="px-3 py-2 text-sm border rounded-md hover:bg-gray-50">Ayuda</button>
            </div>
        </header>

        <!-- Page body -->
        <section class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>