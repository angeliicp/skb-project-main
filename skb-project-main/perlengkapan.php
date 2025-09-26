<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perlengkapan & Peralatan</title>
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
                <li><a href="perlengkapan.php" class="block px-3 py-2 rounded bg-blue-600">Perlengkapan & Peralatan</a></li>
                <li><a href="sdm.php" class="block px-3 py-2 rounded hover:bg-blue-600">SDM</a></li>
                <li><a href="biaya_om.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya OM</a></li>
                <li><a href="biaya.php" class="block px-3 py-2 rounded hover:bg-blue-600">Biaya</a></li>
                <li><a href="hutang.php" class="block px-3 py-2 rounded hover:bg-blue-600">Hutang</a></li>
                <li><a href="laba.php" class="block px-3 py-2 rounded hover:bg-blue-600">Laporan Laba Rugi</a></li>
                <li><a href="financial.php" class="block px-3 py-2 rounded hover:bg-blue-600">Financial Pro</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 space-y-10">

            <!-- Card Perlengkapan -->
            <section class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">🧰 Perlengkapan</h1>

                <!-- Form Perlengkapan -->
                <form id="formPerlengkapan" class="space-y-4">
                    <input type="hidden" id="editIndexPerlengkapan">
                    <div>
                        <label class="block text-sm font-medium">Nama</label>
                        <input type="text" id="namaPerlengkapan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Harga Beli (Rp)</label>
                        <input type="number" id="hargaPerlengkapan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Masa Manfaat (hari)</label>
                        <input type="number" id="manfaatPerlengkapan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Penggunaan per Hari</label>
                        <input type="number" id="pakaiPerlengkapan" class="w-full border rounded p-2">
                    </div>

                    <button type="button" onclick="tambahPerlengkapan()"
                        class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
                </form>

                <!-- Tabel Perlengkapan -->
                <div class="mt-6">
                    <table class="w-full border text-left">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-4 py-2">Nama</th>
                                <th class="border px-4 py-2">Harga Beli</th>
                                <th class="border px-4 py-2">Masa Manfaat</th>
                                <th class="border px-4 py-2">Penggunaan/Hari</th>
                                <th class="border px-4 py-2">Biaya Per Menu</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelPerlengkapan"></tbody>
                    </table>
                </div>
            </section>

            <!-- Card Peralatan -->
            <section class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">🔧 Peralatan</h1>

                <!-- Form Peralatan -->
                <form id="formPeralatan" class="space-y-4">
                    <input type="hidden" id="editIndexPeralatan">
                    <div>
                        <label class="block text-sm font-medium">Nama</label>
                        <input type="text" id="namaPeralatan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Harga Beli (Rp)</label>
                        <input type="number" id="hargaPeralatan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Masa Manfaat (hari)</label>
                        <input type="number" id="manfaatPeralatan" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Penggunaan per Hari</label>
                        <input type="number" id="pakaiPeralatan" class="w-full border rounded p-2">
                    </div>

                    <button type="button" onclick="tambahPeralatan()"
                        class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
                </form>

                <!-- Tabel Peralatan -->
                <div class="mt-6">
                    <table class="w-full border text-left">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-4 py-2">Nama</th>
                                <th class="border px-4 py-2">Harga Beli</th>
                                <th class="border px-4 py-2">Masa Manfaat</th>
                                <th class="border px-4 py-2">Penggunaan/Hari</th>
                                <th class="border px-4 py-2">Biaya Per Menu</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelPeralatan"></tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <script>
        let dataPerlengkapan = [];
        let dataPeralatan = [];

        // Fungsi render tabel
        function renderTable(data, tabelId, editFn, deleteFn) {
            let tabel = document.getElementById(tabelId);
            tabel.innerHTML = "";
            data.forEach((item, index) => {
                let biayaMenu = (item.harga / item.manfaat / item.pakai) || 0;
                let row = `<tr>
        <td class="border px-4 py-2">${item.nama}</td>
        <td class="border px-4 py-2">Rp ${item.harga.toLocaleString()}</td>
        <td class="border px-4 py-2">${item.manfaat}</td>
        <td class="border px-4 py-2">${item.pakai}</td>
        <td class="border px-4 py-2">Rp ${biayaMenu.toLocaleString(undefined,{minimumFractionDigits:2, maximumFractionDigits:2})}</td>
        <td class="border px-4 py-2 space-x-2">
          <button onclick="${editFn}(${index})" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</button>
          <button onclick="${deleteFn}(${index})" class="bg-red-600 text-white px-2 py-1 rounded">Delete</button>
        </td>
      </tr>`;
                tabel.innerHTML += row;
            });
        }

        // Perlengkapan
        function tambahPerlengkapan() {
            let nama = document.getElementById('namaPerlengkapan').value;
            let harga = parseFloat(document.getElementById('hargaPerlengkapan').value) || 0;
            let manfaat = parseFloat(document.getElementById('manfaatPerlengkapan').value) || 0;
            let pakai = parseFloat(document.getElementById('pakaiPerlengkapan').value) || 0;
            let editIndex = document.getElementById('editIndexPerlengkapan').value;

            if (editIndex) {
                dataPerlengkapan[editIndex] = {
                    nama,
                    harga,
                    manfaat,
                    pakai
                };
                document.getElementById('editIndexPerlengkapan').value = "";
            } else {
                dataPerlengkapan.push({
                    nama,
                    harga,
                    manfaat,
                    pakai
                });
            }

            renderTable(dataPerlengkapan, 'tabelPerlengkapan', 'editPerlengkapan', 'deletePerlengkapan');
            document.getElementById('formPerlengkapan').reset();
        }

        function editPerlengkapan(index) {
            let item = dataPerlengkapan[index];
            document.getElementById('namaPerlengkapan').value = item.nama;
            document.getElementById('hargaPerlengkapan').value = item.harga;
            document.getElementById('manfaatPerlengkapan').value = item.manfaat;
            document.getElementById('pakaiPerlengkapan').value = item.pakai;
            document.getElementById('editIndexPerlengkapan').value = index;
        }

        function deletePerlengkapan(index) {
            dataPerlengkapan.splice(index, 1);
            renderTable(dataPerlengkapan, 'tabelPerlengkapan', 'editPerlengkapan', 'deletePerlengkapan');
        }

        // Peralatan
        function tambahPeralatan() {
            let nama = document.getElementById('namaPeralatan').value;
            let harga = parseFloat(document.getElementById('hargaPeralatan').value) || 0;
            let manfaat = parseFloat(document.getElementById('manfaatPeralatan').value) || 0;
            let pakai = parseFloat(document.getElementById('pakaiPeralatan').value) || 0;
            let editIndex = document.getElementById('editIndexPeralatan').value;

            if (editIndex) {
                dataPeralatan[editIndex] = {
                    nama,
                    harga,
                    manfaat,
                    pakai
                };
                document.getElementById('editIndexPeralatan').value = "";
            } else {
                dataPeralatan.push({
                    nama,
                    harga,
                    manfaat,
                    pakai
                });
            }

            renderTable(dataPeralatan, 'tabelPeralatan', 'editPeralatan', 'deletePeralatan');
            document.getElementById('formPeralatan').reset();
        }

        function editPeralatan(index) {
            let item = dataPeralatan[index];
            document.getElementById('namaPeralatan').value = item.nama;
            document.getElementById('hargaPeralatan').value = item.harga;
            document.getElementById('manfaatPeralatan').value = item.manfaat;
            document.getElementById('pakaiPeralatan').value = item.pakai;
            document.getElementById('editIndexPeralatan').value = index;
        }

        function deletePeralatan(index) {
            dataPeralatan.splice(index, 1);
            renderTable(dataPeralatan, 'tabelPeralatan', 'editPeralatan', 'deletePeralatan');
        }
    </script>

</body>

</html>