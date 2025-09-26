<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biaya Operasional Manajemen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-800 text-white p-6 space-y-4">
            <h2 class="text-xl font-bold mb-6">📊 Studi Kelayakan</h2>
            <ul class="space-y-2">
                <li><a href="bahan.php" class="block px-3 py-2 rounded hover:bg-blue-600">Bahan Tidak 1 Kali Pakai</a></li>
                <li><a href="biaya_menu.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya Per Menu</a></li>
                <li><a href="perlengkapan.php" class="block px-3 py-2 rounded hover:bg-blue-600">Perlengkapan & Peralatan</a></li>
                <li><a href="sdm.php" class="block px-3 py-2 rounded hover:bg-blue-600">SDM</a></li>
                <li><a href="biaya_om.php" class="block px-3 py-2 rounded bg-blue-600">Biaya OM</a></li>
                <li><a href="biaya.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya</a></li>
                <li><a href="hutang.php" class="block px-3 py-2 rounded hover:bg-blue-600">Hutang</a></li>
                <li><a href="laba.php" class="block px-3 py-2 rounded hover:bg-blue-600">Laporan Laba Rugi</a></li>
                <li><a href="financial.php" class="block px-3 py-2 rounded hover:bg-blue-600">Financial Pro</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 space-y-10">
            <section class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">💡 Biaya Operasional Manajemen</h1>

                <!-- Form Biaya OM -->
                <form id="formBiayaOM" class="space-y-4">
                    <input type="hidden" id="editIndexOM">

                    <div>
                        <label class="block text-sm font-medium">Jenis Biaya</label>
                        <input type="text" id="jenisBiaya" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Total Biaya (Rp)</label>
                        <input type="number" id="totalBiaya" class="w-full border rounded p-2">
                    </div>

                    <button type="button" onclick="tambahBiayaOM()"
                        class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
                </form>

                <!-- Tabel Biaya OM -->
                <div class="mt-6">
                    <table class="w-full border text-left">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-4 py-2">Jenis Biaya</th>
                                <th class="border px-4 py-2">Total Biaya</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelBiayaOM"></tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Total Biaya</td>
                                <td class="border px-4 py-2" id="grandTotal">Rp 0</td>
                                <td></td>
                            </tr>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Biaya perhari</td>
                                <td class="border px-4 py-2" id="grandPerHari">Rp 0</td>
                                <td></td>
                            </tr>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Biaya Permenu</td>
                                <td class="border px-4 py-2" id="grandPerMenu">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        let dataOM = [];

        function renderTableOM() {
            let tabel = document.getElementById('tabelBiayaOM');
            tabel.innerHTML = "";
            let totalBiaya = 0;

            dataOM.forEach((item, index) => {
                totalBiaya += item.total;
                let row = `<tr>
        <td class="border px-4 py-2">${item.jenis}</td>
        <td class="border px-4 py-2">Rp ${item.total.toLocaleString()}</td>
        <td class="border px-4 py-2 space-x-2">
          <button onclick="editBiayaOM(${index})" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>
          <button onclick="deleteBiayaOM(${index})" class="bg-red-600 text-white px-2 py-1 rounded">Delete</button>
        </td>
      </tr>`;
                tabel.innerHTML += row;
            });

            // Hitung tambahan
            let perHari = totalBiaya / 30;
            let perMenu = perHari / 30;

            document.getElementById('grandTotal').innerText = "Rp " + totalBiaya.toLocaleString();
            document.getElementById('grandPerHari').innerText = "Rp " + perHari.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('grandPerMenu').innerText = "Rp " + perMenu.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function tambahBiayaOM() {
            let jenis = document.getElementById('jenisBiaya').value;
            let total = parseFloat(document.getElementById('totalBiaya').value) || 0;
            let editIndex = document.getElementById('editIndexOM').value;

            if (editIndex) {
                dataOM[editIndex] = {
                    jenis,
                    total
                };
                document.getElementById('editIndexOM').value = "";
            } else {
                dataOM.push({
                    jenis,
                    total
                });
            }

            renderTableOM();
            document.getElementById('formBiayaOM').reset();
        }

        function editBiayaOM(index) {
            let item = dataOM[index];
            document.getElementById('jenisBiaya').value = item.jenis;
            document.getElementById('totalBiaya').value = item.total;
            document.getElementById('editIndexOM').value = index;
        }

        function deleteBiayaOM(index) {
            dataOM.splice(index, 1);
            renderTableOM();
        }
    </script>

</body>

</html>