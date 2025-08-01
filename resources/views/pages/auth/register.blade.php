<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Besley&display=swap" rel="stylesheet">
</head>

<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <h1 class="text-5xl font-bold text-gray-800 mb-8 text-center" style="font-family: 'Besley', serif;">Sign In
            </h1>
            <div class="bg-blue-200 border-2 border-gray-800 rounded-lg p-10 text-center">

                <form action="/register" method="POST" class="space-y-4" onsubmit="return validateForm()">
                    @csrf

                    <div class="text-left">
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-2 uppercase"
                            style="font-family: 'Bebas Neue', sans-serif;">
                            Name
                        </label>
                        <input type="text" id="name" name="name" required
                            class="w-full px-3 py-3 border-2 border-gray-800 rounded-md bg-white text-base focus:outline-none focus:border-gray-600"
                            style="font-family: 'Besley', serif;">
                    </div>

                    <div class="text-left">
                        <label for="email" class="block text-sm font-bold text-gray-800 mb-2 uppercase"
                            style="font-family: 'Bebas Neue', sans-serif;">
                            Email
                        </label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-3 py-3 border-2 border-gray-800 rounded-md bg-white text-base focus:outline-none focus:border-gray-600"
                            style="font-family: 'Besley', serif;">
                    </div>

                    <div class="text-left">
                        <label for="role_pengguna" class="block text-sm font-bold text-gray-800 mb-2 uppercase"
                            style="font-family: 'Bebas Neue', sans-serif;">
                            Role
                        </label>
                        <select id="role_pengguna" name="role_pengguna" required
                            class="w-full px-3 py-3 border-2 border-gray-800 rounded-md bg-white text-base focus:outline-none focus:border-gray-600"
                            style="font-family: 'Besley', serif;">
                            <option value="" disabled selected>Pilih role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <div class="text-left relative">
                        <label for="password" class="block text-sm font-bold text-gray-800 mb-2 uppercase"
                            style="font-family: 'Bebas Neue', sans-serif;">
                            Password
                        </label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-3 py-3 border-2 border-gray-800 rounded-md bg-white text-base pr-10 focus:outline-none focus:border-gray-600"
                            style="font-family: 'Besley', serif;" oninput="checkPassword()">
                        <button type="button" onclick="togglePassword('password', 'toggleIcon1')"
                            class="absolute top-10 right-3 text-gray-600">
                            <i data-feather="eye" id="toggleIcon1"></i>
                        </button>
                        <p id="passwordRule" class="text-sm mt-1 text-left text-red-600 hidden">
                            Password minimal 6 karakter dan harus mengandung huruf dan angka.
                        </p>
                    </div>

                    <div class="text-left relative">
                        <label for="confirm_password" class="block text-sm font-bold text-gray-800 mb-2 uppercase"
                            style="font-family: 'Bebas Neue', sans-serif;">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="confirm_password" required
                            class="w-full px-3 py-3 border-2 border-gray-800 rounded-md bg-white text-base pr-10 focus:outline-none focus:border-gray-600"
                            style="font-family: 'Besley', serif;" oninput="checkPasswordMatch()">
                        <button type="button" onclick="togglePassword('confirm_password', 'toggleIcon2')"
                            class="absolute top-10 right-3 text-gray-600">
                            <i data-feather="eye" id="toggleIcon2"></i>
                        </button>
                        <p id="confirmError" class="text-sm mt-1 text-left text-red-600 hidden">
                            Password tidak cocok.
                        </p>
                    </div>

                    <div class="mt-2">
                        <button type="submit" id="submitBtn"
                            class="bg-pink-200 hover:bg-pink-300 border-2 border-gray-800 rounded-md px-8 py-3 text-base font-bold text-gray-800 uppercase cursor-pointer transition-colors duration-200 inline-flex items-center space-x-2">
                            <span>Sign In</span>
                            <span class="text-lg">→</span>
                        </button>
                    </div>

                    <div class="text-center">
                        <span class="text-sm text-gray-700">Sudah punya akun?
                            <a href="/login" class="text-blue-900 hover:underline font-semibold">Log In</a>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        feather.replace();

        function togglePassword(fieldId, iconId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.setAttribute("data-feather", "eye-off");
            } else {
                input.type = "password";
                icon.setAttribute("data-feather", "eye");
            }
            feather.replace();
        }

        function checkPassword() {
            const pass = document.getElementById('password').value;
            const ruleText = document.getElementById('passwordRule');
            const regex = /^(?=.*[a-zA-Z])(?=.*[0-9]).{6,}$/;

            if (!regex.test(pass)) {
                ruleText.classList.remove('hidden');
                return false;
            } else {
                ruleText.classList.add('hidden');
                return true;
            }
        }

        function checkPasswordMatch() {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const errorText = document.getElementById('confirmError');

            if (pass !== confirm) {
                errorText.classList.remove('hidden');
                return false;
            } else {
                errorText.classList.add('hidden');
                return true;
            }
        }

        function validateForm() {
            const validPassword = checkPassword();
            const match = checkPasswordMatch();
            return validPassword && match;
        }
    </script>
</body>

</html>
