<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Studi Kelayakan Usaha</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <!-- Card Login -->
    <div class="bg-white shadow-lg rounded-2xl w-full max-w-md p-8">
        <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">
            Login Sistem Studi Kelayakan Usaha
        </h2>

        <!-- Form -->
        <form action="/dashboard" method="POST" class="space-y-5">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Tombol Login -->
            <button type="submit"
                class="w-full bg-blue-700 text-white font-semibold py-2 rounded-lg shadow hover:bg-blue-800 transition">
                Masuk
            </button>
        </form>

        <!-- Link tambahan -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>
                Belum punya akun?
                <a href="register.php" class="text-blue-600 font-semibold hover:underline">Daftar</a>
            </p>
            <p class="mt-2">
                <a href="lupa sandi.php" class="text-blue-500 hover:underline">Lupa password?</a>
            </p>
        </div>
    </div>

</body>

</html>