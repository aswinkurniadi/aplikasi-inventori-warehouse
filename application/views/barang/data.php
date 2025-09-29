<?= $this->session->flashdata('pesan'); ?>
<div class="card shadow-sm border-bottom-primary">
    <div class="card-header bg-white py-3">
        <div class="row">
            <div class="col">
                <h4 class="h5 align-middle m-0 font-weight-bold text-primary">
                    Data Barang
                </h4>
            </div>
            <?php if (is_petugas() || is_admin()) : ?>
            <div class="col-auto">
                <a href="<?= base_url('impor/laporan/5') ?>" class="btn btn-sm btn-success btn-icon-split">
                    <span class="icon">
                        <i class="fa fa-upload"></i>
                    </span>
                    <span class="text">
                        Import
                    </span>
                </a>
                <a href="<?= base_url('barang/add') ?>" class="btn btn-sm btn-primary btn-icon-split">
                    <span class="icon">
                        <i class="fa fa-plus"></i>
                    </span>
                    <span class="text">
                        Tambah Barang
                    </span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-2">
            <input type="text" id="searchItem" class="form-control" placeholder="Search Asset...">
          </div>
          <div class="col-md-2">
            <select id="searchCategory" class="selectpicker form-control" data-live-search="true" title="Search Category Asset">
                <option value="">-- Semua Category --</option>
                <?php foreach($dt_category as $row_ct) { ?>
                    <option value="<?= $row_ct['nama_jenis']; ?>"><?= $row_ct['nama_jenis']; ?></option>
                <?php } ?>
            </select>
          </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped w-100 dt-responsive nowrap" id="dataTableDTBRG">
                <thead>
                    <tr>
                        <th>No. </th>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Category</th>
                        <th>Satuan</th>
                        <?php if (is_petugas() || is_admin()) : ?>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($barang) :
                        foreach ($barang as $b) :
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $b['id_barang']; ?></td>
                                <td><?= $b['nama_barang']; ?></td>
                                <td><?= $b['nama_jenis']; ?></td>
                                <td><?= $b['nama_satuan']; ?></td>
                                <?php if (is_petugas() || is_admin()) : ?>
                                <td>
                                    <a href="<?= base_url('barang/edit/') . $b['id_barang'] ?>" class="btn btn-warning btn-circle btn-sm"><i class="fa fa-edit"></i></a>
                                    <a onclick="return confirm('Yakin ingin hapus?')" href="<?= base_url('barang/delete/') . $b['id_barang'] ?>" class="btn btn-danger btn-circle btn-sm"><i class="fa fa-trash"></i></a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Data Kosong
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>