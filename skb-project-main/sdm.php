<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDM</title>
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
                <li><a href="sdm.php" class="block px-3 py-2 rounded bg-blue-600">SDM</a></li>
                <li><a href="biaya_om.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya OM</a></li>
                <li><a href="biaya.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya</a></li>
                <li><a href="hutang.php" class="block px-3 py-2 rounded hover:bg-blue-600">Hutang</a></li>
                <li><a href="laba.php" class="block px-3 py-2 rounded hover:bg-blue-600">Laporan Laba Rugi</a></li>
                <li><a href="financial.php" class="block px-3 py-2 rounded hover:bg-blue-600">Financial Pro</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 space-y-10">
            <section class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">👥 SDM</h1>

                <!-- Form SDM -->
                <form id="formSDM" class="space-y-4">
                    <input type="hidden" id="editIndexSDM">

                    <div>
                        <label class="block text-sm font-medium">Jabatan</label>
                        <input type="text" id="jabatan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Gaji (Rp)</label>
                        <input type="number" id="gaji" class="w-full border rounded p-2">
                    </div>

                    <button type="button" onclick="tambahSDM()"
                        class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
                </form>

                <!-- Tabel SDM -->
                <div class="mt-6">
                    <table class="w-full border text-left">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-4 py-2">Jabatan</th>
                                <th class="border px-4 py-2">Gaji</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelSDM"></tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Total Gaji</td>
                                <td class="border px-4 py-2" id="totalGaji">Rp 0</td>
                                <td class="border px-4 py-2"></td>
                            </tr>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Biaya Gaji Perhari</td>
                                <td class="border px-4 py-2" id="gajiPerHari">Rp 0</td>
                                <td class="border px-4 py-2"></td>
                            </tr>
                            <tr class="bg-gray-100 font-bold">
                                <td class="border px-4 py-2 text-right">Biaya Gaji Perpelanggan</td>
                                <td class="border px-4 py-2" id="gajiPerMenu">Rp 0</td>
                                <td class="border px-4 py-2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        let dataSDM = [];

        function renderTableSDM() {
            let tabel = document.getElementById('tabelSDM');
            tabel.innerHTML = "";
            let total = 0;

            dataSDM.forEach((item, index) => {
                total += item.gaji;
                let row = `<tr>
        <td class="border px-4 py-2">${item.jabatan}</td>
        <td class="border px-4 py-2">Rp ${item.gaji.toLocaleString()}</td>
        <td class="border px-4 py-2 space-x-2">
          <button onclick="editSDM(${index})" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>
          <button onclick="deleteSDM(${index})" class="bg-red-600 text-white px-2 py-1 rounded">Delete</button>
        </td>
      </tr>`;
                tabel.innerHTML += row;
            });

            // Hitung tambahan
            let perHari = total / 30;
            let perMenu = perHari / 30;

            document.getElementById('totalGaji').innerText = "Rp " + total.toLocaleString();
            document.getElementById('gajiPerHari').innerText = "Rp " + perHari.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('gajiPerMenu').innerText = "Rp " + perMenu.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function tambahSDM() {
            let jabatan = document.getElementById('jabatan').value;
            let gaji = parseFloat(document.getElementById('gaji').value) || 0;
            let editIndex = document.getElementById('editIndexSDM').value;

            if (editIndex) {
                dataSDM[editIndex] = {
                    jabatan,
                    gaji
                };
                document.getElementById('editIndexSDM').value = "";
            } else {
                dataSDM.push({
                    jabatan,
                    gaji
                });
            }

            renderTableSDM();
            document.getElementById('formSDM').reset();
        }

        function editSDM(index) {
            let item = dataSDM[index];
            document.getElementById('jabatan').value = item.jabatan;
            document.getElementById('gaji').value = item.gaji;
            document.getElementById('editIndexSDM').value = index;
        }

        function deleteSDM(index) {
            dataSDM.splice(index, 1);
            renderTableSDM();
        }
    </script>

</body>

</html>