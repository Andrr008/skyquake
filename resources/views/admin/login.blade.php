<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-blue-200 flex flex-col space-y-10 items-center justify-center min-h-screen">

    @if (session('message'))
      <div class="w-1/2 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow-md" role="alert">
          {{ session('message') }}
      </div>
    @endif

    <div class="w-full max-w-md">
        <div class="bg-white shadow-lg rounded-lg px-8 pt-6 pb-8 mb-4">
            <a href="/" class="text-blue-500">Kembali</a>
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-gray-800">Admin Login</h1>
            </div>
            <form action="{{route('adminLogin')}}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email
                    </label>
                    <input 
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                        id="email" 
                        name="email"
                        type="email" 
                        placeholder="Masukkan Email"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                        Password
                    </label>
                    <input 
                        class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 mb-3 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                        id="password"
                        name="password"
                        type="password" 
                        placeholder="********"
                        required
                    >
                    </div>

                <div class="flex items-center justify-between">
                    <button 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded focus:outline-none focus:shadow-outline transition duration-150 ease-in-out w-full" 
                        type="submit"
                    >
                        Masuk
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>