<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Link to Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for the eye icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Custom background for the page */
        body {
            background-image: url('images/background1.jpg');
            background-size: cover;
            background-position: center;
        }

        /* Gradient background for the form container */
        .form-container {
            background: linear-gradient(135deg, #6EE7B7, #3B82F6);
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Button hover color */
        .btn-hover:hover {
            background: #10B981;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-4xl form-container p-6 rounded-lg shadow-md flex border border-gray-300">

            <!-- Login Section -->
            <div class="w-1/2 p-6 border-r">
                <h2 class="text-center text-2xl font-bold mb-4 text-white">Login</h2>

                @if ($errors->has('email'))
                    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-white">Email</label>
                        <input type="email" name="email" placeholder="Enter your email"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                    </div>

                    <div class="mb-6 relative">
                        <label class="block text-sm font-medium text-white">Password</label>
                        <input type="password" name="password" id="password" placeholder="Enter your password"
                            class="w-full px-3 py-2 border rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            required>
                        <!-- Show Password Icon (Non-colored Eye icon from FontAwesome) -->
                        <i onclick="togglePassword()"
                            class="fas fa-eye absolute right-4 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500"></i>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Forgot
                            Password?</a>

                        <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:underline">
                            Don't have an account? Register
                        </a>
                    </div>

                    <!-- Green Login Button -->
                    {{-- <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg btn-hover">LOG IN</button> --}}

                    <button id="loginBtn" type="submit"
                        class="w-full bg-green-600 text-white py-2 rounded-lg btn-hover flex items-center justify-center gap-2">
                        <span>LOG IN</span>
                        <svg id="spinner" class="hidden animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </button>

                </form>
            </div>

            <!-- Picture Section -->
            <div class="w-1/2 p-6 flex items-center justify-center">
                <img src="images/logo2.jpg" alt="Your Image" class="object-cover w-full h-full rounded-lg shadow-md">
            </div>

        </div>
    </div>

    <script>
        // Function to toggle the password visibility
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
        }
    </script>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordField = document.getElementById('password');
            passwordField.type = passwordField.type === 'password' ? 'text' : 'password';
        }

        // Show loading spinner on form submit
        const form = document.querySelector('form');
        const spinner = document.getElementById('spinner');
        const loginBtn = document.getElementById('loginBtn');

        form.addEventListener('submit', function(e) {
            // Optional: disable the button to prevent multiple submits
            loginBtn.disabled = true;

            // Show spinner
            spinner.classList.remove('hidden');

            // Optional: simulate loading if not yet connected to backend
            // setTimeout(() => {
            //     loginBtn.disabled = false;
            //     spinner.classList.add('hidden');
            //     alert("Fake login done!");
            // }, 2000);
        });
    </script>

</body>

</html>
