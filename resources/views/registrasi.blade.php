<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite('resources/css/app.css')
  <title>Registrasi</title>
</head>
<body class="bg-blue-200 flex items-center justify-center min-h-screen">

  <!-- Wrapper utama agar alert dan card sejajar vertikal -->
  <div class="w-full max-w-md flex flex-col items-center space-y-4">

      {{-- Alert Message --}}
      @if (session('message'))
          <div class="w-full bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow-md text-center" role="alert">
              {{ session('message') }}
          </div>
      @endif

      {{-- Card Registrasi --}}
      <div class="w-full bg-white shadow-lg rounded-xl p-8 md:p-10">
          <a href="/" class="text-blue-500">kembali</a>
          <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Buat Akun Baru</h2>

          <form method="POST" action="{{ route('userRegist') }}">
              @csrf

              {{-- Field: Nama --}}
              <div class="mb-5">
                  <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                  <input type="text" id="name" name="name"
                         class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror"
                         value="{{ old('name') }}" required autocomplete="name" autofocus>
                  @error('name')
                      <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                  @enderror
              </div>

              {{-- Field: Email --}}
              <div class="mb-5">
                  <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                  <input type="email" id="email" name="email"
                         class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @enderror"
                         value="{{ old('email') }}" required autocomplete="email">
                  @error('email')
                      <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                  @enderror
              </div>

              {{-- Field: Kata Sandi --}}
              <div class="mb-5">
                  <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                  <input type="password" id="password" name="password"
                         class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('password') border-red-500 @enderror"
                         required autocomplete="new-password">
                  @error('password')
                      <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                  @enderror
              </div>

              {{-- Tombol Daftar --}}
              <div>
                  <button type="submit"
                          class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                      Daftar
                  </button>
              </div>
          </form>
      </div>

      <p class="mt-4 text-center text-sm text-gray-600">
          Sudah punya akun?
          @if (Route::has('login'))
              <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                  Masuk di sini
              </a>
          @endif
      </p>
  </div>

</body>
</html>
