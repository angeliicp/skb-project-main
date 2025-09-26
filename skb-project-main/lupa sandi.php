<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Studi Kelayakan Usaha</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <!-- Card Lupa Password -->
    <div class="bg-white shadow-lg rounded-2xl w-full max-w-md p-8">
        <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">
            Lupa Password
        </h2>

        <p class="text-gray-600 text-sm text-center mb-6">
            Masukkan email yang terdaftar. Kami akan mengirimkan link untuk reset password ke email Anda.
        </p>

        <!-- Form -->
        <form action="login.html" method="POST" class="space-y-5">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Tombol Kirim -->
            <button type="submit"
                class="w-full bg-blue-700 text-white font-semibold py-2 rounded-lg shadow hover:bg-blue-800 transition">
                Kirim Link Reset
            </button>
        </form>

        <!-- Link tambahan -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>
                Ingat password?
                <a href="login.html" class="text-blue-600 font-semibold hover:underline">Login</a>
            </p>
        </div>
    </div>

</body>

</html>