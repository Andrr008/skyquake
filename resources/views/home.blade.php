<x-layout>
  {{-- Hero --}}
  <section class="relative w-full h-screen bg-cover bg-center bg-fixed"
       style="background-image: url('{{ asset('img/blue-sky.jpg') }}'); ">

      <div class="flex w-full h-full bg-black/50 justify-center items-center text-center"
           x-data="{ show: false }" 
           x-init="setTimeout(() => show = true, 300)">
           
                     <h1 class=" fixed   md:text-7xl text-5xl font-extrabold 
            md:max-w-4xl max-w-2xl text-center 
            transition duration-1000 ease-in-out transform bg-gradient-to-b from-yellow-400 to-blue-100
                   hover:bg-gradient-to-b hover:from-red-500 hover:to-indigo-200 
                   bg-clip-text text-transparent md:hover:scale-110" 
            x-show="show"
            x-transition:enter="transition ease-out duration-2500"
            x-transition:enter-start=" translate-y-50 scale-90"
            x-transition:enter-end=" translate-y-0 scale-100">
            Pantauan Cuaca dan Aktivitas Gempa di Indonesia
            {{--  --}}
</h1>
      </div>
  </section>

    <section class="relative w-full bg-white">
      <div class="flex md:flex-row flex-col items-center justify-center mb-20">
      <img src="{{ asset('img/icon.png') }}" alt="" srcset="" class="w-1/2 md:w-1/4 m-10">
      <div class="md:w-1/2 w-5/6 space-y-6 ">
        <h1 class="text-5xl font-bold md:text-start text-center">Pantauan Cuaca!</h1>
        <p>Pantau cuaca dan lihat ramalan cuaca setiap tiga jam kedepan dengan akurat menggunakan kode wilayah tingkat VI pada halaman <a class="text-blue-700 underline" href="{{ route('cuaca') }}">cuaca</a>. Anda akan mendapat informasi berupa data suhu, kelembapan, visibilitas dan kecepatan angin dengan user interface yang nyaman.</p>
      </div>
    </div>

    <div class="flex md:flex-row flex-col-reverse items-center justify-center mb-20">
      <div class="md:w-1/2 w-5/6 space-y-6 ">
        <h1 class="text-5xl font-bold md:text-start text-center">Pantauan Gempa!</h1>
        <p>Pantau aktivitas gempa terkini di Indonesia dengan akurat pada halaman <a class="text-blue-700 underline" href="{{ route('gempaDirasakan') }}">gempa</a>. Anda akan mendapat informasi berupa data lokasi, kedalaman, waktu, dan magnitudo gempa dengan user interface yang nyaman.</p>
      </div>
      <img src="{{ asset('img/gempa.jpg') }}" alt="" srcset="" class="w-1/2 md:w-1/4 m-10">
    </div>

<x-footer></x-footer>
</section>
    
    <p>
    </p>
</section> 
  </x-layout>
</h1>