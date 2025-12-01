<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900">

  <form action="" method="GET">
  <div class="flex flex-row justify-evenly items-center mt-10">
      <div class="w-fit flex flex-row justify-center">
        <input type="search" name="search" id="" class="w-100 h-10 bg-gray-700 px-5 text-gray-900 border rounded-tl-full rounded-bl-full border-blue-600 focus:outline-none focus:bg-gray-400" placeholder="Search books by title... " value="{{ request('search') }}">
        <button class=" h-10 bg-blue-600 text-white px-5 cursor-pointer hover:bg-blue-700 transition border rounded-tr-full rounded-br-full border-blue-600">Cari</button>
      </div>
      <a href="books/create" class="text-black bg-gray-200 rounded-full px-5 py-2">Add New+</a>
    </div>
  </form>

  
<div class="flex flex-wrap gap-4 p-6 h-fit mt-20 justify-center items-center">
  
  <div class=" bg-white max-w-70 max-h-100 rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold mb-2">Judul</h2>
    <div class="flex flex-row justify-between mb-3">
      <p>Penulis</p>
      <p>Penerbit</p>
    </div>
    <p class="text-gray-600">{{ Str::limit("Ini adalah isi card ketiga. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti non reiciendis dolores consectetur eligendi doloribus nulla laudantium sapiente, soluta doloremque. Sit temporibus deleniti vel nostrum a? Quisquam laborum blanditiis facere?", 150) }}</p>
    <div class="flex flex-row justify-end space-x-5">
      <form action=""    method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button class="text-red-500">Hapus</button>
      </form>
      <a href="books/" class="text-blue-500">Edit</a>
    </div>
  </div>
  <div class=" bg-white max-w-70 max-h-100 rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold mb-2">Judul</h2>
    <div class="flex flex-row justify-between mb-3">
      <p>Penulis</p>
      <p>Penerbit</p>
    </div>
    <p class="text-gray-600">{{ Str::limit("Ini adalah isi card ketiga. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti non reiciendis dolores consectetur eligendi doloribus nulla laudantium sapiente, soluta doloremque. Sit temporibus deleniti vel nostrum a? Quisquam laborum blanditiis facere?", 150) }}</p>
    <div class="flex flex-row justify-end space-x-5">
      <form action=""    method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button class="text-red-500">Hapus</button>
      </form>
      <a href="books/" class="text-blue-500">Edit</a>
    </div>
  </div>
  <div class=" bg-white max-w-70 max-h-100 rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold mb-2">Judul</h2>
    <div class="flex flex-row justify-between mb-3">
      <p>Penulis</p>
      <p>Penerbit</p>
    </div>
    <p class="text-gray-600">{{ Str::limit("Ini adalah isi card ketiga. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti non reiciendis dolores consectetur eligendi doloribus nulla laudantium sapiente, soluta doloremque. Sit temporibus deleniti vel nostrum a? Quisquam laborum blanditiis facere?", 150) }}</p>
    <div class="flex flex-row justify-end space-x-5">
      <form action=""    method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button class="text-red-500">Hapus</button>
      </form>
      <a href="books/" class="text-blue-500">Edit</a>
    </div>
  </div>
  <div class=" bg-white max-w-70 max-h-100 rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold mb-2">Judul</h2>
    <div class="flex flex-row justify-between mb-3">
      <p>Penulis</p>
      <p>Penerbit</p>
    </div>
    <p class="text-gray-600">{{ Str::limit("Ini adalah isi card ketiga. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti non reiciendis dolores consectetur eligendi doloribus nulla laudantium sapiente, soluta doloremque. Sit temporibus deleniti vel nostrum a? Quisquam laborum blanditiis facere?", 150) }}</p>
    <div class="flex flex-row justify-end space-x-5">
      <form action=""    method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button class="text-red-500">Hapus</button>
      </form>
      <a href="books/" class="text-blue-500">Edit</a>
    </div>
  </div>
</div>


</body>
</html>