<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Other Tools') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Hello World Logic Generator</h3>
                    <p class="text-sm text-gray-500">
                        Masukkan angka N. Output akan mencetak angka 1 sampai N, dengan ketentuan:
                        <ul class="list-disc ml-5 mt-1">
                            <li>Kelipatan 4 ganti jadi "hello"</li>
                            <li>Kelipatan 5 ganti jadi "world"</li>
                            <li>Kelipatan 4 & 5 ganti jadi "helloworld"</li>
                        </ul>
                    </p>
                </div>

                <form action="{{ route('tools') }}" method="POST" class="flex gap-4 items-end mb-6">
                    @csrf
                    <div class="flex-1 max-w-xs">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Masukkan Nilai N</label>
                        <input type="number" name="n" value="{{ $n ?? '' }}" min="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Generate
                    </button>
                </form>

                @if(isset($result))
                    <div class="bg-gray-100 p-4 rounded-lg border border-gray-200">
                        <h4 class="text-sm font-bold text-gray-700 mb-2 uppercase">Output:</h4>
                        <p class="font-mono text-gray-800 break-words leading-relaxed text-lg">
                            {{ $result }}
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>