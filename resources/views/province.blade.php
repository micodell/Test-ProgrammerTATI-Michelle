<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Provinsi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="form-title" class="text-lg font-medium text-gray-900">Tambah Provinsi</h3>
                </div>
                
                <div class="flex flex-col md:flex-row gap-4 items-end">
                    <input type="hidden" id="current_id">

                    <div class="w-full md:w-1/4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode (ID)</label>
                        <input type="text" inputmode="numeric" id="id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 31">
                    </div>

                    <div class="w-full md:w-2/4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Provinsi</label>
                        <input type="text" id="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: DKI Jakarta">
                    </div>
                    
                    <div class="w-full md:w-auto flex gap-2">
                        <button id="btn-save" onclick="saveData()" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 transition">
                            Simpan
                        </button>
                        <button id="btn-update" onclick="updateData()" class="hidden px-4 py-2 bg-green-600 text-white font-semibold rounded-md hover:bg-green-700 transition">
                            Update
                        </button>
                        <button id="btn-cancel" onclick="resetForm()" class="hidden px-4 py-2 bg-gray-500 text-white font-semibold rounded-md hover:bg-gray-600 transition">
                            Batal
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Provinsi</h3>
                        <button onclick="toggleSort()" id="sort-btn" class="group flex items-center px-4 py-0 border rounded-full transition-all duration-300 ease-in-out cursor-pointer hover:shadow-md select-none bg-indigo-50 border-indigo-200">
                            <span id="sort-label" class="text-sm font-bold text-indigo-700">ID</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 text-gray-400 group-hover:text-gray-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Provinsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-48">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="table-body" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const API_URL = '/api/provinsi'; 
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentSortMode = 'id';

        function toggleSort() {
            currentSortMode = (currentSortMode === 'id') ? 'name' : 'id';
            updateToggleUI();
            loadProvinces();
        }

        function updateToggleUI() {
            const btn = document.getElementById('sort-btn');
            const label = document.getElementById('sort-label');

            if (currentSortMode === 'id') {
                label.innerText = "KODE";
            } else {
                label.innerText = "NAMA";
            }
        }

        async function loadProvinces() {
            try {
                let response = await fetch(API_URL);
                if (!response.ok) throw new Error('Gagal mengambil data');
                
                let data = await response.json();
                let html = '';
                
                if (currentSortMode === 'name') {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                } else {
                    data.sort((a, b) => a.id - b.id);
                }

                if(data.length === 0) {
                    html = '<tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data provinsi.</td></tr>';
                } else {
                    data.forEach(p => {
                        html += `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${p.id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${p.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition text-xs font-semibold mr-2" 
                                        onclick="editMode('${p.id}', '${p.name}')">Edit</button>
                                    <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition text-xs font-semibold" 
                                        onclick="deleteProvince('${p.id}')">Hapus</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                document.getElementById('table-body').innerHTML = html;
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('table-body').innerHTML = '<tr><td colspan="3" class="text-center py-4 text-red-500">Gagal memuat data API.</td></tr>';
            }
        }

        updateToggleUI();
        loadProvinces();

        async function saveData() {
            let id = document.getElementById('id').value;
            let name = document.getElementById('name').value;

            if(!id || !name) { alert("Data tidak boleh kosong!"); return; }
            try {
                await fetch(API_URL, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ id: id, name: name })
                });
                resetForm();
                loadProvinces();
            } catch (error) {
                alert("Gagal menyimpan data.");
            }
        }


        function editMode(id, name) {
            document.getElementById('id').value = id;
            document.getElementById('name').value = name;
            document.getElementById('current_id').value = id;

            document.getElementById('form-title').innerText = "Edit Provinsi";
            document.getElementById('btn-save').classList.add('hidden');   
            document.getElementById('btn-update').classList.remove('hidden'); 
            document.getElementById('btn-cancel').classList.remove('hidden'); 
            
            document.getElementById('name').focus();
        }


        async function updateData() {
            let originalId = document.getElementById('current_id').value;
            let newId = document.getElementById('id').value;
            let newName = document.getElementById('name').value;

            try {
                await fetch(`${API_URL}/${originalId}`, {
                    method: 'PUT',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    body: JSON.stringify({ id: newId, name: newName }) 
                });
                resetForm();
                loadProvinces();
            } catch (error) {
                alert("Gagal update data.");
            }
        }

        // 5. DELETE
        async function deleteProvince(id) {
            if(confirm('Yakin hapus data ini?')) {
                try {
                    await fetch(`${API_URL}/${id}`, { 
                        method: 'DELETE',
                        headers: { 
                            'X-CSRF-TOKEN': csrfToken 
                        }
                    });
                    loadProvinces();
                } catch (error) {
                    alert("Gagal menghapus data.");
                }
            }
        }


        function resetForm() {
            document.getElementById('id').value = '';
            document.getElementById('name').value = '';
            document.getElementById('current_id').value = '';

            document.getElementById('form-title').innerText = "Tambah Provinsi";
            document.getElementById('btn-save').classList.remove('hidden');
            document.getElementById('btn-update').classList.add('hidden');
            document.getElementById('btn-cancel').classList.add('hidden');
        }

        loadProvinces();
    </script>
</x-app-layout>