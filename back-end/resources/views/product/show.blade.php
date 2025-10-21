<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shfaqja e produkteve</title>
    <!-- Tailwind CSS CDN -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-4xl bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-semibold text-gray-800 mb-4">Produkti</h1>
        
        <table class="min-w-full table-auto border-collapse border border-gray-300">
            <thead class="bg-gray-200 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Emri</th>
                    <th class="px-4 py-2 border">Sasia</th>
                    <th class="px-4 py-2 border">Çmimi</th>
                    <th class="px-4 py-2 border">Përshkrimi</th>
                    <th class="px-4 py-2 border">Foto</th>
                </tr>
            </thead>
            <tbody>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $products->id }}</td>
                    <td class="px-4 py-2 border">{{ $products->name }}</td>
                    <td class="px-4 py-2 border">{{ $products->qty }}</td>
                    <td class="px-4 py-2 border">{{ $products->price }} €</td>
                    <td class="px-4 py-2 border">{{ $products->description }}</td>
                    <td class="px-4 py-2 border">
                        @if($products->image)
                            <a href="{{ asset($products->image) }}" target="_blank">
                                <img src="{{ asset($products->image) }}" alt="Foto e produktit" class="w-16 h-16 object-cover rounded">
                            </a>
                        @else
                            <span class="text-gray-500 italic">Pa foto</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
         <div class="mt-6">
        <a href="{{ route('product.index') }}" 
           class="inline-block px-6 py-2 font-medium tracking-wide text-white capitalize transition-colors duration-300 transform bg-blue-600 rounded-lg hover:bg-blue-500 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-80">
            Kthehu në index
        </a>
    </div>
    </div>

</body>
</html>
