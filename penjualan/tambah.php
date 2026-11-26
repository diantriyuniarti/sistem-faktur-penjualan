<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Faktur.php';
require_once __DIR__ . '/../classes/Customer.php';
require_once __DIR__ . '/../classes/Perusahaan.php';
require_once __DIR__ . '/../classes/Produk.php';
Auth::cekLogin();

$objF = new Faktur();
$objC = new Customer();
$objP = new Perusahaan();
$objPr = new Produk();

$customers   = $objC->getAll();
$perusahaans = $objP->getAll();
$produks     = $objPr->getAll();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataFaktur = [
        'id_customer'   => $_POST['id_customer']   ?? 0,
        'id_perusahaan' => $_POST['id_perusahaan'] ?? 0,
        'tgl_faktur'    => $_POST['tgl_faktur']    ?? date('Y-m-d'),
        'due_date'      => $_POST['due_date']      ?? null,
        'metode_bayar'  => $_POST['metode_bayar']  ?? 'Tunai',
        'ppn'           => $_POST['ppn']           ?? 0,
        'dp'            => $_POST['dp']            ?? 0,
    ];

    $itemsRaw = $_POST['items'] ?? [];
    $items = [];
    foreach ($itemsRaw as $item) {
        if (!empty($item['id_produk']) && !empty($item['qty']) && $item['qty'] > 0) {
            $items[] = [
                'id_produk' => (int)$item['id_produk'],
                'qty'       => (int)$item['qty'],
                'price'     => (float)$item['price'],
            ];
        }
    }

    $noFaktur = $objF->create($dataFaktur, $items);
    if ($noFaktur) {
        header("Location: cetak_faktur.php?no=" . urlencode($noFaktur));
        exit();
    }
    $err = implode('<br>', $objF->getErrors());
}

$page_title = 'Buat Faktur';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-title">
    <h2>&#43; Buat Faktur Penjualan</h2>
    <div class="breadcrumb">Beranda &rsaquo; <a href="index.php">Penjualan</a> &rsaquo; Buat Faktur</div>
</div>

<?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>

<form method="POST" id="formFaktur">
<div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-start;">

    <!-- Kiri: Info Faktur -->
    <div class="box" style="min-width:280px;flex:1;">
        <div class="box-header">Informasi Faktur</div>
        <div class="box-body">
            <div class="form-row">
                <label>No. Faktur</label>
                <input type="text" class="form-control" value="(Otomatis)" readonly style="background:#f5f5f5;">
            </div>
            <div class="form-row">
                <label>Tanggal *</label>
                <input type="date" name="tgl_faktur" class="form-control"
                       value="<?= $_POST['tgl_faktur'] ?? date('Y-m-d') ?>" required>
            </div>
            <div class="form-row">
                <label>Jatuh Tempo</label>
                <input type="date" name="due_date" class="form-control"
                       value="<?= $_POST['due_date'] ?? '' ?>">
            </div>
            <div class="form-row">
                <label>Customer *</label>
                <select name="id_customer" class="form-control" required>
                    <option value="">-- Pilih Customer --</option>
                    <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['id_customer'] ?>" <?= (($_POST['id_customer']??'')==$c['id_customer'])?'selected':'' ?>>
                        <?= htmlspecialchars($c['nama_customer']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Perusahaan *</label>
                <select name="id_perusahaan" class="form-control" required>
                    <option value="">-- Pilih Perusahaan --</option>
                    <?php foreach ($perusahaans as $p): ?>
                    <option value="<?= $p['id_perusahaan'] ?>" <?= (($_POST['id_perusahaan']??'')==$p['id_perusahaan'])?'selected':'' ?>>
                        <?= htmlspecialchars($p['nama_perusahaan']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Metode Bayar</label>
                <select name="metode_bayar" class="form-control">
                    <?php foreach (['Tunai','Transfer','Kredit'] as $m): ?>
                    <option value="<?= $m ?>" <?= (($_POST['metode_bayar']??'Tunai')===$m)?'selected':'' ?>><?= $m ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Kasir</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['nama']) ?>" readonly style="background:#f5f5f5;">
            </div>
        </div>
    </div>

    <!-- Kanan: Items & Total -->
    <div style="flex:2;min-width:360px;">
        <div class="box" style="margin-bottom:12px;">
            <div class="box-header">
                Item Produk
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">+ Tambah Item</button>
            </div>
            <div class="box-body" style="padding:0;">
                <table class="data-table" id="tblItems">
                    <thead>
                        <tr>
                            <th width="30">No</th>
                            <th>Produk</th>
                            <th width="65">Satuan</th>
                            <th width="60">Qty</th>
                            <th width="100">Harga</th>
                            <th width="100" style="text-align:right;">Subtotal</th>
                            <th width="40"></th>
                        </tr>
                    </thead>
                    <tbody id="rowsItems">
                        <tr class="item-row" data-idx="0">
                            <td style="text-align:center;color:#999;">1</td>
                            <td>
                                <select name="items[0][id_produk]" class="form-control" style="padding:3px;" onchange="isiHarga(this,0)" required>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach ($produks as $p): ?>
                                    <option value="<?= $p['id_produk'] ?>" data-price="<?= $p['price'] ?>" data-jenis="<?= htmlspecialchars($p['jenis']) ?>">
                                        <?= htmlspecialchars($p['nama_produk']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="text" name="items[0][jenis]" id="jenis_0" class="form-control" style="padding:3px;" readonly></td>
                            <td><input type="number" name="items[0][qty]" id="qty_0" class="form-control" style="padding:3px;" min="1" value="1" onchange="hitungRow(0)" required></td>
                            <td><input type="number" name="items[0][price]" id="price_0" class="form-control" style="padding:3px;" min="0" value="0" onchange="hitungRow(0)"></td>
                            <td style="text-align:right;padding-right:8px;font-weight:bold;" id="sub_0">0</td>
                            <td style="text-align:center;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">x</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kalkulasi -->
        <div class="box">
            <div class="box-header">Kalkulasi Total</div>
            <div class="box-body">
                <div style="display:flex;gap:10px;margin-bottom:10px;">
                    <div class="form-row" style="flex:1;">
                        <label>PPN (%)</label>
                        <input type="number" name="ppn" id="inpPPN" class="form-control" min="0" max="100" value="15" onchange="hitungTotal()">
                    </div>
                    <div class="form-row" style="flex:1;">
                        <label>DP (Rp)</label>
                        <input type="number" name="dp" id="inpDP" class="form-control" min="0" value="0" onchange="hitungTotal()">
                    </div>
                </div>
                <table style="width:100%;font-size:12.5px;border-collapse:collapse;">
                    <tr><td style="padding:4px;color:#666;">Subtotal</td>
                        <td style="padding:4px;text-align:right;" id="showSub">Rp 0</td></tr>
                    <tr><td style="padding:4px;color:#666;">PPN</td>
                        <td style="padding:4px;text-align:right;" id="showPPN">Rp 0</td></tr>
                    <tr><td style="padding:4px;color:#666;">(-) DP</td>
                        <td style="padding:4px;text-align:right;color:red;" id="showDP">Rp 0</td></tr>
                    <tr style="border-top:2px solid #333;">
                        <td style="padding:6px 4px;font-weight:bold;font-size:14px;">Grand Total</td>
                        <td style="padding:6px 4px;text-align:right;font-weight:bold;font-size:14px;color:#27ae60;" id="showGT">Rp 0</td>
                    </tr>
                </table>
                <input type="hidden" name="grand_total" id="hidGT" value="0">
                <div style="margin-top:12px;">
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:8px;">Simpan Faktur</button>
                </div>
            </div>
        </div>
    </div>

</div>
</form>

<script>
var idxRow = 1;

// Data produk untuk JS
var produks = <?php
    $pArr = [];
    foreach ($produks as $p) {
        $pArr[$p['id_produk']] = ['price'=>$p['price'], 'jenis'=>$p['jenis'], 'nama'=>$p['nama_produk']];
    }
    echo json_encode($pArr);
?>;

function fmt(n) {
    return 'Rp ' + parseFloat(n||0).toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g,'.');
}

function isiHarga(sel, idx) {
    var opt = sel.selectedOptions[0];
    if (!opt || !opt.value) return;
    document.getElementById('price_'+idx).value = opt.getAttribute('data-price') || 0;
    document.getElementById('jenis_'+idx).value = opt.getAttribute('data-jenis') || '';
    hitungRow(idx);
}

function hitungRow(idx) {
    var qty   = parseFloat(document.getElementById('qty_'+idx).value)   || 0;
    var price = parseFloat(document.getElementById('price_'+idx).value) || 0;
    var sub   = qty * price;
    document.getElementById('sub_'+idx).textContent = fmt(sub);
    hitungTotal();
}

function hitungTotal() {
    var rows = document.querySelectorAll('.item-row');
    var total = 0;
    rows.forEach(function(r){
        var idx = r.getAttribute('data-idx');
        var q   = parseFloat(document.getElementById('qty_'+idx)?.value)||0;
        var p   = parseFloat(document.getElementById('price_'+idx)?.value)||0;
        total  += q * p;
    });
    var ppn = parseFloat(document.getElementById('inpPPN').value)||0;
    var dp  = parseFloat(document.getElementById('inpDP').value)||0;
    var nilPPN = (ppn/100)*total;
    var gt = total + nilPPN - dp;
    document.getElementById('showSub').textContent = fmt(total);
    document.getElementById('showPPN').textContent = fmt(nilPPN);
    document.getElementById('showDP').textContent  = fmt(dp);
    document.getElementById('showGT').textContent  = fmt(gt);
    document.getElementById('hidGT').value = gt;
}

function tambahBaris() {
    var tbody = document.getElementById('rowsItems');
    var idx   = idxRow++;
    var tr    = document.createElement('tr');
    tr.className = 'item-row';
    tr.setAttribute('data-idx', idx);
    tr.innerHTML = '<td style="text-align:center;color:#999;">'+(tbody.querySelectorAll('.item-row').length+1)+'</td>'
        +'<td><select name="items['+idx+'][id_produk]" class="form-control" style="padding:3px;" onchange="isiHarga(this,'+idx+')">'
        +'<option value="">-- Pilih --</option>'
        +<?php
            $opts = '';
            foreach ($produks as $p) {
                $opts .= '<option value="'.$p['id_produk'].'" data-price="'.$p['price'].'" data-jenis="'.htmlspecialchars($p['jenis'],ENT_QUOTES).'">'.htmlspecialchars($p['nama_produk'],ENT_QUOTES).'</option>';
            }
            echo json_encode($opts);
        ?>
        +'</select></td>'
        +'<td><input type="text" name="items['+idx+'][jenis]" id="jenis_'+idx+'" class="form-control" style="padding:3px;" readonly></td>'
        +'<td><input type="number" name="items['+idx+'][qty]" id="qty_'+idx+'" class="form-control" style="padding:3px;" min="1" value="1" onchange="hitungRow('+idx+')"></td>'
        +'<td><input type="number" name="items['+idx+'][price]" id="price_'+idx+'" class="form-control" style="padding:3px;" min="0" value="0" onchange="hitungRow('+idx+')"></td>'
        +'<td style="text-align:right;padding-right:8px;font-weight:bold;" id="sub_'+idx+'">0</td>'
        +'<td style="text-align:center;"><button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">x</button></td>';
    tbody.appendChild(tr);
}

function hapusBaris(btn) {
    var tbody = document.getElementById('rowsItems');
    if (tbody.querySelectorAll('.item-row').length <= 1) {
        alert('Minimal 1 item!'); return;
    }
    btn.closest('.item-row').remove();
    hitungTotal();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
