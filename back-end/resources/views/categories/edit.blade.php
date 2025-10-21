<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update for data</title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <section class="max-w-4xl p-6 mx-auto bg-white rounded-md shadow-md dark:bg-gray-800">
    <h2 class="text-lg font-semibold text-gray-700 capitalize dark:text-white">Ndryshimi i te dhenave</h2>

  <form method="POST" action="{{ route('categories.update', $categories->id) }}">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">
        <div>
            <label class="text-gray-700 dark:text-gray-200" for="name">Name</label>
            <input id="name" name="name" type="text"
                class="block w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-200 rounded-md dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 focus:border-blue-400 focus:ring-blue-300 focus:ring-opacity-40 dark:focus:border-blue-300 focus:outline-none focus:ring"
                value="{{ $categories->name }}">
        </div>
    </div>

    <div class="flex justify-end mt-6">
        <button
            class="px-8 py-2.5 leading-5 text-white transition-colors duration-300 transform bg-gray-700 rounded-md hover:bg-gray-600 focus:outline-none focus:bg-gray-600">
            Update
        </button>
    </div>
</form>

</section>
</body>
</html>