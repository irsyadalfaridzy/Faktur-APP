// faktur.js
document.addEventListener('DOMContentLoaded', function () {
    const detailContainer = document.getElementById('detail-container');
    const addItemButton = document.getElementById('addItem');
    const detailTemplate = document.getElementById('detail-template');
    const ppnRate = 0.11; // PPN 11%

    let itemIndex = detailContainer.querySelectorAll('.detail-row').length;

    // --- Fungsi Bantuan ---
    const formatRupiah = (angka) => {
        let number_string = angka.toFixed(2).replace('.', ',');
        let split = number_string.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah + ',00';
        return rupiah;
    };

    const unformatRupiah = (rupiah) => {
        if (!rupiah) return 0;
        // Hapus titik sebagai pemisah ribuan dan ganti koma menjadi titik sebagai desimal
        rupiah = rupiah.replace(/\./g, '');
        rupiah = rupiah.replace(/,/g, '.');
        return parseFloat(rupiah);
    };

    const calculateTotals = () => {
        let totalSubtotal = 0;
        detailContainer.querySelectorAll('.subtotal-input').forEach(input => {
            totalSubtotal += unformatRupiah(input.value);
        });

        const dpInput = document.getElementById('dp');
        let dp = unformatRupiah(dpInput.value) || 0;
        
        const totalPajak = totalSubtotal * ppnRate;
        const grandTotal = totalSubtotal + totalPajak - dp;

        document.getElementById('total_sebelum_pajak').value = formatRupiah(totalSubtotal);
        document.getElementById('ppn').value = formatRupiah(totalPajak);
        document.getElementById('grand_total').value = formatRupiah(grandTotal);
    };
    
    // --- Logika Detail Row ---
    const updateDetailRow = (row) => {
        const productSelect = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.qty-input');
        const priceInput = row.querySelector('.price-input');
        const subtotalInput = row.querySelector('.subtotal-input');
        
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        
        if (selectedOption.value) {
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
            const qty = parseInt(qtyInput.value) || 0;
            const oldQty = parseInt(qtyInput.getAttribute('data-old-qty')) || 0;
            
            // Validasi Stok
            // Stok yang tersedia adalah stok asli + qty lama di faktur
            const availableStock = stock + oldQty;
            
            if (qty > availableStock) {
                alert(`Stok produk tidak cukup. Stok tersedia: ${availableStock}`);
                qtyInput.value = availableStock;
                qty = availableStock;
            }

            priceInput.value = formatRupiah(price);
            const subtotal = price * qty;
            subtotalInput.value = formatRupiah(subtotal);
        } else {
            priceInput.value = '0';
            subtotalInput.value = '0.00';
        }
        
        calculateTotals();
    };

    const addEventListenersToRow = (row) => {
        row.querySelector('.product-select').addEventListener('change', () => updateDetailRow(row));
        row.querySelector('.qty-input').addEventListener('input', () => updateDetailRow(row));
        row.querySelector('.remove-row').addEventListener('click', () => {
            if (confirm("Yakin ingin menghapus item ini?")) {
                row.remove();
                calculateTotals();
            }
        });
    };
    
    // --- Logika Tambah Item ---
    const addNewItem = () => {
        itemIndex++;
        const newRow = detailTemplate.content.cloneNode(true).querySelector('.detail-row');
        newRow.setAttribute('data-index', itemIndex);

        // Update name attributes untuk item baru
        newRow.querySelectorAll('[name^="id_produk"]').forEach(el => el.setAttribute('data-index', itemIndex));
        
        addEventListenersToRow(newRow);
        detailContainer.appendChild(newRow);
        updateDetailRow(newRow); // Hitung ulang total setelah menambah baris
    };
    
    // --- Initial setup ---
    addItemButton.addEventListener('click', addNewItem);
    
    // Add event listeners to existing rows (for edit page)
    detailContainer.querySelectorAll('.detail-row').forEach(addEventListenersToRow);

    // Event listener for DP input
    document.getElementById('dp').addEventListener('input', calculateTotals);
    
    // Initial calculation (in case of edit page load)
    calculateTotals(); 
});