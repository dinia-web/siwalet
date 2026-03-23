{{-- gurpik.blade.php --}}
@include('layout.header')
@include('layout.sidebar')

<div class="main-content gurpik-page" id="main-content">

    <!-- HEADER (FIX TIDAK PAKAI .card) -->
    <div class="page-title">
        <i class="fas fa-user-tie"></i>
        <h1>Guru</h1>
    </div>

    <!-- CARD UTAMA -->
    <div class="card1">

        <div class="header">
            <h2>List Guru</h2>
            <button class="btn btn-primary" onclick="openModalGuru()">
            <i class="fas fa-plus"></i> Tambah Data</button>
        </div>

        <!-- FILTER -->
        <div class="controls">

            <div class="entries">
                <label>Show</label>
                <select onchange="changeLimit(this.value)">
                    <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                </select>
                <label>entries</label>
            </div>
            
            <form method="GET" class="search">
                <label>Search:</label>
                <input type="text" name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari data...">
                <button type="submit">Cari</button>
            </form>

        </div>

        <!-- TABLE -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    
                   @foreach($guru as $i => $g)
                <tr>
                    <td>{{ $guru->firstItem() + $i }}</td>
                    <td>{{ $g->nip }}</td>
                    <td>{{ $g->nama }}</td>

                    <td>
                        @foreach($g->roles as $r)
                            <span class="badge">{{ $r }}</span>
                        @endforeach
                    </td>

                    <td>
                        <!-- EDIT -->
                        <button class="btn-edit"
                            onclick='openEditModalGuru(
                                {{ $g->id }},
                                @json($g->nama),
                                @json($g->nip),
                                @json($g->roles ?? [])
                            )'>
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <!-- HAPUS -->
                        <form action="{{ route('guru.destroy', $g->id) }}" 
                            method="POST" 
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" 
                                    onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            <span>
                Showing {{ $guru->firstItem() }} to {{ $guru->lastItem() }} 
                of {{ $guru->total() }} entries
            </span>

            <div class="pagination-controls">
                {{ $guru->links() }}
            </div>
        </div>

    </div>
</div>

<!-- MODAL -->
<div id="modalGuru" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <h3>Tambah Guru</h3>
            <span class="close" onclick="closeModalGuru()">&times;</span>
        </div>

        <form method="POST" action="{{ route('guru.store') }}">
            @csrf

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" placeholder="Opsional">
            </div>
            <div class="form-group">
                <label>Nama Guru</label>
                <input type="text" name="nama" placeholder="Masukkan Nama Guru" required>
            </div>

            <div class="form-group">
                <label>Role Guru</label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="pengajar">
                    Pengajar
                </label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="walikelas">
                    Wali Kelas
                </label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="piket">
                    Guru Piket
                </label>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-save">Simpan Data</button>
                <button type="button" class="btn-cancel" onclick="closeModalGuru()">Batal</button>
            </div>
        </form>

    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEditGuru" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <h3>Ubah Guru</h3>
            <span class="close" onclick="closeEditModalGuru()">&times;</span>
        </div>

        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" id="editNip" placeholder="Opsional">
            </div>

            <div class="form-group">
                <label>Nama Guru</label>
                <input type="text" name="nama" id="editNamaGuru" placeholder="Masukkan Nama Guru" required>
            </div>

            <div class="form-group">
                <label>Role Guru</label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="pengajar" id="rolePengajar">
                    Pengajar
                </label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="walikelas" id="roleWali">
                    Wali Kelas
                </label><br>

                <label>
                    <input type="checkbox" name="roles[]" value="piket" id="rolePiket">
                    Guru Piket
                </label>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-save">Update</button>
                <button type="button" class="btn-cancel" onclick="closeEditModalGuru()">Batal</button>
            </div>
        </form>

    </div>
</div>
@include('layout.footer')