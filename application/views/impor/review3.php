<?= $this->session->flashdata('pesan'); ?>
<div class="card shadow-sm border-bottom-primary">
    <div class="card-header bg-white py-3">
        <div class="row">
            <div class="col">
                <h4 class="h5 align-middle m-0 font-weight-bold text-primary">
                    Data <?= $title; ?>
                </h4>
            </div>
        </div>
    </div>
    <div class="card-body">
        
        <?= form_open(); ?>

        <div class="table-responsive mb-3">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Catgeory</th>
                        <th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php
                    $no = 1;
                    if ($dt_res) :
                        foreach ($dt_res->dt_impor as $group) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <?= $group->nama_barang; ?>   
                                        <input type="hidden" class="form-control" id="nama_barang" name="nama_barang[]" value="<?= $group->nama_barang; ?>">
                                    </td>
                                    <td>
                                        <?= $group->nama_jenis; ?>
                                        <input type="hidden" class="form-control" id="jenis_id" name="jenis_id[]" value="<?= $group->jenis_id; ?>">
                                    </td>
                                    <td>
                                        <?= $group->nama_satuan; ?>                                        
                                        <input type="hidden" class="form-control" id="satuan_id" name="satuan_id[]" value="<?= $group->satuan_id; ?>">
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="14" class="text-center">
                                Data Kosong
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <input type="hidden" name="tgl_save" id="tgl_save" value="<?= $now; ?>">
        <div class="row form-group">
            <div class="col-md-9">
                <button type="submit" class="btn btn-primary">Proses Impor</button>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>