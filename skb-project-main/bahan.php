<?php
include 'db.php';

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_bahan = $_POST['nama_bahan'] ?? '';
    $biaya_total = $_POST['biaya_total'] ?? 0;
    $jumlah_pemakaian = $_POST['jumlah_pemakaian'] ?? 0;

    $sql = "INSERT INTO bahan (nama_bahan, biaya_total, jumlah_pemakaian, created_at) 
            VALUES ('$nama_bahan', '$biaya_total', '$jumlah_pemakaian', NOW())";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'>
                        ✅ Data berhasil disimpan
                        <span class='closebtn' onclick=\"this.parentElement.style.display='none';\">&times;</span>
                    </div>";
    } else {
        $message = "<div class='alert error'>
                        ❌ Error: " . $conn->error . "
                        <span class='closebtn' onclick=\"this.parentElement.style.display='none';\">&times;</span>
                    </div>";
    }
}

$result = $conn->query("SELECT * FROM bahan");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bahan Tidak 1 Kali Pakai (Debug)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-blue-800 text-white p-6 space-y-4">
            <h2 class="text-xl font-bold mb-6">📊 Studi Kelayakan</h2>
            <ul class="space-y-2">
                <li><a href="bahan.php" class="block px-3 py-2 rounded hover:bg-blue-600">Bahan Tidak 1 Kali Pakai</a></li>
                <li><a href="biaya_menu.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya Per Menu</a></li>
                <li><a href="perlengkapan.php" class="block px-3 py-2 rounded hover:bg-blue-600">Perlengkapan Tambahan</a></li>
                <li><a href="sdm.php" class="block px-3 py-2 rounded hover:bg-blue-600">SDM</a></li>
                <li><a href="biaya_om.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya OM</a></li>
                <li><a href="biaya.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya</a></li>
                <li><a href="hutang.php" class="block px-3 py-2 rounded hover:bg-blue-600">Hutang</a></li>
                <li><a href="laba.php" class="block px-3 py-2 rounded hover:bg-blue-600">Laporan Laba Rugi</a></li>
                <li><a href="financial.php" class="block px-3 py-2 rounded hover:bg-blue-600">Financial Pro</a></li>
            </ul>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-2xl font-bold mb-6">🛠️ Bahan Tidak 1 Kali Pakai</h1>


            <form method="POST" action="" class="bg-white shadow rounded-lg p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium">Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Biaya Total (Rp)</label>
                    <input type="number" name="biaya_total" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Banyak Pemakaian</label>
                    <input type="number" name="jumlah_pemakaian" class="w-full border rounded p-2" required>
                </div>

                <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
            </form>

            <!-- Tabel Hasil -->
            <div class="mt-6 bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold mb-4">Daftar Bahan Tidak 1 Kali Pakai</h2>
                <table class="w-full border text-left">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">Nama Bahan</th>
                            <th class="border px-4 py-2">Biaya Total</th>
                            <th class="border px-4 py-2">Banyak Pemakaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_bahan']) ?></td>
                                    <td class="border px-4 py-2">Rp <?= number_format($row['biaya_total'], 0, ',', '.') ?></td>
                                    <td class="border px-4 py-2"><?= htmlspecialchars($row['jumlah_pemakaian']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center p-4">Belum ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>