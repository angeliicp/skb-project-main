<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Perhitungan Hutang</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex h-screen bg-gray-100">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-800 text-white flex flex-col">
    <div class="p-4 text-lg font-bold border-b border-gray-700">Menu Studi</div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="bahan.php" class="block px-3 py-2 rounded hover:bg-gray-700">Bahan</a>
      <a href="biaya_menu.php" class="block px-3 py-2 rounded hover:bg-gray-700">Biaya Menu</a>
      <a href="perlengkapan.php" class="block px-3 py-2 rounded hover:bg-gray-700">Perlengkapan</a>
      <a href="sdm.php" class="block px-3 py-2 rounded hover:bg-gray-700">SDM</a>
      <a href="biaya_om.php" class="block px-3 py-2 rounded hover:bg-gray-700">Biaya OM</a>
      <a href="hutang.php" class="block px-3 py-2 rounded bg-gray-700">Hutang</a>
      <a href="laporan.php" class="block px-3 py-2 rounded hover:bg-gray-700">Laporan</a>
    </nav>
  </aside>

  <!-- Konten Utama -->
  <main class="flex-1 p-8 overflow-y-auto">
    <h1 class="text-2xl font-bold mb-4">Simulasi Hutang</h1>

    <!-- Form Input -->
    <form id="hutangForm" class="grid grid-cols-3 gap-4 mb-6">
      <div>
        <label class="block font-medium">Total Hutang (Rp)</label>
        <input type="number" id="totalHutang" class="w-full border p-2 rounded" required>
      </div>
      <div>
        <label class="block font-medium">Jangka Waktu (bulan)</label>
        <input type="number" id="jangkaWaktu" class="w-full border p-2 rounded" required>
      </div>
      <div>
        <label class="block font-medium">Bunga Pinjaman (%) per tahun</label>
        <input type="number" id="bungaPinjaman" class="w-full border p-2 rounded" required>
      </div>
      <div class="col-span-3">
        <button type="button" onclick="hitungHutang()" class="bg-blue-600 text-white px-4 py-2 rounded">
          Hitung
        </button>
      </div>
    </form>

    <!-- Tabel Hasil -->
    <div class="overflow-x-auto">
      <table class="w-full border text-sm text-center">
        <thead id="tabelHeader" class="bg-gray-200"></thead>
        <tbody id="tabelBody"></tbody>
      </table>
    </div>
  </main>

  <script>
    function formatRupiah(angka) {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR"
      }).format(angka);
    }

    function hitungHutang() {
      let totalHutang = parseFloat(document.getElementById("totalHutang").value);
      let jangkaWaktu = parseInt(document.getElementById("jangkaWaktu").value);
      let bungaPinjaman = parseFloat(document.getElementById("bungaPinjaman").value) / 100;

      let cicilanPokok = totalHutang / jangkaWaktu;

      // Header tabel
      let headerHTML = `
    <tr>
      <th class="border px-2 py-1">Bulan</th>
      <th class="border px-2 py-1">Total Hutang</th>
      <th class="border px-2 py-1">Cicilan Pokok</th>
      <th class="border px-2 py-1">Bunga Hutang</th>
      <th class="border px-2 py-1">Total Kebutuhan Kas</th>
      <th class="border px-2 py-1">Total Hutang/Bulan</th>
      <th class="border px-2 py-1">Biaya Hutang/Menu</th>
    </tr>`;
      document.getElementById("tabelHeader").innerHTML = headerHTML;

      let bodyHTML = "";
      let sisaHutang = totalHutang;

      for (let i = 1; i <= jangkaWaktu; i++) {
        let bunga = (sisaHutang * bungaPinjaman) / 12;
        let totalKas = cicilanPokok + bunga;
        let biayaMenu = totalKas / 30;

        bodyHTML += `
      <tr>
        <td class="border px-2 py-1">${i}</td>
        <td class="border px-2 py-1">${formatRupiah(sisaHutang)}</td>
        <td class="border px-2 py-1">${formatRupiah(cicilanPokok)}</td>
        <td class="border px-2 py-1">${formatRupiah(bunga)}</td>
        <td class="border px-2 py-1">${formatRupiah(totalKas)}</td>
        <td class="border px-2 py-1">${formatRupiah(totalKas)}</td>
        <td class="border px-2 py-1">${formatRupiah(biayaMenu)}</td>
      </tr>
    `;

        sisaHutang -= cicilanPokok;
      }

      document.getElementById("tabelBody").innerHTML = bodyHTML;
    }
  </script>

</body>

</html>