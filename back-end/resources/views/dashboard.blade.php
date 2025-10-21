<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

   

    <h1>Zgjedh Gjuhen</h1>
    <a href="/lang/en">EN</a>
    <a href="/lang/sq">SQ</a>


    <section class="flex flex-wrap gap-6 justify-center mt-6">
        <!-- Karta 1 -->
        <div class="w-full max-w-xs overflow-hidden bg-white rounded-lg shadow-lg dark:bg-gray-800">
            <img class="object-cover w-full h-56" src="https://images.unsplash.com/photo-1669023414180-4dcf35d943e1?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Categories">
            <div class="py-5 text-center">
                <a href="#" class="block text-xl font-bold text-gray-800 dark:text-white">{{ __('name.categories') }}</a>
                <span class="text-sm text-gray-700 dark:text-gray-200">Total: {{ $categories }}</span>
                  <div class="p-5">
                
                    <x-nav-link class=" p-10 flex flex-col  items-center justify-center px-6 py-3 bg-green-600 text-white font-semibold rounded-md shadow hover:bg-green-700 transition duration-200" href="{{ route('categories.index') }}" :active="request()->routeIs('categories.index')">
                        {{ __('Category') }}
                    </x-nav-link>
              </div>
            </div>
        </div>

        <!-- Karta 2 -->
        <div class="w-full max-w-xs overflow-hidden bg-white rounded-lg shadow-lg dark:bg-gray-800">
            <img class="object-cover w-full h-56" src="https://www.watelectronics.com/wp-content/uploads/different-programming-languages.png" alt="Products">
            <div class="py-5 text-center">
                <a href="#" class="block text-xl font-bold text-gray-800 dark:text-white">{{ __('name.products') }}</a>
                <span class="text-sm text-gray-700 dark:text-gray-200">Total: {{ $products }}</span>
                  <div class="p-5">
                <x-nav-link class="flex flex-col  items-center justify-center px-6 py-3 bg-green-600 text-white font-semibold rounded-md shadow hover:bg-green-700 transition duration-200 p-10" href="{{ route('product.index') }}" :active="request()->routeIs('product.index')">
                        {{ __('Product') }}
                    </x-nav-link>
              
              </div>
            </div>
        </div>

        <!-- Karta 3 -->
        <div class="w-full max-w-xs overflow-hidden bg-white rounded-lg shadow-lg dark:bg-gray-800">
            <img class="object-cover w-full h-56" src="https://plus.unsplash.com/premium_vector-1755069417947-9ad7d952b8f5?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fE9yZGVycyUyMGZvciUyMGZvb2R8ZW58MHx8MHx8fDA%3D" alt="Orders">
            <div class="py-5 text-center">
                <a href="#" class="block text-xl font-bold text-gray-800 dark:text-white">{{ __('name.orders') }}</a>
                <span class="text-sm text-gray-700 dark:text-gray-200">Total: {{ $orders }}</span>
              <div class="p-5">
                  <x-nav-link class="flex flex-col  items-center justify-center px-6 py-3 bg-green-600 text-white font-semibold rounded-md shadow hover:bg-green-700 transition duration-200 p-10" href="{{ route('order.index') }}" :active="request()->routeIs('order.index')">
                        {{ __('Order') }}
                    </x-nav-link>
              </div>

            </div>  
        </div>
    </section>
</x-app-layout>
