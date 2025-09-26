<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Biaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <?php include "sidebar.php"; ?>

    <!-- Konten Utama -->
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-2xl font-bold mb-4">Rekapitulasi Biaya</h1>

        <!-- Input Harga Jual -->
        <div class="mb-6">
            <label class="block font-medium">Harga Jual (Rp)</label>
            <input type="number" id="hargaJual" class="w-64 border p-2 rounded" placeholder="Masukkan harga jual">
        </div>

        <!-- Pilih Bahan -->
        <h2 class="text-lg font-semibold mb-2">Pilih Bahan untuk Menu</h2>
        <div id="bahanList" class="mb-6 space-y-2">
            <!-- Checkbox bahan di-generate dari backend -->
        </div>

        <!-- Button Hitung -->
        <div class="mb-6">
            <button onclick="hitungBiaya()" class="bg-blue-600 text-white px-4 py-2 rounded">Hitung</button>
        </div>

        <!-- Tabel Rekap Biaya -->
        <table class="w-full border text-sm">
            <tbody id="rekapTabel">
                <tr>
                    <td class="border px-4 py-2">Biaya Bahan Baku</td>
                    <td class="border px-4 py-2" id="biayaBahan">Rp0</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">Biaya Peralatan & Perlengkapan</td>
                    <td class="border px-4 py-2" id="biayaPerlengkapan">Rp0</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">Biaya Tenaga Kerja</td>
                    <td class="border px-4 py-2" id="biayaSDM">Rp0</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">Biaya Operasional (OM)</td>
                    <td class="border px-4 py-2" id="biayaOM">Rp0</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">Biaya Utang</td>
                    <td class="border px-4 py-2" id="biayaHutang">Rp0</td>
                </tr>
                <tr class="font-bold bg-gray-200">
                    <td class="border px-4 py-2">Total Biaya</td>
                    <td class="border px-4 py-2" id="totalBiaya">Rp0</td>
                </tr>
                <tr class="font-bold">
                    <td class="border px-4 py-2">Laba Kotor</td>
                    <td class="border px-4 py-2" id="labaKotor">Rp0</td>
                </tr>
                <tr class="font-bold text-red-600">
                    <td class="border px-4 py-2">PPN (11%)</td>
                    <td class="border px-4 py-2" id="ppn">Rp0</td>
                </tr>
            </tbody>
        </table>
    </main>

    <script>
        // Dummy data bahan (nantinya dari DB)
        let bahanData = [{
                nama: "Daging rib eye Black Angus (250gr)",
                harga: 65000
            },
            {
                nama: "Garam (1 sendok)",
                harga: 24
            },
            {
                nama: "Lada hitam bubuk (2 sendok)",
                harga: 100
            },
            {
                nama: "Minyak zaitun (1 sendok)",
                harga: 9500
            },
            {
                nama: "Bawang putih (2 siung)",
                harga: 4000
            },
            {
                nama: "Rosemary (3 tangkai)",
                harga: 2333
            },
            {
                nama: "Mentega",
                harga: 3333
            },
            {
                nama: "Asparagus 167 gr",
                harga: 27000
            },
        ];

        // Dummy biaya lain (nantinya dari DB)
        let biayaLain = {
            perlengkapan: 1588,
            sdm: 13681,
            om: 18949,
            hutang: 8288
        };

        // Generate checkbox bahan
        let listDiv = document.getElementById("bahanList");
        bahanData.forEach((bahan, i) => {
            let div = document.createElement("div");
            div.innerHTML = `
    <label>
      <input type="checkbox" value="${bahan.harga}" class="bahanItem"> 
      ${bahan.nama} - ${formatRupiah(bahan.harga)}
    </label>`;
            listDiv.appendChild(div);
        });

        function formatRupiah(angka) {
            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR"
            }).format(angka);
        }

        function hitungBiaya() {
            let hargaJual = parseFloat(document.getElementById("hargaJual").value);

            // Hitung total bahan yang dipilih
            let totalBahan = 0;
            document.querySelectorAll(".bahanItem:checked").forEach(item => {
                totalBahan += parseFloat(item.value);
            });

            let totalBiaya = totalBahan + biayaLain.perlengkapan + biayaLain.sdm + biayaLain.om + biayaLain.hutang;
            let labaKotor = hargaJual - totalBiaya;
            let ppn = labaKotor * 0.11;

            document.getElementById("biayaBahan").innerText = formatRupiah(totalBahan);
            document.getElementById("biayaPerlengkapan").innerText = formatRupiah(biayaLain.perlengkapan);
            document.getElementById("biayaSDM").innerText = formatRupiah(biayaLain.sdm);
            document.getElementById("biayaOM").innerText = formatRupiah(biayaLain.om);
            document.getElementById("biayaHutang").innerText = formatRupiah(biayaLain.hutang);
            document.getElementById("totalBiaya").innerText = formatRupiah(totalBiaya);
            document.getElementById("labaKotor").innerText = formatRupiah(labaKotor);
            document.getElementById("ppn").innerText = formatRupiah(ppn);
        }
    </script>
</body>

</html>