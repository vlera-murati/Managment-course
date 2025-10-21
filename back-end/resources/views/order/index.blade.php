<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    @vite(["resources/css/app.css","resources/js/app.js"])
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background-color: #c82333;
        }

        p {
            margin: 0;
            line-height: 1.4;
        }
    </style>
</head>
<body>

 <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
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
                </div>
            </div>
@if(count($orders) > 0)
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>#Products</th>
                <th>Notes</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>
                    <p><strong>Emri:</strong> {{ $o->user->name }}</p>
                    <p><strong>Phone:</strong> {{ $o->phone }}</p>
                    <p><strong>Address:</strong> {{ $o->address }}, {{ $o->city }}, {{ $o->zip }}, {{ $o->country }}</p>
                </td>
                <td>{{ $o->products->count() }}</td>
                <td>{{ $o->notes }}</td>
                <td>
                    <form action="{{ route('order.destroy', $o->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('A jeni i sigurt qe deshironi ta fshini')">Fshij</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>Nuk ka porosi për të shfaqur.</p>
@endif

</body>
</html>
