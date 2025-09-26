<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Studi Kelayakan Usaha</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between items-center shadow-md">
        <h1 class="text-lg font-bold">Studi Kelayakan Usaha</h1>
        <div class="space-x-4">
            <a href="dashboard.html" class="hover:underline">Dashboard</a>
            <a href="profile.html" class="hover:underline">Profil</a>
            <a href="index.html" class="hover:underline">Logout</a>
        </div>
    </nav>

    <!-- Content -->
    <div class="p-6">
        <!-- Welcome Section -->
        <div class="bg-white rounded-2xl shadow p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800">Selamat Datang, <span class="text-blue-700">User</span> 🎉</h2>
            <p class="text-gray-600 mt-2">Anda berhasil login ke sistem studi kelayakan usaha. Silakan pilih menu untuk memulai analisis bisnis Anda.</p>
        </div>

        <!-- Menu Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-white shadow rounded-2xl p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700 mb-2">Buat Studi Kelayakan</h3>
                <p class="text-gray-600 mb-4">Mulai analisis kelayakan usaha Anda dengan memasukkan data keuangan.</p>
                <a href="studi.php" class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800">Mulai</a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white shadow rounded-2xl p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700 mb-2">Riwayat Analisis</h3>
                <p class="text-gray-600 mb-4">Lihat kembali hasil studi kelayakan usaha yang sudah pernah Anda buat.</p>
                <a href="riwayat.php" class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800">Lihat</a>
            </div>

            <!-- Card 3 -->
            <div class="bg-white shadow rounded-2xl p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-blue-700 mb-2">Profil Akun</h3>
                <p class="text-gray-600 mb-4">Kelola informasi akun Anda seperti nama, email, dan password.</p>
                <a href="profil.php" class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800">Kelola</a>
            </div>
        </div>
    </div>

</body>

</html>