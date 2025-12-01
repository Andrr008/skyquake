<x-layout>
    <div class="flex flex-row w-full">
        <div class=" bg-gray-800 text-white px-5 py-2 m-5 rounded-full">
            <a href="/">Gempa Terbaru</a>
        </div>
        <div class=" bg-white px-5 py-2 m-5 rounded-full hover:bg-gray-200">
            <a href="{{route('gempaDirasakan')}}">Gempa Dirasakan</a>
        </div>
        <div class=" bg-white px-5 py-2 m-5 rounded-full hover:bg-gray-200">
            <a href="{{route('gempalimaMagnitude')}}">Gempa M 5.0+</a>
        </div>
    </div>

<div x-data="gempa()" x-init="fetchhata()" class="flex md:flex-row flex-col mx-10 space-y-20 md:space-x-20 justify-center items-center mb-30">
    <img :src="'https://static.bmkg.go.id/' + data.Shakemap" alt="Shakemap" class="md:w-1/3 w-3/5">
    <table class=" border rounded-lg text-white border-gray-400 bg-gray-900 border-spacing-2 border-separate">
        <thead>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Magnitude</th>
                <th class="border border-gray-300 px-20 py-10 font-light" x-text="data.Magnitude"></th>
            </tr>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Tanggal / Jam</th>
                <th class="border border-gray-300 px-20 py-10 font-light"><span x-text="data.Tanggal"></span> / <span x-text="data.Jam"></span></th>
            </tr>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Kedalaman</th>
                <th class="border border-gray-300 px-20 py-10 font-light" x-text="data.Kedalaman"></th>
            </tr>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Lintang / Bujur</th>
                <th class="border border-gray-300 px-20 py-10 font-light"><span x-text="data.Lintang"></span> / <span x-text="data.Bujur"></span></th>
            </tr>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Wilayah</th>
                <th class="border border-gray-300 px-20 py-10 font-light" x-text="data.Wilayah"></th>
            </tr>
            <tr class="">
                <th class="border border-gray-300 px-20 py-10">Dirasakan</th>
                <th class="border border-gray-300 px-20 py-10 font-light" x-text="data.Dirasakan"></th>
            </tr>
        </thead>
    </table>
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
                    fetch('{{route('api.gempa.terbaru')}}')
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