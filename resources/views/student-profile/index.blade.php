<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body id="body"
      class="bg-gray-100 min-h-screen transition-colors duration-300">

<!-- NAVBAR -->
<nav id="navbar"
     class="bg-blue-800 text-white shadow-lg transition-colors duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-xl sm:text-2xl font-bold text-center sm:text-left">
            Campus Placement System
        </h1>

        <a href="{{ route('student.dashboard') }}"
           id="dashboardBtn"
           class="bg-white text-blue-800 px-4 sm:px-5 py-2 rounded-lg hover:bg-gray-200 transition font-medium text-sm sm:text-base">

            Dashboard

        </a>

    </div>

</nav>

@php
    $fields = [
        $profile->register_no ?? null,
        $profile->department ?? null,
        $profile->phone ?? null,
        $profile->cgpa ?? null,
        $profile->skills ?? null,
        $profile->resume ?? null,
        $profile->tenth_marksheet ?? null,
        $profile->twelfth_marksheet ?? null,
        $profile->profile_photo ?? null,
    ];

    $filled = 0;

    foreach ($fields as $f) {

        if (!empty($f)) $filled++;

    }

    $total = count($fields);

    $percent = $total > 0 ? round(($filled / $total) * 100) : 0;

    $radius = 52;

    $circumference = 2 * 3.1416 * $radius;

    $dash = ($percent / 100) * $circumference;
@endphp

<!-- PROFILE CARD -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">

    <div id="profileCard"
         class="bg-white rounded-3xl shadow-xl overflow-hidden transition-colors duration-300">

        <!-- TOP SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 p-6 sm:p-10 border-b border-gray-200 dark-border">

            <!-- LEFT SIDE -->
            <div class="flex flex-col justify-center items-center lg:items-start">

                <h2 class="text-3xl sm:text-5xl font-bold text-blue-700 mb-8 text-center lg:text-left">
                    My Profile
                </h2>

                <!-- PROGRESS SECTION -->
                <div class="flex flex-col items-center lg:items-start">

                    <div class="relative w-44 h-44">

                        <svg class="w-44 h-44 transform -rotate-90">

                            <circle cx="88"
                                    cy="88"
                                    r="{{ $radius }}"
                                    stroke="#e5e7eb"
                                    stroke-width="12"
                                    fill="transparent"/>

                            <circle cx="88"
                                    cy="88"
                                    r="{{ $radius }}"
                                    stroke="#2563eb"
                                    stroke-width="12"
                                    fill="transparent"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $circumference }}"
                                    stroke-dashoffset="{{ $circumference - $dash }}"/>

                        </svg>

                        <div class="absolute inset-0 flex items-center justify-center">

                            <span class="text-3xl font-bold text-blue-700">
                                {{ $percent }}%
                            </span>

                        </div>

                    </div>

                    <p class="mt-4 profile-subtext text-gray-700 font-semibold text-lg">
                        Profile Completion
                    </p>

                    <p class="text-sm profile-muted text-gray-500">
                        {{ $filled }} / {{ $total }} sections completed
                    </p>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="flex flex-col items-center justify-center">

                @if($profile && $profile->profile_photo)

                    <img src="{{ asset('storage/' . $profile->profile_photo) }}"
                         alt="Profile Photo"
                         class="w-52 h-52 rounded-full object-cover border-[6px] border-blue-500 shadow-2xl">

                @else

                    <div class="w-52 h-52 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 text-2xl font-bold shadow-lg">

                        No Photo

                    </div>

                @endif

                <!-- NAME -->
                <h1 class="mt-6 text-3xl sm:text-4xl font-extrabold text-gray-900 profile-text text-center">
                    {{ Auth::user()->name }}
                </h1>

                <!-- EMAIL -->
                <p class="mt-2 text-gray-600 profile-subtext text-lg text-center break-all">
                    {{ Auth::user()->email }}
                </p>

            </div>

        </div>

        <!-- PROFILE DETAILS -->
        <div class="p-6 sm:p-10">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- REGISTER NUMBER -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-2">
                        Register Number
                    </p>

                    <p class="profile-text text-gray-900">
                        {{ $profile->register_no ?? 'Not Updated' }}
                    </p>

                </div>

                <!-- DEPARTMENT -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-2">
                        Department
                    </p>

                    <p class="profile-text text-gray-900">
                        {{ $profile->department ?? 'Not Updated' }}
                    </p>

                </div>

                <!-- PHONE -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-2">
                        Phone
                    </p>

                    <p class="profile-text text-gray-900">
                        {{ $profile->phone ?? 'Not Updated' }}
                    </p>

                </div>

                <!-- CGPA -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-2">
                        CGPA
                    </p>

                    <p class="profile-text text-gray-900">
                        {{ $profile->cgpa ?? 'Not Updated' }}
                    </p>

                </div>

            </div>

            <!-- SKILLS -->
            <div class="border border-gray-200 dark-border rounded-2xl p-5 mt-8">

                <p class="font-bold profile-label text-gray-700 text-xl mb-3">
                    Skills
                </p>

                <p class="profile-text text-gray-900 leading-8">
                    {{ $profile->skills ?? 'Not Updated' }}
                </p>

            </div>

            <!-- DOCUMENTS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">

                <!-- RESUME -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-3">
                        Resume
                    </p>

                    @if($profile && $profile->resume)

                        <a href="{{ asset('storage/' . $profile->resume) }}"
                           target="_blank"
                           class="text-blue-600 underline font-medium">

                            View Resume

                        </a>

                    @else

                        <p class="profile-muted text-gray-500">
                            Not Uploaded
                        </p>

                    @endif

                </div>

                <!-- 10TH -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-3">
                        10th Marksheet
                    </p>

                    @if($profile && $profile->tenth_marksheet)

                        <a href="{{ asset('storage/' . $profile->tenth_marksheet) }}"
                           target="_blank"
                           class="text-green-600 underline font-medium">

                            View 10th Marksheet

                        </a>

                    @else

                        <p class="profile-muted text-gray-500">
                            Not Uploaded
                        </p>

                    @endif

                </div>

                <!-- 12TH -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-3">
                        12th Marksheet
                    </p>

                    @if($profile && $profile->twelfth_marksheet)

                        <a href="{{ asset('storage/' . $profile->twelfth_marksheet) }}"
                           target="_blank"
                           class="text-green-600 underline font-medium">

                            View 12th Marksheet

                        </a>

                    @else

                        <p class="profile-muted text-gray-500">
                            Not Uploaded
                        </p>

                    @endif

                </div>

                <!-- CERTIFICATIONS -->
                <div class="border border-gray-200 dark-border rounded-2xl p-5">

                    <p class="font-bold profile-label text-gray-700 text-lg mb-3">
                        Certifications
                    </p>

                    @if($profile && $profile->certifications)

                        <div class="space-y-3">

                            @foreach($profile->certifications as $cert)

                                <div>

                                    <a href="{{ asset('storage/' . $cert) }}"
                                       target="_blank"
                                       class="text-blue-600 underline font-medium">

                                        View Certification {{ $loop->iteration }}

                                    </a>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <p class="profile-muted text-gray-500">
                            No Certifications Uploaded
                        </p>

                    @endif

                </div>

            </div>

            <!-- EDIT BUTTON -->
            <div class="text-center mt-12">

                <a href="{{ route('student-profile.edit', $profile->id ?? 1) }}"
                   class="inline-block bg-blue-600 text-white px-10 py-4 rounded-xl hover:bg-blue-700 transition font-semibold shadow-lg text-lg">

                    Edit Profile

                </a>

            </div>

        </div>

    </div>

</div>

<!-- DARK MODE SCRIPT -->
<script>

    window.onload = function () {

        const darkMode = localStorage.getItem('darkMode');

        if (darkMode === 'enabled') {

            enableDarkMode();

        }

    };

    function enableDarkMode() {

        // BODY
        document.getElementById('body').classList.remove('bg-gray-100');
        document.getElementById('body').classList.add('bg-gray-900');

        // NAVBAR
        document.getElementById('navbar').classList.remove('bg-blue-800');
        document.getElementById('navbar').classList.add('bg-gray-950');

        // CARD
        document.getElementById('profileCard').classList.remove('bg-white');
        document.getElementById('profileCard').classList.add('bg-gray-800');

        // TEXT
        document.querySelectorAll('.profile-text').forEach(el => {

            el.classList.remove('text-gray-900');
            el.classList.add('text-white');

        });

        // LABELS
        document.querySelectorAll('.profile-label').forEach(el => {

            el.classList.remove('text-gray-700');
            el.classList.add('text-gray-200');

        });

        // SUBTEXT
        document.querySelectorAll('.profile-subtext').forEach(el => {

            el.classList.remove('text-gray-600');
            el.classList.add('text-gray-300');

        });

        // MUTED
        document.querySelectorAll('.profile-muted').forEach(el => {

            el.classList.remove('text-gray-500');
            el.classList.add('text-gray-400');

        });

        // BORDERS
        document.querySelectorAll('.dark-border').forEach(el => {

            el.classList.remove('border-gray-200');
            el.classList.add('border-gray-700');

        });

        // BUTTON
        document.getElementById('dashboardBtn').classList.remove('bg-white', 'text-blue-800');
        document.getElementById('dashboardBtn').classList.add('bg-gray-700', 'text-white');

    }

</script>

</body>
</html>