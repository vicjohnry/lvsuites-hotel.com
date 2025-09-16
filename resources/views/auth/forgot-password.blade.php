{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Password Reset</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        body {
            background-image: url('images/backgroundd.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-900 bg-opacity-70">
    <div class="w-full max-w-md px-8 py-10 bg-white bg-opacity-90 rounded-xl shadow-lg form-container">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Forgot your password?</h2>
        <p class="text-sm text-gray-600 mb-6 text-center">
            No problem. Just let us know your email address and we will email you a password reset link.
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-green-500 transition duration-200">
                    Email Password Reset Link
                </button>
            </div>
        </form>
    </div>
</body>

</html> --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Password Reset</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        body {
            background-image: url('images/backgroundd.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-900 bg-opacity-70">
    <div class="w-full max-w-md px-8 py-10 bg-white bg-opacity-90 rounded-xl shadow-lg form-container">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Forgot your password?</h2>
        <p class="text-sm text-gray-600 mb-6 text-center">
            No problem. Just let us know your email address and we will email you a password reset link.
        </p>

        @if (session('status'))
            <div class="text-green-600 text-center mb-4 font-medium">
                {{ session('status') }}
            </div>
        @else
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- <div class="flex justify-end mt-6">
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-green-500 transition duration-200">
                        Email Password Reset Link
                    </button>
                </div> --}}

                <div class="flex justify-end mt-6">
                    <button id="submitBtn" type="submit"
                     class="flex items-center justify-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-green-500 transition duration-200">
                         <span id="btnText">Email Password Reset Link</span>
                   <i id="spinner" class="fas fa-spinner fa-spin hidden"></i>
                   </button>
                </div>

            </form>
        @endif
    </div>

<script>
    const form = document.querySelector("form");
    const submitBtn = document.getElementById("submitBtn");
    const spinner = document.getElementById("spinner");
    const btnText = document.getElementById("btnText");

    form.addEventListener("submit", function () {
        submitBtn.disabled = true;
        spinner.classList.remove("hidden");
        btnText.textContent = "Sending...";
    });
</script>

</body>

</html>
