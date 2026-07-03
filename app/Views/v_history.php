<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
History Transaksi Pembelian <strong><?= $username ?></strong>
<hr>
<div class="table-responsive">
    <!-- Table with stripped rows -->
    <table class="table datatable">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">ID Pembelian</th>
                <th scope="col">Waktu Pembelian</th>
                <th scope="col">Total Bayar</th>
                <th scope="col">Alamat</th>
                <th scope="col">Status</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($transactions)) :
                foreach ($transactions as $index => $item) :
            ?>
                    <tr>
                        <th scope="row"><?= $index + 1 ?></th>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['created_at'] ?></td>
                        <td>IDR <?= number_format($item['total_harga'] - $item['diskon_kupon'] + $item['biaya_admin'] + $item['ongkir'], 0, '.', ',') ?></td>
                        <td><?= $item['alamat'] ?></td>
                        <td>
                            <?= ($item['status'] == "1")
                                ? '<span class="badge bg-success">Sudah Selesai</span>'
                                : '<span class="badge bg-warning">Belum Selesai</span>' ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal-<?= $item['id'] ?>">
                                Detail
                            </button>
                        </td>
                    </tr> 
            <?php
                endforeach;
            endif;
            ?>
        </tbody>
    </table>
    <!-- End Table with stripped rows -->
</div>

<?php if (!empty($transactions)) : ?>
    <?php foreach ($transactions as $item) : ?>
        <!-- Detail Modal Begin -->
        <div class="modal fade" id="detailModal-<?= $item['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Transaksi #<?= $item['id'] ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body"> 
                        <?php if (!empty($products[$item['id']])) : ?>
                            <?php foreach ($products[$item['id']] as $index2 => $item2) : ?>
                                <?= $index2 + 1 . ")" ?>
                                
                                <?php
                                $imagePath = FCPATH . 'img/' . $item2['foto'];

                                if (!empty($item2['foto']) && file_exists($imagePath)) :
                                ?>
                                    <div class="my-2">
                                        <img src="<?= base_url('img/' . $item2['foto']) ?>" width="100" class="img-thumbnail">
                                    </div>
                                <?php endif; ?>

                                <strong><?= $item2['nama'] ?></strong>
                                <span class="text-muted">IDR <?= number_format($item2['harga'], 0, '.', ',') ?></span>
                                <br>
                                <?= "(" . $item2['jumlah'] . " pcs)" ?><br>
                                <span class="fw-semibold">IDR <?= number_format($item2['subtotal_harga'], 0, '.', ',') ?></span>
                                <hr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <div class="mt-3 pt-2 border-top">
                            <h6 class="fw-bold mb-2 text-primary" style="font-size: 0.95rem;">Rincian Biaya</h6>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.9rem;">
                                <tr>
                                    <td class="text-secondary p-0">Subtotal</td>
                                    <td class="text-end text-dark fw-semibold p-0">IDR <?= number_format($item['total_harga'], 0, '.', ',') ?></td>
                                </tr>
                                <tr class="text-danger">
                                    <td class="p-0">Diskon Kupon<?= !empty($item['kupon_code']) ? ' (' . $item['kupon_code'] . ')' : '' ?></td>
                                    <td class="text-end p-0">-IDR <?= number_format($item['diskon_kupon'], 0, '.', ',') ?></td>
                                </tr>
                                <tr>
                                    <td class="text-secondary p-0">Biaya Admin</td>
                                    <td class="text-end text-dark p-0">IDR <?= number_format($item['biaya_admin'], 0, '.', ',') ?></td>
                                </tr>
                                <tr class="text-success">
                                    <td class="p-0">Cashback</td>
                                    <td class="text-end p-0">IDR <?= number_format($item['cashback'], 0, '.', ',') ?></td>
                                </tr>
                                <tr>
                                    <td class="text-secondary p-0">Ongkos Kirim</td>
                                    <td class="text-end text-dark p-0">IDR <?= number_format($item['ongkir'], 0, '.', ',') ?></td>
                                </tr>
                                <tr class="text-primary fw-semibold border-top">
                                    <td class="py-1">Subtotal (+Admin-Kupon)</td>
                                    <td class="text-end py-1">IDR <?= number_format($item['total_harga'] - $item['diskon_kupon'] + $item['biaya_admin'], 0, '.', ',') ?></td>
                                </tr>
                                <tr class="fw-bold border-top" style="font-size: 0.95rem;">
                                    <td class="pt-2">Grand Total</td>
                                    <td class="text-end text-dark pt-2">IDR <?= number_format($item['total_harga'] - $item['diskon_kupon'] + $item['biaya_admin'] + $item['ongkir'], 0, '.', ',') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Detail Modal End -->
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>