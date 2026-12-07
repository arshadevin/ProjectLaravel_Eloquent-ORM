
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD Siswa - Eloquent ORM</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        header {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        header p {
            color: #dbeafe;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .form-tambah {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        input {
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }

        button:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .btn-tambah {
            background: #2563eb;
        }

        .btn-update {
            background: #0d9488;
        }

        .btn-delete {
            background: #dc2626;
        }

        .btn-soft {
            background: #d97706;
        }

        .btn-restore {
            background: #16a34a;
        }

        .btn-batal {
            background: #64748b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
        }

        .aksi {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .aksi form {
            display: inline;
        }

        .id {
            font-weight: bold;
            color: #64748b;
        }

        .kosong {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
        }

        .judul-terhapus {
            color: #dc2626;
        }

        /* POPUP EDIT */
        .modal {
            display: none;
            position: fixed;
            z-index: 10;
            inset: 0;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }

        .modal-content h2 {
            margin-bottom: 18px;
        }

        .modal-content input {
            width: 100%;
            margin-bottom: 12px;
        }

        .modal-actions {
            display: flex;
            gap: 8px;
            margin-top: 5px;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            header h1 {
                font-size: 23px;
            }

            .form-tambah {
                flex-direction: column;
            }

            .form-tambah input,
            .form-tambah button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header>
        <h1>Data Siswa</h1>
        <p>Sistem Manajemen Data Siswa | Laravel Eloquent ORM</p>
    </header>


    <!-- TAMBAH SISWA -->
    <div class="card">

        <h2>+ Tambah Siswa</h2>

        <form action="/siswa/store" method="POST" class="form-tambah">
            @csrf

            <input type="text" name="nama" placeholder="Nama Siswa" required>

            <input type="text" name="kelas" placeholder="Kelas" required>

            <input type="text" name="jurusan" placeholder="Jurusan" required>

            <button type="submit" class="btn-tambah">
                Simpan Data
            </button>
        </form>

    </div>


    <!-- DATA SISWA -->
    <div class="card">

        <h2>Daftar Siswa</h2>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>

                @forelse($siswas as $siswa)

                <tr>

                    <td class="id">{{ $siswa->id }}</td>

                    <td>{{ $siswa->nama }}</td>

                    <td>{{ $siswa->kelas }}</td>

                    <td>{{ $siswa->jurusan }}</td>

                    <td>

                        <div class="aksi">

                            <!-- TOMBOL UPDATE -->
                            <button type="button"
                                class="btn-update"
                                onclick="bukaModal('edit-{{ $siswa->id }}')">
                                Update
                            </button>


                            <!-- TOMBOL DELETE -->
                            <form action="/siswa/delete/{{ $siswa->id }}"
                                method="POST"
                                onsubmit="return confirm('Hapus permanen data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Delete
                                </button>

                            </form>


                            <!-- TOMBOL SOFT DELETE -->
                            <form action="/siswa/soft-delete/{{ $siswa->id }}"
                                method="POST"
                                onsubmit="return confirm('Pindahkan data ke Data Terhapus?')">

                                @csrf

                                <button type="submit" class="btn-soft">
                                    Soft Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>


                <!-- MODAL UPDATE -->
                <div class="modal" id="edit-{{ $siswa->id }}">

                    <div class="modal-content">

                        <h2>Edit Data Siswa</h2>

                        <form action="/siswa/update/{{ $siswa->id }}" method="POST">

                            @csrf
                            @method('PUT')

                            <input type="text"
                                name="nama"
                                value="{{ $siswa->nama }}"
                                placeholder="Nama"
                                required>

                            <input type="text"
                                name="kelas"
                                value="{{ $siswa->kelas }}"
                                placeholder="Kelas"
                                required>

                            <input type="text"
                                name="jurusan"
                                value="{{ $siswa->jurusan }}"
                                placeholder="Jurusan"
                                required>

                            <div class="modal-actions">

                                <button type="submit" class="btn-update">
                                    Simpan Perubahan
                                </button>

                                <button type="button"
                                    class="btn-batal"
                                    onclick="tutupModal('edit-{{ $siswa->id }}')">
                                    Batal
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                @empty

                <tr>
                    <td colspan="5" class="kosong">
                        Belum ada data siswa.
                    </td>
                </tr>

                @endforelse

            </table>

        </div>

    </div>


    <!-- DATA TERHAPUS -->
    <div class="card">

        <h2 class="judul-terhapus">Data Siswa Terhapus</h2>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>

                @forelse($deletedSiswas as $siswa)

                <tr>

                    <td class="id">{{ $siswa->id }}</td>

                    <td>{{ $siswa->nama }}</td>

                    <td>{{ $siswa->kelas }}</td>

                    <td>{{ $siswa->jurusan }}</td>

                    <td>

                        <form action="/siswa/restore/{{ $siswa->id }}"
                            method="POST">

                            @csrf

                            <button type="submit" class="btn-restore">
                                Pulihkan
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="kosong">
                        Tidak ada data yang dihapus.
                    </td>
                </tr>

                @endforelse

            </table>

        </div>

    </div>

</div>


<!-- JAVASCRIPT MODAL -->
<script>

    function bukaModal(id) {
        document.getElementById(id).style.display = 'flex';
    }

    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }

</script>

</body>
</html>
