<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div id="login-section" class="flex justify-center items-center h-screen">
        <div class="bg-white p-8 rounded shadow-md w-96">
            <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Login Sistem</h2>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="Masukkan Email">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="Masukkan Password">
            </div>
            <button onclick="login()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">
                Masuk
            </button>
            <p id="login-pesan" class="text-red-500 text-sm mt-4 text-center"></p>
        </div>
    </div>

    <div id="dashboard-section" class="hidden container mx-auto p-8">
        <div class="flex justify-between items-center mb-8 bg-white p-4 rounded shadow">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Mahasiswa</h1>
                <p class="text-sm text-gray-500">Anda login sebagai: <span id="user-role" class="font-bold text-blue-600 uppercase"></span></p>
            </div>
            <button onclick="logout()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Logout
            </button>
        </div>

        <div id="admin-panel" class="hidden bg-white p-6 rounded shadow mb-8 border-l-4 border-blue-500">
            <h2 id="judul-form" class="text-xl font-bold mb-4">Panel Admin: Tambah Mahasiswa</h2>
            <input type="hidden" id="edit-id" value="">
            
            <div class="grid grid-cols-4 gap-4">
                <input type="text" id="nim" placeholder="NIM" class="border rounded p-2">
                <input type="text" id="nama" placeholder="Nama Lengkap" class="border rounded p-2">
                <input type="text" id="prodi" placeholder="Program Studi" class="border rounded p-2">
                <input type="number" id="angkatan" placeholder="Angkatan (Misal: 2024)" class="border rounded p-2">
            </div>
            <div class="mt-4 flex gap-2">
                <button id="btn-simpan" onclick="simpanData()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Data
                </button>
                <button id="btn-batal" onclick="batalEdit()" class="hidden bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Batal Edit
                </button>
            </div>
            <p id="pesan-form" class="mt-2 text-sm"></p>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NIM</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Prodi</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Angkatan</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-mahasiswa">
                    </tbody>
            </table>
        </div>
    </div>

    <script>
        window.onload = function() {
            if (localStorage.getItem('jwt_token')) {
                tampilkanDashboard();
            }
        };

        async function login() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const pesan = document.getElementById('login-pesan');

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: email, password: password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('jwt_token', data.token);
                    localStorage.setItem('user_role', data.role);
                    tampilkanDashboard();
                } else {
                    pesan.innerText = data.error || 'Login gagal, periksa data Anda.';
                }
            } catch (error) {
                pesan.innerText = 'Terjadi kesalahan pada server.';
            }
        }

        function tampilkanDashboard() {
            document.getElementById('login-section').classList.add('hidden');
            document.getElementById('dashboard-section').classList.remove('hidden');
            
            const role = localStorage.getItem('user_role');
            document.getElementById('user-role').innerText = role;

            if (role === 'admin') {
                document.getElementById('admin-panel').classList.remove('hidden');
            } else {
                document.getElementById('admin-panel').classList.add('hidden');
            }

            ambilDataMahasiswa();
        }

        function logout() {
            localStorage.removeItem('jwt_token');
            localStorage.removeItem('user_role');
            document.getElementById('dashboard-section').classList.add('hidden');
            document.getElementById('login-section').classList.remove('hidden');
            document.getElementById('email').value = '';
            document.getElementById('password').value = '';
        }

        // --- FUNGSI CRUD ---

        // 1. READ (Melihat Data)
        async function ambilDataMahasiswa() {
            const token = localStorage.getItem('jwt_token');
            const role = localStorage.getItem('user_role');
            const tabel = document.getElementById('tabel-mahasiswa');
            tabel.innerHTML = '<tr><td colspan="5" class="text-center py-4">Memuat data...</td></tr>';

            try {
                const response = await fetch('/api/mahasiswa', {
                    method: 'GET',
                    headers: { 'Authorization': 'Bearer ' + token }
                });

                if (response.status === 401) {
                    logout();
                    return;
                }

                const mahasiswas = await response.json();
                tabel.innerHTML = '';

                mahasiswas.forEach(mhs => {
                    // Tombol aksi hanya muncul jika login sebagai admin
                    let aksiHtml = '';
                    if (role === 'admin') {
                        aksiHtml = `
                            <button onclick="siapkanEdit(${mhs.id}, '${mhs.nim}', '${mhs.nama_lengkap}', '${mhs.program_studi}', '${mhs.angkatan}')" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs mr-2">Edit</button>
                            <button onclick="hapusMahasiswa(${mhs.id})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        `;
                    } else {
                        aksiHtml = `<span class="text-gray-400 italic">Hanya baca</span>`;
                    }

                    tabel.innerHTML += `
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">${mhs.nim}</td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">${mhs.nama_lengkap}</td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">${mhs.program_studi}</td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">${mhs.angkatan}</td>
                            <td class="px-5 py-5 border-b border-gray-200 text-sm">${aksiHtml}</td>
                        </tr>
                    `;
                });
            } catch (error) {
                tabel.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-red-500">Gagal mengambil data.</td></tr>';
            }
        }

        // 2. CREATE & UPDATE (Menyimpan Data Baru atau Hasil Edit)
        async function simpanData() {
            const token = localStorage.getItem('jwt_token');
            const pesan = document.getElementById('pesan-form');
            const editId = document.getElementById('edit-id').value;
            
            const dataInput = {
                nim: document.getElementById('nim').value,
                nama_lengkap: document.getElementById('nama').value,
                program_studi: document.getElementById('prodi').value,
                angkatan: document.getElementById('angkatan').value
            };

            // Tentukan apakah ini proses Tambah Baru (POST) atau Edit/Update (PUT)
            let url = '/api/mahasiswa';
            let method = 'POST';

            if (editId) {
                url = '/api/mahasiswa/' + editId;
                method = 'PUT';
            }

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify(dataInput)
                });

                if (response.ok) {
                    pesan.innerText = editId ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!';
                    pesan.className = 'mt-2 text-sm text-green-500';
                    ambilDataMahasiswa(); // Segarkan tabel
                    batalEdit(); // Kembalikan form ke keadaan semula
                } else {
                    pesan.innerText = 'Gagal: Periksa kembali isian Anda.';
                    pesan.className = 'mt-2 text-sm text-red-500';
                }
            } catch (error) {
                pesan.innerText = 'Terjadi kesalahan jaringan.';
                pesan.className = 'mt-2 text-sm text-red-500';
            }
        }

        // 3. DELETE (Menghapus Data)
        async function hapusMahasiswa(id) {
            // Kotak dialog konfirmasi sebelum menghapus
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) return;

            const token = localStorage.getItem('jwt_token');
            try {
                const response = await fetch('/api/mahasiswa/' + id, {
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + token }
                });

                if (response.ok) {
                    ambilDataMahasiswa(); // Segarkan tabel otomatis setelah dihapus
                } else {
                    alert('Gagal menghapus data.');
                }
            } catch (error) {
                alert('Terjadi kesalahan jaringan.');
            }
        }

        // --- FUNGSI BANTUAN UNTUK FORM EDIT ---
        
        // Memasukkan data dari tabel ke dalam form saat tombol Edit ditekan
        function siapkanEdit(id, nim, nama, prodi, angkatan) {
            document.getElementById('judul-form').innerText = 'Panel Admin: Edit Mahasiswa';
            document.getElementById('edit-id').value = id;
            document.getElementById('nim').value = nim;
            document.getElementById('nama').value = nama;
            document.getElementById('prodi').value = prodi;
            document.getElementById('angkatan').value = angkatan;

            // Ubah tombol
            document.getElementById('btn-simpan').innerText = 'Update Data';
            document.getElementById('btn-simpan').classList.replace('bg-green-500', 'bg-yellow-500');
            document.getElementById('btn-simpan').classList.replace('hover:bg-green-700', 'hover:bg-yellow-600');
            document.getElementById('btn-batal').classList.remove('hidden');
            
            document.getElementById('pesan-form').innerText = ''; // Bersihkan pesan
        }

        // Membatalkan proses edit dan membersihkan form
        function batalEdit() {
            document.getElementById('judul-form').innerText = 'Panel Admin: Tambah Mahasiswa';
            document.getElementById('edit-id').value = '';
            document.getElementById('nim').value = '';
            document.getElementById('nama').value = '';
            document.getElementById('prodi').value = '';
            document.getElementById('angkatan').value = '';

            // Kembalikan tombol seperti semula
            document.getElementById('btn-simpan').innerText = 'Simpan Data';
            document.getElementById('btn-simpan').classList.replace('bg-yellow-500', 'bg-green-500');
            document.getElementById('btn-simpan').classList.replace('hover:bg-yellow-600', 'hover:bg-green-700');
            document.getElementById('btn-batal').classList.add('hidden');
        }
    </script>
</body>
</html>