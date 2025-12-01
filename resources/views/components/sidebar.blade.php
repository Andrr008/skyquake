<aside class="md:w-64 w-40 bg-gray-800 text-white flex-shrink-0 fixed h-[100%]">
    <div class="p-6">
        <h1 class="text-2xl font-bold border-b border-gray-700 pb-4 mb-6">Admin Panel</h1>
    </div>
    
    <nav class="space-y-10 px-4">
        <a href="{{route('admin.dashboard')}}" class="flex items-center p-3 rounded-lg text-white font-medium transition duration-200 shadow-md {{request()->routeIs('admin.dashboard')? 'bg-blue-600':'bg-transparent'}}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.414L16.586 7A2 2 0 0117 8.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 4a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
            </svg>
            Berita
        </a>
        <a href="{{route('admin.post')}}" class="flex items-center p-3 rounded-lg bg-blue-600 text-white font-medium transition duration-200 shadow-md {{request()->routeIs('admin.post')? 'bg-blue-600':'bg-transparent'}}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.414L16.586 7A2 2 0 0117 8.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 4a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
            </svg>
            Posting
        </a>
        {{-- <a href="{{route('admin.game')}}" class="flex items-center p-3 rounded-lg bg-blue-600 text-white font-medium transition duration-200 shadow-md {{request()->routeIs('admin.game')? 'bg-blue-600':'bg-transparent'}}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.414L16.586 7A2 2 0 0117 8.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 4a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
            </svg>
            Game
        </a> --}}
        {{-- <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sequi ipsum nobis numquam porro quidem veniam quam commodi ducimus tenetur, accusamus atque excepturi unde officia reprehenderit quia omnis soluta. Dolores, odit. Lorem ipsum dolor sit amet consectetur adipisicing elit. Omnis suscipit eius repellat recusandae minima perspiciatis! Harum quis omnis qui, corporis adipisci dolores animi pariatur facere cupiditate unde earum assumenda iusto.

            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Optio at architecto laborum deserunt modi hic, accusamus vel similique doloremque laudantium fugit ab veritatis rerum dolore tenetur minus impedit, vitae sunt? Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, eligendi? A veritatis reprehenderit quas nemo id facere consequuntur molestiae impedit vel, deleniti et, sunt asperiores! Aliquid suscipit nesciunt ea soluta.

            Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur dolor quidem voluptatibus distinctio ducimus culpa veniam perspiciatis qui voluptatem error architecto saepe cum consequuntur quo repellendus at, excepturi minima deserunt! Lorem ipsum dolor sit amet consectetur adipisicing elit. Sapiente ab tempore reprehenderit perspiciatis ducimus, optio rerum ipsum eveniet soluta doloribus eligendi repellat, ipsa minima id, libero voluptate aperiam? Magnam, nisi.
        </p> --}}
    </nav>
</aside>

<!-- Tambahkan margin kiri sesuai lebar sidebar -->
<div class="md:ml-64 ml-40 flex-1 flex flex-col overflow-hidden">

    <header class="flex items-center justify-between bg-white shadow-md p-4 sm:p-6">
        <h2 class="text-xl font-semibold text-gray-800">Post Management</h2>
        
        <div class="flex items-center space-x-4">
            <span class="text-gray-600 text-sm hidden sm:block">Hello, {{auth()->user()->name}}</span>
            <a href="{{route('profil')}}" class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">🤪</a>
        </div>
    </header>

    <main class="relative flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6">
        {{ $slot }}
    </main>

</div>
