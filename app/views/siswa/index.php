<div class="container mt-3">
  <div class="row">
    <div class="col-lg-6">
      <?php Flasher::flash(); ?>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-lg-6">
      <button type="button" class="btn btn-primary tombolTambahData" data-bs-toggle="modal" data-bs-target="#formModal">
        Tambah Data Siswa
      </button>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-lg-6">
      <form action="<?= BASEURL; ?>/siswa/cari" method="post">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="cari siswa.." name="keywoard" id="keywoard" autocomplete="off">
          <button class="btn btn-primary" type="submit" id="tombolCari">Cari</button>
        </div>
      </form>
    </div>
  </div>

    <div class="row">
        <div class="col-lg-6">
            <h3 class="mb-3">Daftar Siswa</h3>
                <ul class="list-group">
                    <?php foreach($data['siswa'] as $siswa): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                              <?= $siswa['nama']; ?>
                                <div>
                                    <a href="<?= BASEURL; ?>/siswa/detail/<?= $siswa['id'] ?>" class="badge text-bg-primary ms-1">detail</a>
                                    <a href="<?= BASEURL; ?>/siswa/ubah/<?= $siswa['id'] ?>" class="badge text-bg-success ms-1 tampilModalUbah" data-bs-toggle="modal" data-bs-target="#formModal" data-id="<?= $siswa['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/siswa/hapus/<?= $siswa['id'] ?>" class="badge text-bg-danger ms-1" onclick="return confirm('yakin?');">hapus</a>
                                </div>
                            </li>
                    <?php endforeach; ?>
                </ul>
        </div>
    </div>
</div>

<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="formModalLabel">Tambah Data Siswa</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form action="<?= BASEURL; ?>/siswa/tambah" method="post">
          <input type="hidden" name="id" id="id">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama">
            </div>
            <br>
            <div class="form-group">
                <label for="nis">Nis</label>
                <input type="number" class="form-control" id="nis" name="nis">
            </div>
            <br>
            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <select class="form-control" id="jurusan" name="jurusan">
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Teknik Komputer Jaringan">Teknik Komputer Jaringan</option>
                    <option value="Akuntansi Keuangan Lembaga">Akuntansi Keuangan Lembaga</option>
                    <option value="Manajemen Perkantoran">Manajemen Perkantoran</option>
                    <option value="Kuliner">Kuliner</option>
                    <option value="Pemasaran">Pemasaran</option>
                    <option value="Kecantikan">Kecantikan</option>
                </select>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah Data</button>
      </form>
    </div>
    </div>
  </div>
</div>
