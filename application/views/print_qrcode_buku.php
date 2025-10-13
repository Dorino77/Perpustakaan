<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Buku - PT Kanisius</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: white;
        }

        .container {
            width: 100%;
            padding: 5mm;
        }

        .qrcode-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5mm;
            width: 100%;
        }

        .qrcode-item {
            border: 1px solid #333;
            padding: 5mm;
            text-align: center;
            page-break-inside: avoid;
            background: white;
            min-height: 85mm;
        }

        .qrcode-header {
            font-weight: bold;
            font-size: 10pt;
            margin-bottom: 3mm;
            color: #333;
        }

        .qrcode-company {
            font-size: 9pt;
            margin-bottom: 2mm;
        }

        .qrcode-image {
            margin: 3mm auto;
            max-width: 50mm;
            height: auto;
        }

        .qrcode-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .qrcode-info {
            font-size: 8pt;
            text-align: left;
            margin-top: 3mm;
            padding: 2mm;
            border-top: 1px dashed #ccc;
        }

        .qrcode-info .label {
            font-weight: bold;
            color: #555;
        }

        .qrcode-info .value {
            margin-bottom: 2mm;
            word-wrap: break-word;
        }

        .qrcode-title {
            max-height: 15mm;
            overflow: hidden;
            line-height: 1.2;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .qrcode-item {
                page-break-inside: avoid;
            }
        }

        /* Button untuk print */
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .print-button:hover {
            background-color: #0056b3;
        }

        .close-button {
            position: fixed;
            top: 20px;
            right: 150px;
            padding: 12px 24px;
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .close-button:hover {
            background-color: #545b62;
        }
    </style>
</head>

<body>
    <button onclick="window.print()" class="print-button no-print">
        🖨️ Cetak
    </button>
    <button onclick="window.close()" class="close-button no-print">
        ✖️ Tutup
    </button>

    <div class="container">
        <div class="qrcode-grid">
            <?php if (!empty($books) && is_array($books)): ?>
                <?php foreach ($books as $book): ?>
                    <div class="qrcode-item">
                        <div class="qrcode-header">
                            <div class="qrcode-company">PERPUSTAKAAN</div>
                            <div class="qrcode-company">PT KANISIUS</div>
                        </div>

                        <?php if (!empty($book['qrcode_base64'])): ?>
                            <div class="qrcode-image">
                                <img src="data:image/png;base64,<?= $book['qrcode_base64'] ?>"
                                    alt="QR Code Buku <?= htmlspecialchars($book['bkID']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="qrcode-image" style="background: #f0f0f0; padding: 20mm;">
                                <p style="color: #999;">QR Code tidak tersedia</p>
                            </div>
                        <?php endif; ?>

                        <div class="qrcode-info">
                            <div class="value">
                                <span class="label">ID:</span> <?= htmlspecialchars($book['bkID']) ?>
                            </div>
                            <div class="value qrcode-title">
                                <span class="label">Judul:</span><br>
                                <?= htmlspecialchars($book['bkJudul']) ?>
                            </div>
                            <?php if (!empty($book['bkISBN1'])): ?>
                                <div class="value">
                                    <span class="label">ISBN:</span> <?= htmlspecialchars($book['bkISBN1']) ?>
                                </div>
                            <?php elseif (!empty($book['bkISBN2'])): ?>
                                <div class="value">
                                    <span class="label">ISBN:</span> <?= htmlspecialchars($book['bkISBN2']) ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($book['bkTerbit'])): ?>
                                <div class="value">
                                    <span class="label">Terbit:</span> <?= htmlspecialchars($book['bkTerbit']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="qrcode-item" style="grid-column: 1 / -1;">
                    <p style="color: #999; padding: 20mm;">Tidak ada data buku untuk dicetak.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto print ketika halaman loaded (opsional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>

</html>