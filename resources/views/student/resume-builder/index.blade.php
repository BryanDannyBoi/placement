<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Resume Builder | Placement System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <style>

        body {
            background: #f3f4f6;
        }

        .template-modern {
            border-top: 8px solid #2563eb;
        }

        .template-professional {
            border-top: 8px solid #111827;
        }

        .template-minimal {
            border-top: 8px solid #6b7280;
        }

        .resume-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .resume-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

    </style>

</head>

<body class="min-h-screen">

<!-- PAGE -->
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 mb-8">

        <div>

            <h1 class="text-4xl font-extrabold text-blue-700">
                Student Resume Builder
            </h1>

            <p class="text-gray-600 mt-2">
                Build ATS-friendly resumes for placements
            </p>

        </div>

        <div class="flex flex-wrap gap-3">

            <!-- SAVE STATUS -->
            <div id="saveStatus"
                 class="bg-yellow-100 text-yellow-700 px-5 py-3 rounded-xl font-semibold shadow">

                Not Saved

            </div>

            <!-- DOWNLOAD -->
            <a href="/student/resume-builder/download"
               class="bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 transition shadow-lg font-semibold">

                Download PDF

            </a>

            <!-- BACK -->
            <a href="/dashboard"
               class="bg-gray-800 text-white px-5 py-3 rounded-xl hover:bg-black transition shadow-lg font-semibold">

                Back Dashboard

            </a>

        </div>

    </div>

    <!-- MAIN GRID -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

        <!-- LEFT SIDE -->
        <div class="space-y-8">

            <!-- PERSONAL INFO -->
            <div class="bg-white rounded-3xl shadow-lg p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Personal Information
                </h2>

                <!-- PROFILE PHOTO -->

                <div class="md:col-span-2 mb-5">

                    <label class="block font-semibold text-gray-700 mb-3">
                        Profile Photo
                    </label>

                    <div class="flex items-center gap-6">

                        <!-- IMAGE -->

                        <img
                            id="photoPreview"

                            src="
                            @if(!empty($resume->profile_photo))
                                {{ asset($resume->profile_photo) }}
                            @elseif($studentProfile && $studentProfile->profile_photo)
                                {{ asset($studentProfile->profile_photo) }}
                            @else
                                https://ui-avatars.com/api/?name={{ urlencode($resume->full_name ?? Auth::user()->name) }}
                            @endif
                            "

                            class="w-28 h-28 rounded-full object-cover border-4 border-blue-100 shadow-lg">

                        <!-- INPUT -->

                        <div class="flex-1">

                            <input
                                type="file"
                                id="profile_photo"
                                accept="image/*"
                                class="resume-input block w-full border border-gray-300 rounded-xl p-3 bg-white">

                            <p class="text-sm text-gray-500 mt-2">
                                Upload professional profile image
                            </p>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           id="full_name"
                           value="{{ $resume->full_name ?? Auth::user()->name }}"
                           placeholder="Full Name"
                           class="resume-input w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">

                    <input type="email"
                           id="email"
                           value="{{ $resume->email ?? Auth::user()->email }}"
                           placeholder="Email Address"
                           class="resume-input w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">

                    <input type="text"
                           id="phone"
                           value="{{ $resume->phone ?? ($studentProfile->phone ?? '') }}"
                           placeholder="Phone Number"
                           class="resume-input w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">

                    <input type="text"
                           id="address"
                           value="{{ $resume->address }}"
                           placeholder="Address"
                           class="resume-input w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">

                </div>

                <textarea id="summary"
                          rows="5"
                          placeholder="Professional Summary"
                          class="resume-input w-full mt-4 border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">{{ $resume->summary }}</textarea>

            </div>

            <!-- EDUCATION -->
            <div class="bg-white rounded-3xl shadow-lg p-6">

                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Education
                    </h2>

                    <button onclick="addEducation()"
                            class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700 transition font-semibold">

                        + Add Education

                    </button>

                </div>

                <div id="educationContainer"
                     class="space-y-5">

                    @foreach($resume->educations as $education)

                        <div class="education-item border border-gray-200 rounded-2xl p-5 bg-gray-50 relative">

                            <button onclick="removeItem(this)"
                                    class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full">

                                ×

                            </button>

                            <input type="text"
                                   value="{{ $education->institution }}"
                                   placeholder="Institution"
                                   class="education-field w-full border rounded-xl p-3 mb-3">

                            <input type="text"
                                   value="{{ $education->degree }}"
                                   placeholder="Degree"
                                   class="education-field w-full border rounded-xl p-3 mb-3">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                                <input type="text"
                                       value="{{ $education->year }}"
                                       placeholder="Year"
                                       class="education-field w-full border rounded-xl p-3">

                                <input type="text"
                                       value="{{ $education->percentage }}"
                                       placeholder="Percentage / CGPA"
                                       class="education-field w-full border rounded-xl p-3">

                            </div>

                        </div>

                    @endforeach

                </div>

                <button onclick="saveEducation()"
                        class="mt-5 bg-blue-700 text-white px-5 py-3 rounded-xl hover:bg-blue-800 transition font-semibold">

                    Save Education

                </button>

            </div>

            <!-- EXPERIENCE -->
            <div class="bg-white rounded-3xl shadow-lg p-6">

                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-2xl font-bold text-gray-800">
                        Experience
                    </h2>

                    <button onclick="addExperience()"
                            class="bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 transition font-semibold">

                        + Add Experience

                    </button>

                </div>

                <div id="experienceContainer"
                     class="space-y-5">

                    @foreach($resume->experiences as $experience)

                        <div class="experience-item border border-gray-200 rounded-2xl p-5 bg-gray-50 relative">

                            <button onclick="removeItem(this)"
                                    class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full">

                                ×

                            </button>

                            <input type="text"
                                   value="{{ $experience->company }}"
                                   placeholder="Company"
                                   class="w-full border rounded-xl p-3 mb-3">

                            <input type="text"
                                   value="{{ $experience->position }}"
                                   placeholder="Position"
                                   class="w-full border rounded-xl p-3 mb-3">

                            <input type="text"
                                   value="{{ $experience->duration }}"
                                   placeholder="Duration"
                                   class="w-full border rounded-xl p-3 mb-3">

                            <textarea rows="4"
                                      placeholder="Job Description"
                                      class="w-full border rounded-xl p-3">{{ $experience->description }}</textarea>

                        </div>

                    @endforeach

                </div>

                <button onclick="saveExperience()"
                        class="mt-5 bg-green-700 text-white px-5 py-3 rounded-xl hover:bg-green-800 transition font-semibold">

                    Save Experience

                </button>

            </div>

            <!-- SKILLS -->
            <div class="bg-white rounded-3xl shadow-lg p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-5">
                    Skills
                </h2>

                <textarea id="skills"
                          rows="4"
                          placeholder="Example: PHP, Laravel, MySQL, JavaScript"
                          class="resume-input w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 outline-none">{{
    $skills->count()
    ? $skills->pluck('skill_name')->implode(', ')
    : ($studentProfile->skills ?? '')
}}</textarea>

            </div>

           <!-- CERTIFICATIONS -->
<div class="bg-white rounded-3xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-2xl font-bold text-gray-800">
            Certifications
        </h2>

        <button type="button"
                onclick="document.getElementById('certificateModal').classList.remove('hidden')"
                class="bg-purple-600 text-white px-5 py-3 rounded-xl hover:bg-purple-700 transition font-semibold shadow">

            + Add Certification

        </button>

    </div>

<!-- CERTIFICATIONS -->
<div class="bg-white rounded-3xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-2xl font-bold text-gray-800">
            Certifications
        </h2>

        <button type="button"
                onclick="document.getElementById('certificateModal').classList.remove('hidden')"
                class="bg-purple-600 text-white px-5 py-3 rounded-xl hover:bg-purple-700 transition font-semibold shadow">

            + Add Certification

        </button>

    </div>

    <!-- CERTIFICATE LIST -->

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        @forelse($certifications as $certificate)

            <div class="border border-gray-200 rounded-2xl p-4 bg-gray-50 relative shadow-sm">

                <!-- DELETE -->

                <form action="{{ route('student.resume-builder.certification.delete', $certificate->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this certification?')"
                      class="absolute top-3 right-3">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white w-8 h-8 rounded-full font-bold shadow">

                        ×

                    </button>

                </form>

                <!-- CERTIFICATE NAME -->

                <h3 class="text-lg font-bold text-gray-800 mb-3 pr-10">
                    {{ $certificate->certificate_name }}
                </h3>

                @php
                    $file = $certificate->certificate_file ?? '';
                @endphp

                @if($file)

                    @if(Str::endsWith(strtolower($file), ['jpg', 'jpeg', 'png', 'webp']))

                        <img src="{{ asset($file) }}"
                             class="w-full h-56 object-cover rounded-xl shadow">

                    @elseif(Str::endsWith(strtolower($file), ['pdf']))

                        <iframe src="{{ asset($file) }}"
                                class="w-full h-64 rounded-xl border"></iframe>

                    @else

                        <a href="{{ asset($file) }}"
                           target="_blank"
                           class="text-blue-600 font-semibold underline">

                            View Certificate

                        </a>

                    @endif

                @else

                    <div class="bg-gray-100 rounded-xl p-5 text-center text-gray-500">
                        No File Uploaded
                    </div>

                @endif

            </div>

        @empty

            <div class="text-gray-500">
                No certifications added yet
            </div>

        @endforelse

    </div>

</div>

<!-- CERTIFICATE MODAL -->

<div id="certificateModal"
     class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl p-8 relative">

        <!-- CLOSE -->

        <button type="button"
                onclick="document.getElementById('certificateModal').classList.add('hidden')"
                class="absolute top-4 right-4 bg-red-500 text-white w-10 h-10 rounded-full text-xl">

            ×

        </button>

        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Add Certification
        </h2>

        <form action="{{ route('student.resume-builder.certification.add') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf

            <input type="hidden"
                   name="resume_id"
                   value="{{ $resume->id }}">

            <!-- CERTIFICATE NAME -->

            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Certificate Name
                </label>

                <input type="text"
                       name="certificate_name"
                       required
                       class="w-full border border-gray-300 rounded-xl p-4">

            </div>

            <!-- FILE -->

            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Certificate File
                </label>

                <input type="file"
                       name="certificate_file"
                       required
                       accept=".jpg,.jpeg,.png,.webp,.pdf"
                       class="w-full border border-gray-300 rounded-xl p-4">

            </div>

            <!-- SUBMIT -->

            <button type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white py-4 rounded-xl font-bold text-lg">

                Save Certification

            </button>

        </form>

    </div>

</div>
            <!-- TEMPLATE -->
            <div class="bg-white rounded-3xl shadow-lg p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-5">
                    Resume Template
                </h2>

                <select id="template"
                        class="resume-input w-full border border-gray-300 rounded-2xl p-4">

                    <option value="modern"
                        {{ $resume->template == 'modern' ? 'selected' : '' }}>
                        Modern Template
                    </option>

                    <option value="professional"
                        {{ $resume->template == 'professional' ? 'selected' : '' }}>
                        Professional Template
                    </option>

                    <option value="minimal"
                        {{ $resume->template == 'minimal' ? 'selected' : '' }}>
                        Minimal Template
                    </option>

                </select>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div>

            <div class="sticky top-6">

                <div id="resumePreview"
                     class="template-modern bg-white rounded-3xl shadow-2xl p-10 min-h-[900px] resume-scroll overflow-y-auto">

                    <!-- HEADER -->
                    <div class="text-center mb-8">

                        <img
                            id="previewPhoto"

                            src="
                            @if(!empty($resume->profile_photo))
                                {{ asset($resume->profile_photo) }}
                            @elseif($studentProfile && $studentProfile->profile_photo)
                                {{ asset($studentProfile->profile_photo) }}
                            @else
                                https://ui-avatars.com/api/?name={{ urlencode($resume->full_name ?? Auth::user()->name) }}
                            @endif
                            "

                            class="w-28 h-28 rounded-full object-cover mx-auto mb-5 border-4 border-blue-100 shadow-lg">

                        <h1 id="previewName"
                            class="text-4xl font-extrabold text-gray-800">

                            Your Name

                        </h1>

                        <div class="mt-3 text-gray-600 space-y-1">

                            <p id="previewEmail">
                                email@example.com
                            </p>

                            <p id="previewPhone">
                                Phone Number
                            </p>

                            <p id="previewAddress">
                                Address
                            </p>

                        </div>

                    </div>

                    <!-- SUMMARY -->
                    <div class="mb-8">

                        <h2 class="text-2xl font-bold border-b pb-2 mb-4">
                            Professional Summary
                        </h2>

                        <p id="previewSummary"
                           class="text-gray-700 leading-7">

                        </p>

                    </div>

                    <!-- EDUCATION -->
                    <div class="mb-8">

                        <h2 class="text-2xl font-bold border-b pb-2 mb-4">
                            Education
                        </h2>

                        <div id="previewEducation"
                             class="space-y-4">

                        </div>

                    </div>

                    <!-- EXPERIENCE -->
                    <div class="mb-8">

                        <h2 class="text-2xl font-bold border-b pb-2 mb-4">
                            Experience
                        </h2>

                        <div id="previewExperience"
                             class="space-y-4">

                        </div>

                    </div>

                    <!-- SKILLS -->
                    <div class="mb-8">

                        <h2 class="text-2xl font-bold border-b pb-2 mb-4">
                            Skills
                        </h2>

                        <p id="previewSkills"
                           class="text-gray-700 leading-7">

                        </p>

</div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- CERTIFICATIONS -->
<div class="bg-white rounded-3xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-2xl font-bold text-gray-800">
            Certifications
        </h2>

        <button type="button"
                onclick="document.getElementById('certificateModal').classList.remove('hidden')"
                class="bg-purple-600 text-white px-5 py-3 rounded-xl hover:bg-purple-700 transition font-semibold shadow">

            + Add Certification

        </button>

    </div>

    <!-- CERTIFICATE PREVIEW -->

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        @forelse($certifications as $certificate)

            <div class="border border-gray-200 rounded-2xl p-4 bg-gray-50 relative shadow-sm">

                <!-- DELETE BUTTON -->

                <form action="{{ route('student.resume-builder.certification.delete', $certificate->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this certification?')"
                      class="absolute top-3 right-3">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white w-8 h-8 rounded-full font-bold shadow">

                        ×

                    </button>

                </form>

                <!-- CERTIFICATE NAME -->

                <h3 class="text-lg font-bold text-gray-800 mb-3 pr-10">
                    {{ $certificate->certificate_name }}
                </h3>

                @php
                    $file = $certificate->certificate_file ?? '';
                @endphp

                @if($file)

                    @if(Str::endsWith(strtolower($file), ['jpg', 'jpeg', 'png', 'webp']))

                        <img src="{{ asset($file) }}"
                             class="w-full h-56 object-cover rounded-xl shadow">

                    @elseif(Str::endsWith(strtolower($file), ['pdf']))

                        <iframe src="{{ asset($file) }}"
                                class="w-full h-64 rounded-xl border"></iframe>

                    @else

                        <a href="{{ asset($file) }}"
                           target="_blank"
                           class="text-blue-600 font-semibold underline">

</div>
</div>

<!-- JAVASCRIPT -->
<script>

    // =============================
    // LIVE PREVIEW
    // =============================

    function updatePreview() {

        document.getElementById('previewName').innerText =
            document.getElementById('full_name').value;

        document.getElementById('previewEmail').innerText =
            document.getElementById('email').value;

        document.getElementById('previewPhone').innerText =
            document.getElementById('phone').value;

        document.getElementById('previewAddress').innerText =
            document.getElementById('address').value;

        document.getElementById('previewSummary').innerText =
            document.getElementById('summary').value;

        document.getElementById('previewSkills').innerText =
            document.getElementById('skills').value;

        const previewPhoto =
            document.getElementById('previewPhoto');

        if(previewPhoto) {

            previewPhoto.src =
                document.getElementById('photoPreview').src;

        }

        updateEducationPreview();

        updateExperiencePreview();

    }

    // =============================
    // PROFILE PHOTO PREVIEW
    // =============================

    document
        .getElementById('profile_photo')
        .addEventListener('change', function(event) {

            const file = event.target.files[0];

            if(file) {

                const reader = new FileReader();

                reader.onload = function(e) {

                    document
                        .getElementById('photoPreview')
                        .src = e.target.result;

                    document
                        .getElementById('previewPhoto')
                        .src = e.target.result;

                }

                reader.readAsDataURL(file);

            }

        });

    // =============================
    // CERTIFICATE PREVIEW
    // =============================

    document
        .getElementById('certification_files')
        .addEventListener('change', function(event) {

            const previewContainer =
                document.getElementById('certificatePreview');

            previewContainer.innerHTML = '';

            const files = event.target.files;

            Array.from(files).forEach(file => {

                const reader = new FileReader();

                const extension =
                    file.name.split('.').pop().toLowerCase();

                reader.onload = function(e) {

                    let previewHTML = '';

                    // IMAGE FILES

                    if([
                        'jpg',
                        'jpeg',
                        'png',
                        'webp'
                    ].includes(extension)) {

                        previewHTML = `

                            <div class="border rounded-2xl p-4 bg-gray-50">

                                <img
                                    src="${e.target.result}"
                                    class="w-full h-48 object-cover rounded-xl mb-3">

                                <p class="font-semibold text-gray-700 break-all">
                                    ${file.name}
                                </p>

                            </div>

                        `;

                    }

                    // PDF FILES

                    else {

                        previewHTML = `

                            <div class="border rounded-2xl p-4 bg-gray-50">

                                <div class="bg-red-100 text-red-700 p-6 rounded-xl text-center font-semibold mb-3">
                                    PDF Certificate
                                </div>

                                <p class="font-semibold text-gray-700 break-all">
                                    ${file.name}
                                </p>

                            </div>

                        `;

                    }

                    previewContainer.innerHTML +=
                        previewHTML;

                }

                reader.readAsDataURL(file);

            });

            // AUTO SAVE

            clearTimeout(autoSaveTimeout);

            autoSaveTimeout =
                setTimeout(autoSaveResume, 1000);

        });


    // =============================
    // TEMPLATE SWITCH
    // =============================

    document.getElementById('template')
        .addEventListener('change', function () {

            const preview =
                document.getElementById('resumePreview');

            preview.classList.remove(
                'template-modern',
                'template-professional',
                'template-minimal'
            );

            if(this.value === 'modern') {

                preview.classList.add('template-modern');

            }

            if(this.value === 'professional') {

                preview.classList.add('template-professional');

            }

            if(this.value === 'minimal') {

                preview.classList.add('template-minimal');

            }

        });

    // =============================
    // AUTO SAVE
    // =============================

    let autoSaveTimeout;

    async function autoSaveResume() {

        const saveStatus =
            document.getElementById('saveStatus');

        saveStatus.innerText = 'Saving...';

        saveStatus.className =
            'bg-yellow-100 text-yellow-700 px-5 py-3 rounded-xl font-semibold shadow';

        try {

            /*
            |--------------------------------------------------------------------------
            | FORM DATA
            |--------------------------------------------------------------------------
            */

            const formData = new FormData();

            formData.append(
                'full_name',
                document.getElementById('full_name').value
            );

            formData.append(
                'email',
                document.getElementById('email').value
            );

            formData.append(
                'phone',
                document.getElementById('phone').value
            );

            formData.append(
                'address',
                document.getElementById('address').value
            );

            formData.append(
                'summary',
                document.getElementById('summary').value
            );

            formData.append(
                'skills',
                document.getElementById('skills').value
            );

            // =============================
// CERTIFICATE FILES
// =============================

const certificateInput =
    document.getElementById('certification_files');

if(certificateInput.files.length > 0) {

    Array.from(certificateInput.files)
        .forEach(file => {

            formData.append(
                'certification_files[]',
                file
            );

        });

}

            formData.append(
                'template_id',
                document.getElementById('template').value
            );

            /*
            |--------------------------------------------------------------------------
            | PROFILE PHOTO
            |--------------------------------------------------------------------------
            */

            const photoInput =
                document.getElementById('profile_photo');

            if(photoInput.files.length > 0) {

                formData.append(
                    'profile_photo',
                    photoInput.files[0]
                );

            }

            /*
            |--------------------------------------------------------------------------
            | FETCH REQUEST
            |--------------------------------------------------------------------------
            */

            const response = await fetch(
                '/student/resume-builder/autosave',
                {

                    method: 'POST',

                    headers: {

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content

                    },

                    body: formData

                }
            );

const text = await response.text();

let data;

try {

    data = JSON.parse(text);

} catch(parseError) {

    console.log('Invalid JSON Response:', text);

    throw new Error('Server did not return JSON');

}

if(data.success) {

    setSaveStatus(
        'success',
        'Saved Successfully'
    );

} else {

    console.log(data);

    setSaveStatus(
        'error',
        data.message || 'Save Failed'
    );

}

        } catch(error) {

            console.log(error);

            saveStatus.innerText =
                'Save Failed';

            saveStatus.className =
                'bg-red-100 text-red-700 px-5 py-3 rounded-xl font-semibold shadow';

        }

    }

    // =============================
    // INPUT LISTENERS
    // =============================

    document.querySelectorAll('.resume-input').forEach(input => {

        input.addEventListener('input', () => {

            updatePreview();

            clearTimeout(autoSaveTimeout);

            autoSaveTimeout =
                setTimeout(autoSaveResume, 1000);

        });

    });

    // =============================
    // ADD EDUCATION
    // =============================

    function addEducation() {

        const container =
            document.getElementById('educationContainer');

        container.innerHTML += `

            <div class="education-item border border-gray-200 rounded-2xl p-5 bg-gray-50 relative">

                <button onclick="removeItem(this)"
                        class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full">

                    ×

                </button>

                <input type="text"
                       placeholder="Institution"
                       class="education-field w-full border rounded-xl p-3 mb-3">

                <input type="text"
                       placeholder="Degree"
                       class="education-field w-full border rounded-xl p-3 mb-3">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <input type="text"
                           placeholder="Year"
                           class="education-field w-full border rounded-xl p-3">

                    <input type="text"
                           placeholder="Percentage / CGPA"
                           class="education-field w-full border rounded-xl p-3">

                </div>

            </div>

        `;

    }

    // =============================
    // ADD EXPERIENCE
    // =============================

    function addExperience() {

        const container =
            document.getElementById('experienceContainer');

        container.innerHTML += `

            <div class="experience-item border border-gray-200 rounded-2xl p-5 bg-gray-50 relative">

                <button onclick="removeItem(this)"
                        class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full">

                    ×

                </button>

                <input type="text"
                       placeholder="Company"
                       class="w-full border rounded-xl p-3 mb-3">

                <input type="text"
                       placeholder="Position"
                       class="w-full border rounded-xl p-3 mb-3">

                <input type="text"
                       placeholder="Duration"
                       class="w-full border rounded-xl p-3 mb-3">

                <textarea rows="4"
                          placeholder="Description"
                          class="w-full border rounded-xl p-3"></textarea>

            </div>

        `;

    }

    // =============================
    // REMOVE ITEM
    // =============================

    function removeItem(button) {

        button.parentElement.remove();

        updateEducationPreview();

        updateExperiencePreview();

    }

    // =============================
    // EDUCATION PREVIEW
    // =============================

    function updateEducationPreview() {

        const container =
            document.getElementById('previewEducation');

        container.innerHTML = '';

        const items =
            document.querySelectorAll('.education-item');

        items.forEach(item => {

            const inputs =
                item.querySelectorAll('input');

            container.innerHTML += `

                <div>

                    <h3 class="text-lg font-bold text-gray-800">
                        ${inputs[0].value}
                    </h3>

                    <p class="text-gray-700">
                        ${inputs[1].value}
                    </p>

                    <p class="text-gray-500 text-sm">
                        ${inputs[2].value} | ${inputs[3].value}
                    </p>

                </div>

            `;

        });

    }

    // =============================
    // EXPERIENCE PREVIEW
    // =============================

    function updateExperiencePreview() {

        const container =
            document.getElementById('previewExperience');

        container.innerHTML = '';

        const items =
            document.querySelectorAll('.experience-item');

        items.forEach(item => {

            const inputs =
                item.querySelectorAll('input');

            const textarea =
                item.querySelector('textarea');

            container.innerHTML += `

                <div>

                    <h3 class="text-lg font-bold text-gray-800">
                        ${inputs[0].value}
                    </h3>

                    <p class="text-gray-700">
                        ${inputs[1].value}
                    </p>

                    <p class="text-gray-500 text-sm mb-2">
                        ${inputs[2].value}
                    </p>

                    <p class="text-gray-700">
                        ${textarea.value}
                    </p>

                </div>

            `;

        });

    }

    // =============================
    // SAVE EDUCATION
    // =============================

    async function saveEducation() {

        alert('Education Save Function Ready');

    }

    // =============================
    // SAVE EXPERIENCE
    // =============================

    async function saveExperience() {

        alert('Experience Save Function Ready');

    }

    // =============================
    // LIVE UPDATE FOR DYNAMIC FIELDS
    // =============================

    document.addEventListener('input', function () {

        updateEducationPreview();

        updateExperiencePreview();

    });

document.getElementById('profile_photo')
    .addEventListener('change', function (e) {

        const file = e.target.files[0];

        if(file) {

            document.getElementById('photoPreview')
                .src = URL.createObjectURL(file);

        }

        autoSaveResume();

    });



    // =============================
    // INITIAL LOAD
    // =============================

    updatePreview();

</script>

</body>
</html>