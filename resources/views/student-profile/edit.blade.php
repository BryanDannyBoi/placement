<x-app-layout>

    <style>

        /* ================= DARK MODE ================= */

        body.dark-mode {
            background-color: #111827 !important;
            color: white;
        }

        .dark-mode .profile-card {
            background-color: #ffffff !important;
            color: #111827 !important;
        }

        .dark-mode .profile-title {
            color: #2563eb !important;
        }

        .dark-mode label {
            color: #374151 !important;
        }

        .dark-mode input,
        .dark-mode textarea,
        .dark-mode select {
            background-color: #ffffff !important;
            color: #111827 !important;
            border-color: #d1d5db !important;
        }

        .dark-mode input::placeholder,
        .dark-mode textarea::placeholder {
            color: #6b7280 !important;
        }

        .dark-mode .file-input {
            background-color: #f9fafb !important;
        }

        .dark-mode .helper-text {
            color: #6b7280 !important;
        }

        .dark-mode .outer-bg {
            background-color: #111827 !important;
        }

        /* ================= PAGE LOADER ================= */

        #page-loader {
            position: fixed;
            inset: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }

        body.dark-mode #page-loader {
            background: #111827;
        }

        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #dbeafe;
            border-top: 6px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {

            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }

        }

    </style>

    <!-- PAGE LOADER -->
    <div id="page-loader">
        <div class="loader-spinner"></div>
    </div>

    <div class="outer-bg min-h-screen bg-gray-100 py-6 sm:py-10 px-4 sm:px-6 transition-all duration-300">

        <!-- MAIN CONTAINER -->
        <div class="profile-card max-w-5xl mx-auto bg-white shadow-lg rounded-2xl p-6 sm:p-8 md:p-10 transition-all duration-300">

            <!-- TITLE -->
            <h2 class="profile-title text-3xl sm:text-4xl font-bold text-center text-blue-700 mb-8 sm:mb-10 transition-all duration-300">
                Edit Student Profile
            </h2>

            <!-- FORM -->
            <form action="{{ route('student-profile.update', $profile->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- REGISTER NUMBER -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Register Number
                        </label>

                        <input type="text"
                               name="register_no"
                               value="{{ $profile->register_no }}"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all duration-300"
                               placeholder="Enter Register Number"
                               required>

                    </div>

                    <!-- DEPARTMENT -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Department
                        </label>

                        <select name="department"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all duration-300"
                                required>

                            <option value="">Select Department</option>

                            <option value="BCA"
                                {{ $profile->department == 'BCA' ? 'selected' : '' }}>
                                BCA
                            </option>

                            <option value="MCA"
                                {{ $profile->department == 'MCA' ? 'selected' : '' }}>
                                MCA
                            </option>

                            <option value="MSc Data Science"
                                {{ $profile->department == 'MSc Data Science' ? 'selected' : '' }}>
                                MSc Data Science
                            </option>

                        </select>

                    </div>

                    <!-- CGPA -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            CGPA
                        </label>

                        <input type="text"
                               name="cgpa"
                               value="{{ $profile->cgpa }}"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all duration-300"
                               placeholder="Enter CGPA"
                               required>

                    </div>

                    <!-- PHONE -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Phone Number
                        </label>

                        <input type="text"
                               name="phone"
                               value="{{ $profile->phone }}"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all duration-300"
                               placeholder="Enter Phone Number"
                               required>

                    </div>

                    <!-- PROFILE PHOTO -->
                    <div class="md:col-span-2">

                        <label class="block font-semibold mb-2 text-gray-700">
                            Upload Profile Photo
                        </label>

                        <input type="file"
                               name="profile_photo"
                               id="profilePhotoInput"
                               accept=".jpg,.jpeg,.png"
                               class="file-input w-full border border-gray-300 rounded-lg p-3 bg-gray-50 transition-all duration-300">

                        <!-- IMAGE PREVIEW -->
                        <div class="mt-4">

                            @if($profile->profile_photo)

                                <img id="profilePreview"
                                     src="{{ asset('storage/' . $profile->profile_photo) }}"
                                     class="w-40 h-40 rounded-full object-cover border shadow">

                            @else

                                <img id="profilePreview"
                                     src=""
                                     class="hidden w-40 h-40 rounded-full object-cover border shadow">

                            @endif

                        </div>

                    </div>

                    <!-- SKILLS -->
                    <div class="md:col-span-2">

                        <label class="block font-semibold mb-2 text-gray-700">
                            Skills
                        </label>

                        <textarea name="skills"
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all duration-300"
                                  placeholder="Enter Skills"
                                  required>{{ $profile->skills }}</textarea>

                    </div>

                    <!-- RESUME -->
                    <div class="md:col-span-2">

                        <label class="block font-semibold mb-2 text-gray-700">
                            Upload Resume
                        </label>

                        <input type="file"
                               name="resume"
                               class="file-input w-full border border-gray-300 rounded-lg p-3 bg-gray-50 transition-all duration-300"
                               accept=".pdf,.doc,.docx">

                    </div>

                    <!-- 10TH MARKSHEET -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Upload 10th Marksheet
                        </label>

                        <input type="file"
                               name="tenth_marksheet"
                               class="file-input w-full border border-gray-300 rounded-lg p-3 bg-gray-50 transition-all duration-300"
                               accept=".pdf,.jpg,.jpeg,.png">

                    </div>

                    <!-- 12TH MARKSHEET -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Upload 12th Marksheet
                        </label>

                        <input type="file"
                               name="twelfth_marksheet"
                               class="file-input w-full border border-gray-300 rounded-lg p-3 bg-gray-50 transition-all duration-300"
                               accept=".pdf,.jpg,.jpeg,.png">

                    </div>

                </div>

                <!-- CERTIFICATIONS -->
                <div class="md:col-span-2 mt-6">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Upload Certifications
                    </label>

                    <input type="file"
                           name="certifications[]"
                           multiple
                           class="file-input w-full border border-gray-300 rounded-lg p-3 bg-gray-50 transition-all duration-300"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <p class="helper-text text-sm text-gray-500 mt-2">
                        You can upload multiple certification files.
                    </p>

                </div>

                <!-- UPDATE BUTTON -->
                <div class="text-center mt-8 sm:mt-10">

                    <button type="submit"
                            class="w-full sm:w-auto bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold shadow-md">

                        Update Profile

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>

        // ================= PROFILE PHOTO PREVIEW =================

        document.getElementById('profilePhotoInput')
            .addEventListener('change', function(event) {

                const preview =
                    document.getElementById('profilePreview');

                const file =
                    event.target.files[0];

                if (file) {

                    preview.src =
                        URL.createObjectURL(file);

                    preview.classList.remove('hidden');

                }

            });

        // ================= APPLY DARK MODE =================

        function applyDarkMode() {

            const darkMode =
                localStorage.getItem('darkMode');

            if (darkMode === 'enabled') {

                document.body.classList.add('dark-mode');

            }

        }

        applyDarkMode();

        // ================= PAGE LOADER =================

        window.addEventListener('load', function () {

            const loader =
                document.getElementById('page-loader');

            loader.style.opacity = '0';

            setTimeout(() => {

                loader.style.display = 'none';

            }, 500);

        });

    </script>

</x-app-layout>