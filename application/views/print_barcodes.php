<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Barcode ISBN - PT Kanisius</title>
    <style>
        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-before: always;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .barcode-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .barcode-item {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: center;
            background: #f9f9f9;
            border-radius: 5px;
            break-inside: avoid;
        }

        .book-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
            max-height: 40px;
            overflow: hidden;
        }

        .book-info {
            font-size: 11px;
            color: #666;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .barcode-container {
            margin: 15px 0;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .barcode-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
        }

        .isbn-text {
            font-family: monospace;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
            color: #000;
        }

        .error-message {
            color: #d32f2f;
            font-style: italic;
            padding: 10px;
            background: #ffebee;
            border-radius: 3px;
        }

        .print-controls {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
        }

        .btn {
            padding: 8px 16px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        @media screen and (max-width: 768px) {
            .barcode-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Print Controls (hidden when printing) -->
    <div class="print-controls no-print">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak
        </button>
        <button class="btn btn-secondary" onclick="window.close()">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>BARCODE ISBN - PERPUSTAKAAN PT KANISIUS</h1>
        <p>Tanggal Cetak: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Total Buku: <?php echo count($books); ?> item</p>
    </div>

    <!-- Barcode Grid -->
    <div class="barcode-grid">
        <?php
        $counter = 0;
        foreach ($books as $book):
            $counter++;

            // Get ISBN for barcode
            $isbn = !empty($book['isbn']) ? $book['isbn'] : null;

            // Format ISBN for display
            $formatted_isbn = '';
            if ($isbn && strlen($isbn) === 13) {
                $formatted_isbn = 'ISBN ' . substr($isbn, 0, 3) . '-' . substr($isbn, 3, 1) . '-' .
                    substr($isbn, 4, 6) . '-' . substr($isbn, 10, 2) . '-' . substr($isbn, 12, 1);
            } else if ($isbn) {
                $formatted_isbn = 'ISBN ' . $isbn;
            }
        ?>
            <div class="barcode-item">
                <!-- Book Title -->
                <div class="book-title"><?php echo htmlspecialchars($book['judulBuku']); ?></div>

                <!-- Book Info -->
                <div class="book-info">
                    <strong>Pengarang:</strong> <?php echo htmlspecialchars($book['pengarang']); ?><br>
                    <strong>Penerbit:</strong> <?php echo htmlspecialchars($book['penerbit']); ?> (<?php echo $book['thnTerbit']; ?>)
                </div>

                <!-- Barcode -->
                <div class="barcode-container">
                    <?php if ($isbn): ?>
                        <?php
                        // Generate barcode menggunakan model
                        $CI = &get_instance();
                        $barcode_base64 = $CI->Model->generateBarcode($isbn);

                        if ($barcode_base64): ?>
                            <div>
                                <img src="data:image/png;base64,<?php echo $barcode_base64; ?>"
                                    alt="Barcode <?php echo $isbn; ?>" />
                                <div class="isbn-text"><?php echo $formatted_isbn; ?></div>
                                <div style="font-size: 10px; color: #999; margin-top: 3px;">
                                    <?php echo $isbn; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="error-message">
                                <strong>Error:</strong> Gagal membuat barcode<br>
                                ISBN: <?php echo htmlspecialchars($isbn); ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="error-message">
                            <strong>Tidak ada ISBN</strong><br>
                            Buku ini tidak memiliki ISBN yang valid untuk barcode
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            // Add page break setiap 6 item untuk print yang lebih rapi
            if ($counter % 6 == 0 && $counter < count($books)): ?>
                <div class="page-break"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- Footer -->
    <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ccc; font-size: 12px; color: #666;">
        © <?php echo date('Y'); ?> PT Kanisius - Sistem Perpustakaan<br>
        Dicetak pada: <?php echo date('d F Y, H:i:s'); ?>
    </div>

    <script>
        // Auto print ketika halaman dimuat (opsional)
        // window.onload = function() {
        //     window.print();
        // }

        // Fungsi untuk print
        function printPage() {
            window.print();
        }

        // Fungsi untuk tutup window
        function closeWindow() {
            window.close();
        }
    </script>
</body>

</html>