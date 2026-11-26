/**
 * Script JS - Sistem Faktur Penjualan
 * 
 * Fitur:
 * - Auto dismiss alert
 * - Konfirmasi hapus
 * - Dynamic row faktur (tambah/hapus item)
 * - Kalkulasi grand total otomatis
 * - Format currency
 */

// === Utilitas: Format Rupiah ===
function formatRupiah(angka) {
    if (isNaN(angka)) return 'Rp 0';
    return 'Rp ' + parseFloat(angka).toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// === Auto dismiss alert setelah 4 detik ===
document.addEventListener('DOMContentLoaded', function () {

    // Auto dismiss
    const alerts = document.querySelectorAll('.alert-auto-dismiss');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // Konfirmasi hapus
    const deleteLinks = document.querySelectorAll('.confirm-delete');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const nama = this.dataset.nama || 'data ini';
            if (!confirm('Yakin ingin menghapus ' + nama + '?\nData yang dihapus tidak bisa dikembalikan!')) {
                e.preventDefault();
            }
        });
    });

    // === FAKTUR: Dynamic rows ===
    initFakturRows();

    // === Format input harga & qty realtime ===
    document.querySelectorAll('.input-harga').forEach(function (input) {
        input.addEventListener('input', hitungSubtotal);
    });
    document.querySelectorAll('.input-qty').forEach(function (input) {
        input.addEventListener('input', hitungSubtotal);
    });
});

// ============================================================
// FAKTUR: Tambah/Hapus baris item dinamis
// ============================================================
let rowIndex = 0;

function initFakturRows() {
    // Cek apakah ada tabel faktur
    if (!document.getElementById('tabel-items')) return;

    rowIndex = document.querySelectorAll('.item-row').length;

    // Tombol tambah baris
    const btnTambah = document.getElementById('btn-tambah-item');
    if (btnTambah) {
        btnTambah.addEventListener('click', tambahBaris);
    }

    // Trigger hitung untuk baris yang sudah ada
    hitungTotal();
}

function tambahBaris() {
    const tbody = document.getElementById('item-rows');
    const row = document.createElement('tr');
    row.className = 'item-row';
    row.dataset.index = rowIndex;

    row.innerHTML = `
        <td class="text-center text-muted small">${rowIndex + 1}</td>
        <td>
            <select name="items[${rowIndex}][id_produk]" class="form-select form-select-sm select-produk" 
                    onchange="isiHarga(this, ${rowIndex})" required>
                <option value="">-- Pilih Produk --</option>
                ${getProdukOptions()}
            </select>
        </td>
        <td>
            <input type="text" name="items[${rowIndex}][jenis]" 
                   class="form-control form-control-sm" id="jenis_${rowIndex}" readonly>
        </td>
        <td>
            <input type="number" name="items[${rowIndex}][qty]" 
                   class="form-control form-control-sm input-qty" 
                   id="qty_${rowIndex}" min="1" value="1" 
                   onchange="hitungSubtotalRow(${rowIndex})" required>
        </td>
        <td>
            <input type="number" name="items[${rowIndex}][price]" 
                   class="form-control form-control-sm input-harga" 
                   id="price_${rowIndex}" min="0" value="0" 
                   onchange="hitungSubtotalRow(${rowIndex})" required>
        </td>
        <td class="text-end">
            <span id="subtotal_${rowIndex}" class="fw-600">Rp 0</span>
            <input type="hidden" name="items[${rowIndex}][subtotal]" id="subtotal_hidden_${rowIndex}" value="0">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);
    rowIndex++;
    updateNomor();
}

function hapusBaris(btn) {
    const row = btn.closest('.item-row');
    const tbody = document.getElementById('item-rows');

    // Minimal 1 baris
    if (tbody.querySelectorAll('.item-row').length <= 1) {
        alert('Minimal harus ada 1 item produk!');
        return;
    }

    row.remove();
    updateNomor();
    hitungTotal();
}

function updateNomor() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach(function (row, i) {
        const noCell = row.querySelector('td:first-child');
        if (noCell) noCell.textContent = i + 1;
    });
}

// Ambil options produk dari data-produk attribute
function getProdukOptions() {
    const container = document.getElementById('data-produk');
    if (!container) return '';
    return container.innerHTML;
}

// Isi harga otomatis saat produk dipilih
function isiHarga(select, idx) {
    const option = select.selectedOptions[0];
    if (!option || !option.value) return;

    const harga = option.dataset.price || 0;
    const jenis = option.dataset.jenis || '';

    document.getElementById('price_' + idx).value = harga;
    document.getElementById('jenis_' + idx).value = jenis;

    hitungSubtotalRow(idx);
}

// Hitung subtotal per baris
function hitungSubtotalRow(idx) {
    const qty    = parseFloat(document.getElementById('qty_' + idx)?.value) || 0;
    const price  = parseFloat(document.getElementById('price_' + idx)?.value) || 0;
    const subtotal = qty * price;

    const spanSubtotal = document.getElementById('subtotal_' + idx);
    const hiddenSubtotal = document.getElementById('subtotal_hidden_' + idx);

    if (spanSubtotal) spanSubtotal.textContent = formatRupiah(subtotal);
    if (hiddenSubtotal) hiddenSubtotal.value = subtotal;

    hitungTotal();
}

// Hitung hitungSubtotal (dipanggil dari event)
function hitungSubtotal(e) {
    const row = e.target.closest('.item-row');
    if (!row) return;
    const idx = row.dataset.index;
    hitungSubtotalRow(idx);
}

// Hitung grand total keseluruhan
function hitungTotal() {
    const rows = document.querySelectorAll('.item-row');
    let total = 0;

    rows.forEach(function (row) {
        const idx = row.dataset.index;
        const qty   = parseFloat(document.getElementById('qty_' + idx)?.value) || 0;
        const price = parseFloat(document.getElementById('price_' + idx)?.value) || 0;
        total += qty * price;
    });

    const ppn = parseFloat(document.getElementById('input-ppn')?.value) || 0;
    const dp  = parseFloat(document.getElementById('input-dp')?.value) || 0;

    // Math kalkulasi
    const nilaiPPN    = (ppn / 100) * total;
    const totalPPN    = total + nilaiPPN;
    const grandTotal  = totalPPN - dp;

    // Update tampilan
    const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = formatRupiah(val);
    };

    setVal('show-subtotal', total);
    setVal('show-ppn', nilaiPPN);
    setVal('show-total-ppn', totalPPN);
    setVal('show-dp', dp);
    setVal('show-grand-total', grandTotal);

    const hiddenGT = document.getElementById('hidden-grand-total');
    if (hiddenGT) hiddenGT.value = grandTotal;
}

// Event listener untuk input PPN dan DP
document.addEventListener('input', function (e) {
    if (e.target.id === 'input-ppn' || e.target.id === 'input-dp') {
        hitungTotal();
    }
});
