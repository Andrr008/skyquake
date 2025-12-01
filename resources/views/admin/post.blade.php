<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Post</title>
    @vite('resources/css/app.css')
    <style>
        /* Mengatur tinggi minimum body agar layout mengisi seluruh layar */
        body {
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex bg-gray-100">

    @if (session('message'))
    <script>
        alert("{{ session('message') }}");
    </script>
    @endif
    <x-sidebar>
        <form action="{{route('post.store')}}" method="POST" enctype="multipart/form-data" 
      class="max-w-3xl mx-auto bg-white p-10 rounded-2xl shadow-lg space-y-6">
    @csrf
    <div>
        <label for="title" class="block text-gray-800 font-semibold text-lg mb-3">Judul Postingan</label>
        <input type="text" name="title" id="title" 
               class="w-full border-2 border-gray-300 rounded-xl p-4 text-lg focus:outline-none focus:ring-4 focus:ring-blue-400" 
               placeholder="Masukkan judul postingan..." required>
    </div>

    <div>
        <label for="caption" class="block text-gray-800 font-semibold text-lg mb-3">Caption</label>
        <textarea name="caption" id="caption" rows="6" 
                  class="w-full border-2 border-gray-300 rounded-xl p-4 text-lg focus:outline-none focus:ring-4 focus:ring-blue-400" 
                  placeholder="Tulis caption di sini..." required></textarea>
    </div>

    <div>
        <label for="image" class="block text-gray-800 font-semibold text-lg mb-3">Gambar (opsional)</label>
        <input type="file" name="file" id="image" 
               class="w-full border-2 border-gray-300 rounded-xl p-4 text-lg text-gray-600 file:mr-5 file:py-3 file:px-6 file:rounded-xl file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition">
    </div>

    <div class="pt-6">
        <button type="submit" 
                class="w-full bg-blue-600 text-white text-lg font-semibold py-3 rounded-xl hover:bg-blue-700 transition">
            Buat Postingan
        </button>
    </div>
</form>

    </x-sidebar>

</body>
</html>