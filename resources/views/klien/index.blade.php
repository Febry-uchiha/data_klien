<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Klien - Laravel 12</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Animasi Modal */
        .modal { transition: opacity 0.3s ease, visibility 0.3s ease; }
        .modal-content { transform: scale(0.95); transition: transform 0.3s ease; }
        .modal.show { opacity: 1; visibility: visible; }
        .modal.show .modal-content { transform: scale(1); }
    </style>
</head>
<body class="text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-lg">K</div>
                    <span class="font-bold text-xl tracking-tight text-slate-800">Data Klien</span>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="openModal('modalTambah')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-plus"></i> Klien Baru
                    </button>
                    <a href="{{ route('logout') }}" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-4 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-2">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-lg mb-6 flex items-center gap-3 animate-pulse">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-50 text-blue-700 border border-blue-200 p-4 rounded-lg mb-6 flex items-center gap-3">
                <i class="fa-solid fa-circle-info"></i> {{ session('info') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-50 text-red-700 border border-red-200 p-4 rounded-lg mb-6">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-10">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="font-bold text-lg text-slate-800">Daftar Klien Aktif</h2>
                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full">{{ $kliens->count() }} Orang</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Profil</th>
                            <th class="px-6 py-4">Alamat & Gender</th>
                            <th class="px-6 py-4">Proyek & Penempatan</th>
                            <th class="px-6 py-4">Tanggal Masuk</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kliens as $k)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($k->foto)
                                        <img src="{{ asset('storage/'.$k->foto) }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 font-bold">
                                            {{ substr($k->nama, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $k->nama }}</div>
                                        <div class="text-xs text-slate-500">ID: #{{ $k->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-semibold {{ $k->jenis_kelamin == 'Laki-laki' ? 'text-blue-600' : 'text-pink-600' }}">
                                        {{ $k->jenis_kelamin }}
                                    </span>
                                    <span class="text-slate-600 truncate max-w-[150px]" title="{{ $k->alamat }}">{{ $k->alamat }}</span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="text-xs"><span class="text-slate-400">Jenis:</span> <span class="font-medium">{{ $k->jenis_klien }}</span></div>
                                    <div class="text-xs"><span class="text-slate-400">Rujuk:</span> <span class="font-medium">{{ $k->rujukan }}</span></div>
                                    <div class="text-xs"><span class="text-slate-400">Posisi:</span> <span class="font-medium">{{ $k->penempatan }}</span></div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                <i class="fa-regular fa-calendar mr-1 text-slate-400"></i> {{ $k->tanggal_masuk }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($k) }})" class="p-2 bg-amber-50 text-amber-600 rounded hover:bg-amber-100 transition border border-amber-200" title="Edit Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <form action="{{ route('klien.update', $k->id) }}" method="POST" onsubmit="return confirm('Apakah klien ini dinyatakan KELUAR dan dipindah ke arsip?')">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="tanggal_keluar" value="{{ date('Y-m-d') }}">
                                        <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded hover:bg-emerald-100 transition border border-emerald-200" title="Nyatakan Keluar">
                                            <i class="fa-solid fa-box-archive"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('klien.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-100 transition border border-red-200" title="Hapus Permanen">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-folder-open text-4xl mb-3"></i>
                                <p>Belum ada data klien.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-slate-100 rounded-xl shadow-inner border border-slate-200 overflow-hidden opacity-90">
            <div class="px-6 py-4 bg-slate-200 border-b border-slate-300 flex justify-between items-center">
                <h2 class="font-bold text-slate-600"><i class="fa-solid fa-history mr-2"></i>Arsip Klien Singgah</h2>
                <span class="text-xs bg-slate-300 px-2 py-1 rounded text-slate-700">{{ $singgahs->count() }} Data</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-200 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Info Proyek</th>
                            <th class="px-6 py-3">Masuk</th>
                            <th class="px-6 py-3">Keluar</th>
                            <th class="px-6 py-3">Durasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-300">
                        @foreach($singgahs as $s)
                        <tr>
                            <td class="px-6 py-3 font-medium">{{ $s->nama }}</td>
                            <td class="px-6 py-3">{{ $s->jenis_klien }} / {{ $s->penempatan }}</td>
                            <td class="px-6 py-3">{{ $s->tanggal_masuk }}</td>
                            <td class="px-6 py-3 font-bold text-red-600">{{ $s->tanggal_keluar }}</td>
                            <td class="px-6 py-3 text-xs italic">
                                {{ \Carbon\Carbon::parse($s->tanggal_masuk)->diffInDays($s->tanggal_keluar) }} Hari
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div id="modalTambah" class="modal fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="modal-content bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-lg text-slate-800">Input Data Klien Baru</h3>
                <button onclick="closeModal('modalTambah')" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
            </div>
            <form action="{{ route('klien.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none bg-white">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Alamat</label>
                            <textarea name="alamat" rows="3" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Foto</label>
                            <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Rujukan</label>
                            <input type="text" name="rujukan" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis Klien</label>
                            <input type="text" name="jenis_klien" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Penempatan</label>
                            <input type="text" name="penempatan" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 border outline-none">
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modalTambah')" class="px-5 py-2.5 rounded-lg text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>


    <div id="modalEdit" class="modal fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="modal-content bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-amber-50">
                <h3 class="font-bold text-lg text-amber-800">Edit Data Klien</h3>
                <button onclick="closeModal('modalEdit')" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
            </div>
            
            <form id="formEdit" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" id="edit_nama" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="edit_jk" class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none bg-white">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Alamat</label>
                            <textarea name="alamat" id="edit_alamat" rows="3" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Ganti Foto (Opsional)</label>
                            <input type="file" name="foto" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Rujukan</label>
                            <input type="text" name="rujukan" id="edit_rujukan" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis Klien</label>
                            <input type="text" name="jenis_klien" id="edit_jenis" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Penempatan</label>
                            <input type="text" name="penempatan" id="edit_penempatan" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" id="edit_tgl" required class="w-full border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-amber-500 border outline-none">
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modalEdit')" class="px-5 py-2.5 rounded-lg text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 transition shadow-lg shadow-amber-200">Update Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            // Sedikit delay agar transisi CSS berjalan (opacity 0 -> 1)
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('show');
            // Tunggu animasi selesai baru hidden
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Fungsi Populate Data Edit
        function openEditModal(data) {
            // 1. Set Action Form (Route Update)
            document.getElementById('formEdit').action = "/klien/" + data.id;
            
            // 2. Isi Inputan
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_jk').value = data.jenis_kelamin;
            document.getElementById('edit_alamat').value = data.alamat;
            document.getElementById('edit_rujukan').value = data.rujukan;
            document.getElementById('edit_jenis').value = data.jenis_klien;
            document.getElementById('edit_penempatan').value = data.penempatan;
            document.getElementById('edit_tgl').value = data.tanggal_masuk;

            // 3. Buka Modal
            openModal('modalEdit');
        }

        // Close modal when clicking outside content
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                closeModal(event.target.id);
            }
        }
    </script>
</body>
</html>