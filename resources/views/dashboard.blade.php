<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div id="toast" class="hidden fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow-lg transition-opacity duration-300">
                        Status berhasil diperbarui!
                    </div>
                    <div class="flex border-b border-gray-200 mb-6">
                        <button onclick="switchTab('my-logs')" id="tab-my-logs" class="px-4 py-2 text-sm font-medium text-indigo-600 border-b-2 border-indigo-600 focus:outline-none transition-colors">
                            Log Saya
                        </button>
                        
                        @if($subordinateLogs->count() > 0)
                        <button onclick="switchTab('team-logs')" id="tab-team-logs" class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition-colors">
                            Verifikasi Tim <span class="ml-1 bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs">{{ $subordinateLogs->where('status', 'Pending')->count() }}</span>
                        </button>
                        @endif
                    </div>
                    <div id="view-my-logs" class="block">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium">Riwayat Aktivitas</h3>
                            <button onclick="document.getElementById('modalCreate').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                + Tulis Log
                            </button>
                        </div>

                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($myLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $log->activity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $colors = [
                                                    'Pending' => 'bg-yellow-100 text-yellow-800',
                                                    'Disetujui' => 'bg-green-100 text-green-800',
                                                    'Ditolak' => 'bg-red-100 text-red-800'
                                                ];
                                                $class = $colors[$log->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }}">
                                                {{ $log->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada log.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($subordinateLogs->count() > 0)
                    <div id="view-team-logs" class="hidden">
                        <h3 class="text-lg font-medium mb-4">Verifikasi Log Bawahan</h3>
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Staff</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi (Status)</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($subordinateLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-700">
                                            {{ $log->user->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $log->activity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            
                                            <select 
                                                onchange="updateStatus(this, '{{ $log->id }}')"
                                                class="text-xs rounded-full px-3 py-1 font-semibold border-0 focus:ring-2 focus:ring-indigo-500 cursor-pointer shadow-sm
                                                {{ $log->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $log->status == 'Disetujui' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $log->status == 'Ditolak' ? 'bg-red-100 text-red-800' : '' }}"
                                            >
                                                <option value="Pending" {{ $log->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Disetujui" {{ $log->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                                <option value="Ditolak" {{ $log->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            </select>

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <div id="modalCreate" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-medium text-gray-900 text-center">Log Harian Baru</h3>
            <form action="{{ route('logs.store') }}" method="POST" class="mt-4">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Aktivitas</label>
                    <textarea name="activity" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalCreate').classList.add('hidden')" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.getElementById('view-my-logs').classList.add('hidden');
            const teamLogs = document.getElementById('view-team-logs');
            if(teamLogs) teamLogs.classList.add('hidden');

            document.getElementById('tab-my-logs').className = "px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition-colors";
            const tabTeam = document.getElementById('tab-team-logs');
            if(tabTeam) tabTeam.className = "px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition-colors";
            
            document.getElementById('view-' + tabName).classList.remove('hidden');
            document.getElementById('tab-' + tabName).className = "px-4 py-2 text-sm font-medium text-indigo-600 border-b-2 border-indigo-600 focus:outline-none transition-colors";
        }

        async function updateStatus(selectElement, logId) {
            const newStatus = selectElement.value;
            const originalColor = selectElement.className;

            selectElement.className = "text-xs rounded-full px-3 py-1 font-semibold border-0 focus:ring-2 focus:ring-indigo-500 cursor-pointer shadow-sm transition-colors duration-300 ";
            if(newStatus === 'Pending') selectElement.classList.add('bg-yellow-100', 'text-yellow-800');
            else if(newStatus === 'Disetujui') selectElement.classList.add('bg-green-100', 'text-green-800');
            else if(newStatus === 'Ditolak') selectElement.classList.add('bg-red-100', 'text-red-800');

            try {
                const response = await fetch(`/logs/${logId}/verify`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                if (!response.ok) throw new Error('Gagal update');
                
                showToast();

            } catch (error) {
                console.error(error);
                alert("Gagal memperbarui status.");
            }
        }

        function showToast() {
            const toast = document.getElementById('toast');
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }
    </script>
</x-app-layout>