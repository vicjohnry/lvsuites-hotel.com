<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Two-Factor Verification</title>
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
    <div class="w-full max-w-md px-8 py-10 bg-white bg-opacity-90 rounded-xl shadow-lg">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Two-Factor Verification</h2>

        <form action="{{ route('two-factor.verify') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Enter your 2FA code</label>
                <input type="text" name="code" id="code" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <div class="flex justify-end">
                {{-- <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-green-500 transition duration-200">
                    Verify
                </button> --}}
                <button id="verifyBtn" type="submit"
    class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-green-500 transition duration-200 flex items-center justify-center gap-2">
    <span>Verify</span>
    <svg id="spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
        viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor"
            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
        </path>
    </svg>
   </button>

            </div>
        </form>

        @if ($errors->any())
            <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc pl-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    <script>
        const form = document.querySelector('form');
        const spinner = document.getElementById('spinner');
        const verifyBtn = document.getElementById('verifyBtn');

        form.addEventListener('submit', function () {
            verifyBtn.disabled = true;
            spinner.classList.remove('hidden');
        });
    </script>

</body>

</html>
