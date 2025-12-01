<div class="fixed top-0 flex justify-between items-center space-x-4 p-4 w-screen h-20 bg-white drop-shadow-lg z-10 border-b-4 border-blue-500">
    <div class="flex flex-row justify-center items-center space-x-8">
        <a href="/">
            <img src="{{ asset('img/icon.png') }}" alt="Logo" class="h-16 transition duration-300 ease-in-out hover:scale-105">
        </a>
        @if (auth()->user())
            <a href="{{route('profil')}}">
                <b class="capitalize text-2xl text-blue-700 hover:text-blue-500 transition duration-300 ease-in-out">Hello {{auth()->user()->name}}</b>
            </a>  
        @else
        <a href={{route("registrasi")}} class="bg-green-600 px-6 py-2 rounded-md text-center text-white font-semibold shadow-md hover:bg-blue-700 transition duration-300 ease-in-out">Daftar</a>
            <a href={{route("userLogin")}} class="bg-blue-600 px-6 py-2 rounded-md text-center text-white font-semibold shadow-md hover:bg-blue-700 transition duration-300 ease-in-out">Login</a>
        @endif
    </div>
    <div class="space-x-8 text-xl mr-6 font-medium">
        
        <a href="/" 
           class="
             @if(request()->routeIs('dashboard')) 
               text-blue-500 font-bold border-b-2 border-blue-500 
             @else 
               text-gray-700 hover:text-blue-500 transition duration-300 ease-in-out pb-1 hover:border-b-2 
             @endif
           ">
           Home
        </a>

        <a href="{{ route('cuaca') }}" 
           class="
             @if(request()->routeIs('cuaca')) 
               text-blue-500 font-bold border-b-2 border-blue-500 
             @else 
               text-gray-700 hover:text-blue-500 transition duration-300 ease-in-out pb-1 hover:border-b-2 
             @endif
           ">
           Cuaca
        </a>

        <a href="{{ route('gempaTerbaru') }}" 
           class="
             @if(request()->routeIs('gempaTerbaru')) 
               text-blue-500 font-bold border-b-2 border-blue-500 
             @else 
               text-gray-700 hover:text-blue-500 transition duration-300 ease-in-out pb-1 hover:border-b-2 
             @endif
           ">
           Gempa
        </a>
        
    </div>
</div>