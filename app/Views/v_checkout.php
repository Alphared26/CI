<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px; background: #fff;">
            <div class="card-body p-4">
                <h5 class="card-title p-0 mb-4 fw-bold" style="font-size: 1.15rem; color: #012970;">Detail Pesanan</h5>
                
                <?= form_open('buy', 'class="row g-3"') ?>
                
                <?= form_hidden('username', session()->get('username')) ?>
                
                <?= form_input([
                    'type' => 'hidden', 
                    'name' => 'total_harga', 
                    'id' => 'total_harga']) ?>
                
                <div class="col-12 mb-2">
                    <?= form_label('Nama', 'nama', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_input([
                        'name'     => 'nama',
                        'id'       => 'nama',
                        'class'    => 'form-control',
                        'value'    => session()->get('username'),
                        'readonly' => true
                    ]) ?>
                </div>
                
                <div class="col-12 mb-2">
                    <?= form_label('Alamat', 'alamat', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_input([
                        'name'  => 'alamat',
                        'id'    => 'alamat',
                        'class' => 'form-control'
                    ]) ?>
                </div>
                
                <div class="col-12 mb-2">
                    <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
                </div>
                
                <div class="col-12 mb-2">
                    <?= form_label('Layanan', 'layanan', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
                </div>
                
                <div class="col-12 mb-2">
                    <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_input([
                        'name'     => 'ongkir',
                        'id'       => 'ongkir',
                        'class'    => 'form-control',
                        'readonly' => true
                    ]) ?>
                </div>
                
                <div class="col-12 mb-4">
                    <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label fw-semibold text-secondary']) ?>
                    <?= form_input([
                        'name'        => 'kupon_code',
                        'id'          => 'kupon_code',
                        'class'       => 'form-control',
                        'placeholder' => 'Masukkan kode kupon'
                    ]) ?>
                    <small class="text-muted d-block mt-1">Tersedia: HEMAT (15%), SUPER (20%)</small>
                </div>
                
                <div class="col-12 text-end">
                    <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary px-4 fw-semibold']) ?>
                </div>
                
                <?= form_close() ?>
            </div>
        </div>
    </div>
    
    
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px; background: #fff;">
            <div class="card-body p-4">
                <h5 class="card-title p-0 mb-4 fw-bold" style="font-size: 1.15rem; color: #012970;">Ringkasan Pesanan</h5>
                
                <table class="table table-borderless align-middle mb-0">
                    <thead>
                        <tr class="border-bottom text-muted" style="font-size: 0.9rem;">
                            <th scope="col" class="pb-3">Nama</th>
                            <th scope="col" class="pb-3 text-end">Harga</th>
                            <th scope="col" class="pb-3 text-center">Jumlah</th>
                            <th scope="col" class="pb-3 text-end">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)) : foreach ($items as $item) : ?>
                            <tr class="border-bottom">
                                <td class="py-3 text-dark"><?= $item['name'] ?></td>
                                <td class="py-3 text-end text-muted">IDR <?= number_format($item['price'], 0, '.', ',') ?></td>
                                <td class="py-3 text-center text-dark"><?= $item['qty'] ?></td>
                                <td class="py-3 text-end text-dark fw-semibold">IDR <?= number_format($item['price'] * $item['qty'], 0, '.', ',') ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        
                        <tr>
                            <td colspan="3" class="text-end pt-3 text-muted">Subtotal</td>
                            <td id="display_subtotal" class="text-end pt-3 text-dark fw-semibold">IDR <?= number_format($total, 0, '.', ',') ?></td>
                        </tr>
                        
                        <tr class="text-danger">
                            <td colspan="3" class="text-end py-1">Diskon Kupon</td>
                            <td id="display_diskon" class="text-end py-1">-IDR 0</td>
                        </tr>
                        
                        <tr>
                            <td colspan="3" class="text-end py-1 text-muted">Biaya Admin</td>
                            <td id="display_admin" class="text-end py-1 text-dark">IDR 0</td>
                        </tr>
                        
                        <tr class="text-success">
                            <td colspan="3" class="text-end py-1">Cashback</td>
                            <td id="display_cashback" class="text-end py-1">IDR 0</td>
                        </tr>
                        
                        <tr class="text-primary fw-semibold">
                            <td colspan="3" class="text-end py-2">Subtotal (+Admin-Kupon)</td>
                            <td id="display_subtotal_ak" class="text-end py-2">IDR 0</td>
                        </tr>
                        
                        <tr class="fw-bold border-top" style="font-size: 1.05rem;">
                            <td colspan="3" class="text-end pt-3">Grand Total (incl. Ongkir)</td>
                            <td id="display_grand" class="text-end pt-3 text-dark">IDR <?= number_format($total, 0, '.', ',') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;
    hitungTotal();

    function fmt(angka) {
        return 'IDR ' + Number(angka).toLocaleString('en-US');
    }

    function hitungTotal() {
        
        let admin = Math.round((subtotal > 20000000 ? 0.75 : 0.5) / 100 * subtotal);
        
       
        let kupon = $('#kupon_code').val().toUpperCase().trim();
        let persen_kupon = (kupon === 'HEMAT') ? 15 : ((kupon === 'SUPER') ? 20 : 0);
        let diskon = Math.round(persen_kupon / 100 * subtotal);
        
     
        let cashback = (subtotal > 10000000) ? Math.round(2 / 100 * subtotal) : 0;
        
        let subtotal_ak = subtotal - diskon + admin;
        let grand = subtotal_ak + ongkir;

        $('#display_subtotal').text(fmt(subtotal));
        $('#display_diskon').text(persen_kupon > 0 ? '-' + fmt(diskon) + ' (' + persen_kupon + '%)' : 'IDR 0');
        $('#display_admin').text(fmt(admin));
        $('#display_cashback').text(cashback > 0 ? fmt(cashback) : 'IDR 0');
        $('#display_subtotal_ak').text(fmt(subtotal_ak));
        $('#display_grand').text(fmt(grand));

        $('#ongkir').val(ongkir);
        $('#total_harga').val(subtotal);
    }

    $('#kupon_code').on('keyup change', function() {
        hitungTotal();
    });

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) { return { q: params.term }; },
            processResults: function(data) { return data; },
            cache: true
        }
    });

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();
        $("#layanan").empty();
        ongkir = 0;
        hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
                $("#layanan").trigger('change');
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val()) || 0;
        hitungTotal();
    }); 
});
</script>
<?= $this->endSection() ?>