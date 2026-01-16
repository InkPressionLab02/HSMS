<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk - <?= $transaksi->no_invoice; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 80mm; margin: 0 auto; padding: 10px; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 12px; }
        td { font-size: 12px; vertical-align: top; }
        .no-print { margin-bottom: 20px; display: flex; gap: 10px; }
        @media print {
            @page { margin: 0; }
            body { margin: 0.5cm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button onclick="window.print()" style="cursor:pointer; padding: 5px 10px;">Cetak Sekarang</button>
        <a href="<?= base_url('riwayat'); ?>" style="text-decoration:none; color:black; border:1px solid #ccc; padding: 5px 10px;">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">HSMS STORE</h3>
        <p style="font-size: 10px; margin: 5px 0;">Digital Innovation Center<br>No. Telp: 08123456789</p>
    </div>

    <div class="line"></div>

    <table style="font-size: 11px;">
        <tr>
            <td width="30%">No. Inv</td>
            <td>: <?= $transaksi->no_invoice; ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: <?= date('d/m/Y H:i', strtotime($transaksi->tanggal_transaksi)); ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: <?= $this->session->userdata('username'); ?></td>
        </tr>
        <tr>
            <td>Metode</td>
            <td>: <?= $transaksi->nama_metode ?? 'Tunai'; ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detail as $d): 
                // SOLUSI ERROR: Jika harga_satuan tidak ada, hitung dari subtotal / qty
                $harga_per_item = isset($d->harga_satuan) ? $d->harga_satuan : ($d->subtotal_transaksi / $d->qty);
            ?>
            <tr>
                <td style="padding-bottom: 2px;"><?= $d->nama_produk; ?></td>
                <td class="text-center"><?= $d->qty; ?></td>
                <td class="text-right"><?= number_format($d->subtotal_transaksi, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="3" style="font-size: 10px; color: #555; padding-bottom: 8px;">
                    @ <?= number_format($harga_per_item, 0, ',', '.'); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="line"></div>

    <table style="font-weight: bold;">
        <tr>
            <td>TOTAL BELANJA</td>
            <td class="text-right">Rp <?= number_format($transaksi->total_harga, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>UANG BAYAR</td>
            <td class="text-right">Rp <?= number_format($transaksi->uang_dibayar, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>KEMBALIAN</td>
            <td class="text-right">Rp <?= number_format($transaksi->kembalian_transaksi, 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center" style="font-size: 10px;">
        <p>*** TERIMA KASIH ***</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
    </div>

</body>
</html>