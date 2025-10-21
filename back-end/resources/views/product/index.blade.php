<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkete</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <!-- Header / Navbar -->
    <header class="bg-white shadow mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex space-x-8">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('categories.index') }}" :active="request()->routeIs('categories.index')">
                        {{ __('Category') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('product.index') }}" :active="request()->routeIs('product.index')">
                        {{ __('Product') }}
                    </x-nav-link>

                    <x-nav-link href="{{ route('order.index') }}" :active="request()->routeIs('order.index')">
                        {{ __('Order') }}
                    </x-nav-link>

                    <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                         @click.prevent="$root.submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                </div>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="flex flex-col items-center">
        <a href="{{ route("product.create") }}" class="mb-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Shto Produkte
        </a>

        @if(count($products) > 0)
            <div class="w-full max-w-4xl bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left">#</th>
                            <th class="px-6 py-3 text-left">Emri</th>
                            <th class="px-6 py-3 text-left">Sasia</th>
                            <th class="px-6 py-3 text-left">Cmimi</th>
                            <th class="px-6 py-3 text-left">Pershkrimi</th>
                            <th class="px-6 py-3 text-left">Imazhi</th>
                            <th class="px-6 py-3 text-left">Veprime</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $c)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $c->id }}</td>
                            <td class="px-6 py-4">{{ $c->name }}</td>
                            <td class="px-6 py-4">{{ $c->qty }}</td>
                            <td class="px-6 py-4">{{ $c->price }}</td>
                            <td class="px-6 py-4">{{ $c->description }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ asset('fotot/' . $c->image) }}" alt="No-image" class="w-16 h-16 object-cover rounded shadow-md border border-gray-200">

                            </td>

                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route("product.show",$c->id) }}" class="text-blue-600 hover:underline">Hape</a>
                                <a href="{{ route("product.edit",$c->id) }}" class="text-yellow-600 hover:underline">Edito</a>
                                <form action="{{ route('product.destroy', $c->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline" onclick="return confirm('A je i sigurt?')">Fshij</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="w-full max-w-2xl bg-red-500 text-white p-6 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg viewBox="0 0 40 40" class="w-6 h-6 fill-current mr-2">
                            <path d="M20 3.36667C10.8167 3.36667 3.3667 10.8167 3.3667 20C3.3667 29.1833 10.8167 36.6333 20 36.6333C29.1834 36.6333 36.6334 29.1833 36.6334 20C36.6334 10.8167 29.1834 3.36667 20 3.36667ZM19.1334 33.3333V22.9H13.3334L21.6667 6.66667V17.1H27.25L19.1334 33.3333Z"/>
                        </svg>
                        <p>Nuk ka asnjë kategori në stok.</p>
                    </div>
                    <button class="hover:bg-opacity-25 hover:bg-gray-600 p-1 rounded-md focus:outline-none">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                            <path d="M6 18L18 6M6 6L18 18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </main>

</body>
</html>
