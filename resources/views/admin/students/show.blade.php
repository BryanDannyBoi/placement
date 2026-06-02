<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Full Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex flex-col lg:flex-row min-h-screen">

    <!-- MOBILE HEADER -->
    <div class="lg:hidden bg-gray-900 text-white flex justify-between items-center p-4">

        <h2 class="text-xl font-bold">
            Admin Panel
        </h2>

        <button onclick="toggleSidebar()"
                class="bg-gray-700 px-3 py-2 rounded">
            ☰
        </button>

    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="w-64 bg-gray-900 text-white p-6 fixed lg:static inset-y-0 left-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50 lg:block">

        <div class="flex justify-between items-center lg:block">

            <h2 class="text-2xl font-bold mb-8">
                Admin Panel
            </h2>

            <button onclick="toggleSidebar()"
                    class="lg:hidden text-white text-2xl">
                ✕
            </button>

        </div>

        <ul class="space-y-4">

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="block hover:text-yellow-400">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('companies.index') }}"
                   class="block hover:text-yellow-400">
                    Manage Companies
                </a>
            </li>

            <li>
                <a href="{{ route('jobs.index') }}"
                   class="block hover:text-yellow-400">
                    Manage Jobs
                </a>
            </li>

            <li>
                <a href="/admin/interviews/create"
                   class="block hover:text-yellow-400">
                    Schedule Interview
                </a>
            </li>

            <li>
                <a href="/admin/interviews"
                   class="block hover:text-yellow-400">
                    Manage Interviews
                </a>
            </li>

            <li>
                <a href="/admin/applications"
                   class="block hover:text-yellow-400">
                    Applications
                </a>
            </li>

            <li>
                <a href="/admin/notifications"
                   class="block hover:text-yellow-400">
                    Email Notifications
                </a>
            </li>

            <li>
    <a href="/admin/assessments"
       class="block hover:text-yellow-400">
        Assessments
    </a>
</li>

<li>
    <a href="/admin/students"
       cclass="block text-yellow-400 font-semibold">
        Student Profiles
    </a>
</li>

        </ul>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-10">

            @csrf

            <button class="w-full bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600 transition">
                Logout
            </button>

        </form>

    </aside>

    <!-- OVERLAY -->
    <div id="overlay"
         class="fixed inset-0 bg-black bg-opacity-50 hidden z-40 lg:hidden"
         onclick="toggleSidebar()">
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 lg:p-10">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                    Student Full Profile
                </h1>

                <p class="text-gray-600 mt-2">
                    View student complete details
                </p>

            </div>

            <a href="{{ route('admin.students') }}"
               class="w-full sm:w-auto text-center bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition shadow">

                Back

            </a>

        </div>

        <!-- PROFILE CARD -->
        <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8">

            <!-- STUDENT HEADER -->
            <div class="border-b pb-6 mb-8">

                <h2 class="text-4xl font-bold text-gray-800">
                    {{ $student->user->name }}
                </h2>

                <p class="text-gray-500 mt-2 text-lg">
                    {{ $student->department }}
                </p>

            </div>

            <!-- DETAILS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- REGISTER NUMBER -->
                <div class="bg-gray-50 p-5 rounded-xl border">

                    <h3 class="font-bold text-gray-700 mb-2">
                        Register Number
                    </h3>

                    <p class="text-gray-800">
                        {{ $student->register_no }}
                    </p>

                </div>

                <!-- CGPA -->
                <div class="bg-gray-50 p-5 rounded-xl border">

                    <h3 class="font-bold text-gray-700 mb-2">
                        CGPA
                    </h3>

                    <p class="text-gray-800">
                        {{ $student->cgpa }}
                    </p>

                </div>

                <!-- PHONE -->
                <div class="bg-gray-50 p-5 rounded-xl border">

                    <h3 class="font-bold text-gray-700 mb-2">
                        Phone
                    </h3>

                    <p class="text-gray-800">
                        {{ $student->phone }}
                    </p>

                </div>

                <!-- EMAIL -->
                <div class="bg-gray-50 p-5 rounded-xl border">

                    <h3 class="font-bold text-gray-700 mb-2">
                        Email
                    </h3>

                    <p class="text-gray-800 break-all">
                        {{ $student->user->email }}
                    </p>

                </div>

            </div>

            <!-- SKILLS -->
            <div class="mt-8 bg-gray-50 p-6 rounded-xl border">

                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    Skills
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    {{ $student->skills }}
                </p>

            </div>

            <!-- DOCUMENTS SECTION -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">

                <!-- RESUME -->
                <div class="bg-gray-50 p-6 rounded-xl border">

                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        Resume
                    </h3>

                    @if($student->resume)

                        <a href="{{ asset('storage/' . $student->resume) }}"
                           target="_blank"
                           class="block text-center bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 transition">

                            View Resume

                        </a>

                    @else

                        <p class="text-red-500">
                            Resume not uploaded
                        </p>

                    @endif

                </div>

                <!-- 10TH MARKSHEET -->
                <div class="bg-gray-50 p-6 rounded-xl border">

                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        10th Marksheet
                    </h3>

                    @if($student->tenth_marksheet)

                        <a href="{{ asset('storage/' . $student->tenth_marksheet) }}"
                           target="_blank"
                           class="block text-center bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 transition">

                            View 10th Marksheet

                        </a>

                    @else

                        <p class="text-red-500">
                            10th marksheet not uploaded
                        </p>

                    @endif

                </div>

                <!-- 12TH MARKSHEET -->
                <div class="bg-gray-50 p-6 rounded-xl border">

                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        12th Marksheet
                    </h3>

                    @if($student->twelfth_marksheet)

                        <a href="{{ asset('storage/' . $student->twelfth_marksheet) }}"
                           target="_blank"
                           class="block text-center bg-purple-600 text-white px-5 py-3 rounded-lg hover:bg-purple-700 transition">

                            View 12th Marksheet

                        </a>

                    @else

                        <p class="text-red-500">
                            12th marksheet not uploaded
                        </p>

                    @endif

                </div>

            </div>

            <!-- CERTIFICATIONS -->
            <div class="mt-8 bg-gray-50 p-6 rounded-xl border">

                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Certifications
                </h3>

                @if($student->certifications && count($student->certifications) > 0)

                    <div class="space-y-6">

                        @foreach($student->certifications as $index => $cert)

                            @php
                                $status = $student->certificate_status[$index] ?? 'pending';
                            @endphp

                            <div class="bg-white p-6 rounded-2xl border shadow-sm">

                                <!-- TOP SECTION -->
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                                    <div>

                                        <h4 class="font-bold text-xl text-gray-800">
                                            Certification {{ $loop->iteration }}
                                        </h4>

                                        <!-- STATUS -->
                                        <div class="mt-3">

                                            @if($status == 'verified')

                                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                                                    VERIFIED
                                                </span>

                                            @elseif($status == 'rejected')

                                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                                                    REJECTED
                                                </span>

                                            @else

                                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                                                    PENDING
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                    <!-- VIEW BUTTON -->
                                    <a href="{{ asset('storage/' . $cert) }}"
                                       target="_blank"
                                       class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition text-center">

                                        View Certificate

                                    </a>

                                </div>

                                <!-- VERIFIED DATE -->
                                @if($status == 'verified' && $student->verified_at)

                                    <p class="text-sm text-gray-500 mt-5">
                                        Verified on:
                                        {{ $student->verified_at->format('d M Y h:i A') }}
                                    </p>

                                @endif

                                <!-- REJECTION REMARK -->
                                @if($status == 'rejected' && $student->verification_remark)

                                    <div class="mt-5 bg-red-50 border border-red-200 p-4 rounded-lg">

                                        <p class="font-semibold text-red-700">
                                            Rejection Remark
                                        </p>

                                        <p class="text-red-600 mt-1">
                                            {{ $student->verification_remark }}
                                        </p>

                                    </div>

                                @endif

                                <!-- ACTION BUTTONS -->
                                <div class="mt-6 flex flex-col lg:flex-row gap-4">

                                    <!-- VERIFY -->
                                    <form method="POST"
                                          action="{{ route('admin.students.verify.certificate', [$student->id, $index]) }}">

                                        @csrf

                                        <button type="submit"
                                                class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 transition w-full">

                                            Verify

                                        </button>

                                    </form>

                                    <!-- REJECT -->
                                    <form method="POST"
                                          action="{{ route('admin.students.reject.certificate', [$student->id, $index]) }}"
                                          class="flex flex-col sm:flex-row gap-3 w-full">

                                        @csrf

                                        <input type="text"
                                               name="verification_remark"
                                               placeholder="Enter rejection remark"
                                               class="border border-gray-300 rounded-lg px-4 py-3 w-full">

                                        <button type="submit"
                                                class="bg-red-600 text-white px-5 py-3 rounded-lg hover:bg-red-700 transition">

                                            Reject

                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <p class="text-red-500">
                        No certifications uploaded
                    </p>

                @endif

            </div>

        </div>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>

    function toggleSidebar() {

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    }

</script>

</body>
</html>