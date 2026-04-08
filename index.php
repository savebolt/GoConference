<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Go Conference</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-md w-96">
    <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">
        Go Conference
    </h1>

    <form action="actions/login_process.php" method="POST">
        <div class="mb-4">
            <label>Username</label>
            <input type="text" name="username" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2">
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded">
            Login
        </button>
    </form>

    <p class="text-center mt-4">
        No account?
        <a href="register.php" class="text-blue-600">Register here</a>
    </p>
</div>

</body>
</html>