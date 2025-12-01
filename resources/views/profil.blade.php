<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    @vite('resources/css/app.css')
    <style>
        /* Style kustom untuk avatar gradient */
        .gradient-avatar {
            /* Membuat latar belakang gradient melingkar */
            background: radial-gradient(circle, rgba(236,72,153,1) 0%, rgba(99,102,241,1) 100%);
            /* Mengatur border luar */
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.1);
        }
        /* Style untuk garis bawah input */
        .input-line {
            border-bottom: 1px solid #4a5568; /* Warna abu-abu gelap untuk garis bawah */
            padding-bottom: 0.5rem;
        }
    </style>
</head>
<body class="bg-blue-200 text-white min-h-screen p-4 sm:p-8">
    @if (session('message'))
    <div class="bg-green-500 text-white p-2 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    <div class="max-w-3xl mx-auto">
        
        <div class="bg-gray-800  p-6 sm:p-10 rounded-xl shadow-2xl relative">
            
            <a href="javascript:history.back()" class="absolute top-4 right-4 bg-gray-700 hover:bg-gray-600 p-2 rounded-full transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>

            <h2 class="text-3xl font-semibold mb-8 border-b border-gray-700 pb-4">{{auth()->user()->name}}</h2>
            
            <form method="POST" action="{{ route('update') }}">
                    @csrf
                    @method('PUT')

                <div class="space-y-8 mb-10">
                    
                    <div>
                        <label class="block text-gray-400 text-base mb-1">Username</label>
                        <input 
                            name="name"
                            type="text" 
                            value="{{auth()->user()->name}}" 
                            class="w-full bg-transparent text-white focus:outline-none input-line"
                        >
                    </div>

                    <div>
                        <label class="block text-gray-400 text-base mb-1">Email</label>
                        <input 
                            type="email" 
                            name="email"
                            value="{{auth()->user()->email}}" 
                            class="w-full bg-transparent text-white focus:outline-none input-line"
                        >
                    </div>

                    <div>
                        <label class="block text-gray-400 text-base mb-1">password</label>
                        <input 
                            name="password"
                            type="password" 
                            {{-- value="{{auth()->user()->email}}"  --}}
                            placeholder="{{ str_repeat('*', 8) }}"
                            class="w-full bg-transparent text-white focus:outline-none input-line"
                        >
                    </div>

                </div>

                <div class="flex justify-between space-x-4">
                    <p>Change Your Credentials</p>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
                        Save
                    </button>
                </div>
            </form>
        </div>
        
        <div class="mt-8 flex justify-between items-center w-full">
            <form action="{{ route('destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-6 rounded-lg transition duration-200 shadow-xl">
                    Delete your Account
                </button>
            </form>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                    Log Out
                </button>
            </form>
        </div>
    </div>

</body>
</html>