<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cek Kinerja (9-Box Matrix)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('cek-kinerja.process') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hasil Kerja</label>
                        <select name="hasil_kerja" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="dibawah ekspektasi" {{ old('hasil_kerja') == 'dibawah ekspektasi' ? 'selected' : '' }}>Dibawah Ekspektasi</option>
                            <option value="sesuai ekspektasi" {{ old('hasil_kerja') == 'sesuai ekspektasi' ? 'selected' : '' }}>Sesuai Ekspektasi</option>
                            <option value="diatas ekspektasi" {{ old('hasil_kerja') == 'diatas ekspektasi' ? 'selected' : '' }}>Diatas Ekspektasi</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Perilaku</label>
                        <select name="perilaku" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="dibawah ekspektasi" {{ old('perilaku') == 'dibawah ekspektasi' ? 'selected' : '' }}>Dibawah Ekspektasi</option>
                            <option value="sesuai ekspektasi" {{ old('perilaku') == 'sesuai ekspektasi' ? 'selected' : '' }}>Sesuai Ekspektasi</option>
                            <option value="diatas ekspektasi" {{ old('perilaku') == 'diatas ekspektasi' ? 'selected' : '' }}>Diatas Ekspektasi</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700 transition">
                        Cek Predikat
                    </button>
                </form>

                @if(session('hasil_predikat'))
                    <div class="mt-8 border-t pt-6 text-center">
                        <p class="text-sm text-gray-500">
                            Hasil Predikat Anda untuk hasil kinerja 
                            <span class="font-bold capitalize">{{ session('hasil_predikat.1') }}</span>
                            dan perilaku 
                            <span class="font-bold capitalize">{{ session('hasil_predikat.2') }}</span>
                            adalah:
                        </p>
                        
                        @php
                            $res = session('hasil_predikat.0');
                            $color = str_contains($res, 'Baik') ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100';
                            if(str_contains($res, 'Butuh')) $color = 'text-yellow-600 bg-yellow-100';
                        @endphp

                        <div class="mt-2 inline-block px-6 py-3 rounded-lg text-2xl font-extrabold {{ $color }}">
                            {{ $res }}
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>