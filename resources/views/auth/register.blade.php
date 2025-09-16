<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('images/background1.jpg');
            background-size: cover;
            background-position: center;
        }

        .form-container {
            background: linear-gradient(135deg, #6EE7B7, #3B82F6);
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-hover:hover {
            background: #10B981;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-4xl form-container p-6 rounded-lg shadow-md flex border border-gray-300">

            <div class="w-1/2 p-6 border-r">
                <h2 class="text-center text-2xl font-bold mb-4 text-white">Register</h2>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required autocomplete="given-name">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required autocomplete="family-name">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-white">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required autocomplete="username">
                    </div>

                    <input type="hidden" name="role" value="guest">

                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-white">Password</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required autocomplete="new-password">
                        <i onclick="togglePassword()"
                            class="fas fa-eye absolute right-4 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500"></i>
                    </div>

                    <div class="mb-6 relative">
                        <label class="block text-sm font-medium text-white">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="confirm_password"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required autocomplete="new-password">
                        <i onclick="toggleConfirmPassword()"
                            class="fas fa-eye absolute right-4 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500"></i>
                    </div>


                    <div class="flex justify-between items-center mb-4">
                        <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">
                            Already registered? Log in
                        </a>
                    </div>

                    <button id="registerBtn" type="submit"
                        class="w-full bg-green-600 text-white py-2 rounded-lg btn-hover flex items-center justify-center gap-2">
                        <span>REGISTER</span>
                        <svg id="spinner" class="hidden animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="w-1/2 p-6 flex items-center justify-center">
                <img src="images/logo2.jpg" alt="Your Image" class="object-cover w-full h-full rounded-lg shadow-md">
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            passwordField.type = passwordField.type === 'password' ? 'text' : 'password';
        }

        function toggleConfirmPassword() {
            const confirmPasswordField = document.getElementById('confirm_password');
            confirmPasswordField.type = confirmPasswordField.type === 'password' ? 'text' : 'password';
        }

        const form = document.querySelector('form');
        const spinner = document.getElementById('spinner');
        const registerBtn = document.getElementById('registerBtn');

        form.addEventListener('submit', function() {
            registerBtn.disabled = true;
            spinner.classList.remove('hidden');
        });
    </script>


</body>

</html>
