<x-layout>
    <div class="flex flex-row w-full">
        <div class=" bg-white px-5 py-2 m-5 rounded-full hover:bg-gray-200">
            <a href="{{route('gempaTerbaru')}}">Gempa Terbaru</a>
        </div>
        <div class=" bg-white px-5 py-2 m-5 rounded-full hover:bg-gray-200">
            <a href="{{route('gempaDirasakan')}}">Gempa Dirasakan</a>
        </div>
        <div class=" bg-gray-800 text-white px-5 py-2 m-5 rounded-full">
            <a href="{{route('gempalimaMagnitude')}}">Gempa M 5.0+</a>
        </div>
    </div>

    <div x-data="gempa()" x-init="fetchhata()" class="flex flex-wrap justify-center items-center mb-20">
        <template x-if ="loading">
            <p class="font-bold text-4xl">Loading...</p>
        </template>
        <template x-if ="error">
            <p>Error to get data</p>
        </template>
        <template x-if="!loading && !error">
            <template x-for="(gempa, i) in data" :key="i">
                <div class="bg-white rounded-xl shadow-lg p-6 max-w-sm w-full mx-5 my-5 flex flex-col justify-between h-[250px] overflow-y-scroll scrollbar-hide hover:scale-110 transition duration-300 hover:shadow-[0_0_40px_white]">
                    <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2">
                        <span class="text-3xl font-bold text-red-600" x-text="gempa.Magnitude"></span>
                        <div class="text-xs text-gray-500">
                            <span class="block">SR</span>
                            <span class="block">Skala Richter</span>
                        </div>
                        </div>
                        <div class="text-right">
                        <p class="text-black font-bold text-sm" x-text="gempa.Tanggal"></p>
                        <p class="text-gray-500 text-sm" x-text="gempa.Jam"></p>
                        </div>
                    </div>
                    <hr class="border-gray-200 my-4" />
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                        <div>
                        <p class="font-semibold text-gray-900">Kedalaman</p>
                        <p x-text="gempa.Kedalaman"></p>
                        </div>
                        <div>
                        <p class="font-semibold text-gray-900">Lintang/Bujur</p>
                        <p>
                            <span x-text="gempa.Lintang"></span> /
                            <span x-text="gempa.Bujur"></span>
                        </p>
                        </div>
                    </div>
                    </div>
                    <div class="mt-auto">
                    <p class="mt-4 text-sm text-gray-700">
                        <span class="font-semibold text-gray-900">Wilayah:</span>
                        <span x-text="gempa.Wilayah"></span>
                    </p>
                    <p class="mt-2 text-sm text-gray-700">
                        <span class="font-semibold text-gray-900">Potensi:</span>
                        <span x-text="gempa.Potensi"></span>
                    </p>
                    </div>
                </div>
            </template>
        </template>
        </div>
</x-layout>

<script>
        function gempa() {
            return {
                data: [],
                // text: '',
                loading: true,
                error: false,
                fetchhata() {
                    fetch('{{route('api.gempa.limamagnitude')}}')
                        .then(res => res.json())    
                        .then(data => {
                            this.data = data.data;
                            this.loading = false;   
                        })
                        .catch(err => {
                            console.error(err);
                            this.error = true;
                            this.loading = false;
                        });
                }
            }
        }
</script>