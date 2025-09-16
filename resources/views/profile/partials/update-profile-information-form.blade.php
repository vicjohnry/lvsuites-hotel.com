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

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                <div class="button-wrapper">
                    <img id="profilePicturePreview"
                        src="{{ Auth::check() && Auth::user()->profilePicture && Auth::user()->profilePicture->file_path ? asset('storage/' . Auth::user()->profilePicture->file_path) : asset('images/default-avatar.jpg') }}"
                        class="rounded-circle" width="100" height="100" style="object-fit: cover;">

                    @if (session('success'))
                        <div class="alert alert-success mt-3" id="successMessage">
                            {{ session('success') }}
                        </div>
                    @elseif(session('error'))
                        <div class="alert alert-danger mt-3" id="errorMessage">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('profile.updateProfilePicture') }}" method="POST"
                        enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <label for="upload" class="btn btn-primary me-3"
                            style="background-color: grey; color: white;">
                            <span class="d-none d-sm-block">Upload New Photo</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input type="file" id="upload" name="profile_picture" class="account-file-input"
                                hidden accept="image/png, image/jpeg" onchange="previewImage(event)">
                        </label>

                        <button type="submit" class="btn me-2"
                            style="background-color: grey; color: white; border: none;">
                            Upload
                        </button>

                    </form>

                    <form action="{{ route('profile.resetProfilePicture') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">Reset to Default</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function previewImage(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    var output = document.getElementById('profilePicturePreview');
                    output.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>


        <div class="card-body pt-4">
            <form id="formAccountSettings" method="POST" action="{{ route('profile.updateProfile') }}">
                @csrf
                @method('PUT')
                <div class="row g-6">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First Name</label>
                        <input class="form-control" type="text" id="first_name" name="first_name"
                            value="{{ old('first_name', $user->first_name) }}" required autofocus
                            autocomplete="given-name" />
                        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
                    </div>

                    <div class="col-md-6">
                        <label for="middle_name" class="form-label">Middle Name</label>
                        <input class="form-control" type="text" name="middle_name" id="middle_name"
                            value="{{ old('middle_name', $user->middle_name) }}" required autofocus
                            autocomplete="middle-name" />
                        <x-input-error class="mt-2" :messages="$errors->get('middle_name')" />
                    </div>

                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input class="form-control" type="text" name="last_name" id="last_name"
                            value="{{ old('last_name', $user->last_name) }}" required autocomplete="family-name" />
                        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
                    </div>
                    <div class="col-md-6">
                        <label for="contact_no" class="form-label">Contact Number</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">PH (+63)</span>
                            <input class="form-control" type="text" name="contact_no" id="contact_no"
                                value="{{ old('contact_no', $user->contact_no) }}" required autocomplete="tel" />
                            <x-input-error class="mt-2" :messages="$errors->get('contact_no')" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" id="email"
                            value="{{ old('email', $user->email) }}" required autocomplete="email" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="col-md-6">
                        <label for="sex" class="form-label">Sex</label>
                        <select class="form-select" name="sex" id="sex" required>
                            <option value="Male" {{ old('sex', $user->sex) == 'Male' ? 'selected' : '' }}>Male
                            </option>
                            <option value="Female" {{ old('sex', $user->sex) == 'Female' ? 'selected' : '' }}>Female
                            </option>
                            <option value="Other" {{ old('sex', $user->sex) == 'Other' ? 'selected' : '' }}>Other
                            </option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('sex')" />
                    </div>

                    <div class="d-flex justify-content-start mt-4">
                        <button type="submit" class="btn btn-primary me-3"
                            style="background-color: grey; color: white;">
                            Save Changes
                        </button>

                        <button type="button" class="btn btn-outline-secondary"
                            onclick="resetForm()">Cancel</button>
                    </div>
            </form>
        </div>

        <script>
            function resetForm() {
                document.getElementById('formAccountSettings').reset();
            }
        </script>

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
