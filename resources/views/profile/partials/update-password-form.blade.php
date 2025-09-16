<section>
    <style>
        .alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: 90%;
            max-width: 400px;
            display: none;
        }
    </style>
    <div class="card mb-6">
        <header>
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Update Password') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Ensure your account is using a long, random password to stay secure.') }}
            </p>
        </header>
        <div class="card-body pt-4">

            @if (session('success'))
                <div class="alert alert-success mt-3" id="successMessage">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger mt-3" id="errorMessage">
                    {{ session('error') }}
                </div>
            @endif

            <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('put')

                <div class="space-y-5">
                    <div class="flex flex-col md:flex-row md:items-center">
                        <label for="update_password_current_password"
                            class="md:w-1/3 text-sm font-medium text-gray-700 mb-1 md:mb-0">
                            Current Password
                        </label>
                        <div class="md:w-2/3">
                            <input id="update_password_current_password" name="current_password" type="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:outline-none"
                                autocomplete="current-password" required />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-sm text-red-600" />
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center">
                        <label for="update_password_password"
                            class="md:w-1/3 text-sm font-medium text-gray-700 mb-1 md:mb-0">
                            New Password
                        </label>
                        <div class="md:w-2/3">
                            <input id="update_password_password" name="password" type="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:outline-none"
                                autocomplete="new-password" required />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-sm text-red-600" />
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center">
                        <label for="update_password_password_confirmation"
                            class="md:w-1/3 text-sm font-medium text-gray-700 mb-1 md:mb-0">
                            Confirm Password
                        </label>
                        <div class="md:w-2/3">
                            <input id="update_password_password_confirmation" name="password_confirmation"
                                type="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-500 focus:outline-none"
                                autocomplete="new-password" required />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-start mt-4">
                    <button type="submit" class="btn btn-primary me-3" style="background-color: grey; color: white;">
                        Save
                    </button>

                    {{-- @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium">
                    Saved.
                </p>
            @endif --}}
                </div>
            </form>
        </div>

        <script>
            $(document).ready(function() {
                if ($('#successMessage').length) {
                    $('#successMessage').fadeIn(500);

                    setTimeout(function() {
                        $('#successMessage').fadeOut(500);
                    }, 5000);
                }

                if ($('#errorMessage').length) {
                    $('#errorMessage').fadeIn(500);

                    setTimeout(function() {
                        $('#errorMessage').fadeOut(500);
                    }, 5000);
                }
            });
        </script>

</section>
