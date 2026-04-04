<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembayaran Premium</title> 
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> 
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --secondary: #10b981;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        } 

        .container {
            width: 100%;
            max-width: 580px;
            background: var(--card-bg);
            padding: 2.5rem;
            border-radius: var(--radius);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }

        header { text-align: center; margin-bottom: 2.5rem; }
        header h1 { font-size: 1.75rem; font-weight: 800; color: var(--text-dark); margin-bottom: 0.5rem; }
        header p { color: var(--text-muted); font-size: 0.9375rem; }

        .form-group { margin-bottom: 1.75rem; } 

        label { 
            display: block; 
            margin-bottom: 0.75rem; 
            font-weight: 600; 
            font-size: 0.9rem;
            color: var(--text-dark);
        } 

        .input-wrapper { position: relative; }
        .input-wrapper span {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-weight: 600;
        }

        input[type="number"], input[type="text"] { 
            width: 100%; 
            padding: 0.875rem 1rem; 
            padding-left: 3rem;
            border: 1.5px solid var(--border); 
            border-radius: 12px; 
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s;
            background: #fdfdfd;
        } 

        #inputDetail { padding-left: 1rem; }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background: #fff;
        }

        /* Payment Methods Grid */
        .methods-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 480px) {
            .methods-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1); }

        .method-card {
            border: 1.5px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            position: relative;
        }

        .method-card svg {
            width: 24px;
            height: 24px;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .method-card span {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .method-card:hover {
            border-color: var(--primary-light);
            background: rgba(99, 102, 241, 0.02);
            transform: translateY(-2px);
        }

        .method-card.selected {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.05);
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.1);
        }

        .method-card.selected svg { color: var(--primary); }
        .method-card.selected span { color: var(--primary); }

        .btn-submit { 
            width: 100%;
            background-color: var(--primary); 
            color: white; 
            border: none; 
            padding: 1rem;
            border-radius: 12px;
            cursor: pointer; 
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
            margin-top: 1rem;
        } 

        .btn-submit:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        /* Result Styles */
        .receipt { 
            margin-top: 2.5rem; 
            padding: 2.5rem; 
            border: 2.5px solid var(--border); 
            border-radius: 20px; 
            background: #fff; 
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        } 

        .receipt::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .receipt h3 {
            font-size: 1.125rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .line { border-top: 1.5px dashed var(--border); margin: 1.25rem 0; }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.9375rem;
        }

        .row .label { color: var(--text-muted); font-weight: 500; }
        .row .value { color: var(--text-dark); font-weight: 600; }

        .total-row {
            margin-top: 0.5rem;
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label { font-weight: 800; color: var(--text-dark); }
        .total-value { font-weight: 800; font-size: 1.5rem; color: var(--primary); }

        .discount-badge {
            background: #ecfdf5;
            color: var(--secondary);
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
        }
    </style> 
</head> 
<body> 
    <div class="container">
        <header>
            <h1>Pembayaran</h1>
            <p>Silakan isi detail pembayaran Anda di bawah ini</p>
        </header>
    
        <form id="paymentForm" method="POST" action=""> 
            <div class="form-group"> 
                <label for="jumlah">Jumlah Pembayaran</label> 
                <div class="input-wrapper">
                    <span>Rp</span>
                    <input type="number" id="jumlah" name="jumlah" min="1000" placeholder="0" required> 
                </div>
            </div> 

            <div class="form-group">
                <label>Pilih Metode Pembayaran</label>
                <div class="methods-grid">
                    <div class="method-card" onclick="selectMethod('Transfer Bank')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <span>Bank</span>
                    </div>
                    <div class="method-card" onclick="selectMethod('Virtual Account')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        <span>VA</span>
                    </div>
                    <div class="method-card" onclick="selectMethod('QRIS')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        <span>QRIS</span>
                    </div>
                    <div class="method-card" onclick="selectMethod('E-Wallet')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                        <span>E-Wallet</span>
                    </div>
                    <div class="method-card" onclick="selectMethod('COD')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path><path d="M16.5 9.4 7.55 4.24"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><line x1="12" y1="22" x2="12" y2="12"></line><circle cx="18.5" cy="15.5" r="2.5"></circle><path d="M10.27 15.89 12.69 14"></path></svg>
                        <span>COD</span>
                    </div>
                </div>
                <!-- Hidden inputs to be updated by JS -->
                <input type="hidden" id="metode" name="metode" required>
            </div>

            <div class="form-group" id="detailMetode" style="display: none;"> 
                <label id="labelDetail"></label> 
                <input type="text" id="inputDetail" name="detailMetode" placeholder=""> 
            </div> 
            <button type="submit" name="proses" class="btn-submit">Bayar Sekarang</button> 
        </form> 
    
        <!-- Tampilan Hasil --> 
        <?php 
        require 'pembayaran.php'; 
    
        if (isset($_POST['proses'])) { 
            $jumlahAwal = (float)$_POST['jumlah']; 
            $metodeBayar = $_POST['metode']; 
            $detailMetode = $_POST['detailMetode'] ?? "-"; 
    
            // Inisialisasi objek sesuai metode 
            switch ($metodeBayar) { 
                case "Transfer Bank": $pembayaran = new TransferBank(); break; 
                case "Virtual Account": $pembayaran = new VirtualAccount(); break; 
                case "QRIS": $pembayaran = new QRIS(); break; 
                case "E-Wallet": $pembayaran = new EWallet(); break; 
                case "COD": $pembayaran = new COD(); break; 
                default: 
                    echo "<div class='receipt' style='border-color: #ef4444;'>Pilih metode pembayaran!</div>"; 
                    exit; 
            } 
    
            $pembayaran->setJumlah($jumlahAwal); 
            $jumlahAkhir = $pembayaran->hitungTotal(); 
            $potongan = $pembayaran->hitungDiskon();
    
            echo "<div class='receipt'>"; 
            echo "<h3>Ringkasan Pembayaran</h3>"; 
            echo "<div class='row'><span class='label'>Metode</span> <span class='value'>" . htmlspecialchars($metodeBayar) . "</span></div>"; 
            echo "<div class='row'><span class='label'>Detail</span> <span class='value'>" . htmlspecialchars($detailMetode) . "</span></div>"; 
            echo "<div class='line'></div>";
            echo "<div class='row'><span class='label'>Jumlah Awal</span> <span class='value'>Rp " . number_format($jumlahAwal, 0, ',', '.') . "</span></div>"; 
            
            if ($pembayaran->getDiskon() > 0) { 
                echo "<div class='row'><span class='label'>Potongan <span class='discount-badge'>" . $pembayaran->getDiskon() . "%</span></span> <span class='value' style='color: var(--secondary)'>- Rp " . number_format($potongan, 0, ',', '.') . "</span></div>"; 
            } 
            
            echo "<div class='total-row'><span class='total-label'>Total Bayar</span> <span class='total-value'>Rp " . number_format($jumlahAkhir, 0, ',', '.') . "</span></div>"; 
            echo "</div>"; 
        } 
        ?> 
    </div>

    <script> 
        function selectMethod(methodName) {
            // Update hidden input
            document.getElementById('metode').value = methodName;

            // Visual update
            const cards = document.querySelectorAll('.method-card');
            cards.forEach(card => {
                card.classList.remove('selected');
                const text = card.querySelector('span').textContent;
                if (
                    (methodName === 'Transfer Bank' && text === 'Bank') ||
                    (methodName === 'Virtual Account' && text === 'VA') ||
                    (text === methodName)
                ) {
                    card.classList.add('selected');
                }
            });

            tampilkanDetailMetode(methodName);
        }

        function tampilkanDetailMetode(metode) { 
            const detailDiv = document.getElementById('detailMetode'); 
            const labelDetail = document.getElementById('labelDetail'); 
            const inputDetail = document.getElementById('inputDetail'); 
 
            if (metode) { 
                detailDiv.style.display = 'block'; 
                inputDetail.required = true;
                switch (metode) { 
                    case "Transfer Bank": 
                        labelDetail.textContent = "Nama Bank"; 
                        inputDetail.placeholder = "Contoh: BCA, Mandiri"; 
                        break; 
                    case "Virtual Account": 
                        labelDetail.textContent = "Nomor VA"; 
                        inputDetail.placeholder = "Contoh: 1234567890"; 
                        break; 
                    case "QRIS": 
                        labelDetail.textContent = "Nama Merchant QRIS"; 
                        inputDetail.placeholder = "Contoh: Toko ABC"; 
                        break; 
                    case "E-Wallet": 
                        labelDetail.textContent = "Nama E-Wallet"; 
                        inputDetail.placeholder = "Contoh: OVO, Gopay"; 
                        break; 
                    case "COD": 
                        labelDetail.textContent = "Alamat Pengiriman"; 
                        inputDetail.placeholder = "Masukkan alamat lengkap"; 
                        break; 
                } 
            } else { 
                detailDiv.style.display = 'none'; 
                inputDetail.required = false;
            } 
        } 
    </script> 
</body> 
</html>
