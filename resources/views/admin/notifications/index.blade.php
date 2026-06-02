<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Notifications | Admin Panel</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #ede9fe, #ffffff, #ddd6fe);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }

        .loader-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader-box {
            text-align: center;
        }

        .loader-ring {
            width: 70px;
            height: 70px;
            border: 6px solid #ddd6fe;
            border-top: 6px solid #7c3aed;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #6d28d9;
            letter-spacing: 1px;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

    </style>

</head>

<body class="bg-gray-100">

<!-- ================= PAGE LOADER ================= -->

<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Notifications...
        </div>

    </div>

</div>

<div class="flex flex-col lg:flex-row min-h-screen">

    <!-- MOBILE TOPBAR -->
    <div class="lg:hidden bg-gray-900 text-white flex justify-between items-center p-4">

        <h2 class="text-xl font-bold">
            Admin Panel
        </h2>

        <button onclick="toggleSidebar()"
                class="bg-gray-700 px-3 py-2 rounded-lg">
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
                   class="block text-yellow-400 font-semibold">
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
                   class="block hover:text-yellow-400">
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
    <main class="flex-1 p-4 sm:p-6 lg:p-10 overflow-x-hidden">

        <!-- PAGE HEADER -->
        <div class="mb-8">

            <h1 class="text-2xl sm:text-3xl font-bold text-indigo-700">
                Email Notifications
            </h1>

            <p class="text-gray-600 mt-2 text-sm sm:text-base">
                Send bulk or targeted placement communication emails
            </p>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-xl text-center mb-6 shadow">
                {{ session('success') }}
            </div>

        @endif

        <!-- FORM -->
        <form method="POST"
              action="/admin/notifications/send"
              class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 lg:p-8">

            @csrf

            <!-- RECIPIENT TYPE -->
            <div class="mb-5">

                <label class="block font-semibold mb-2 text-gray-700">
                    Send To
                </label>

                <select name="recipient_type"
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        required>

                    <option value="all_students"
                        {{ ($recipientType ?? '') == 'all_students' ? 'selected' : '' }}>
                        All Students
                    </option>

                    <option value="selected_students"
                        {{ ($recipientType ?? '') == 'selected_students' ? 'selected' : '' }}>
                        Selected Students
                    </option>

                    <option value="accepted_students"
                        {{ ($recipientType ?? '') == 'accepted_students' ? 'selected' : '' }}>
                        Accepted Students
                    </option>

                    <option value="rejected_students"
                        {{ ($recipientType ?? '') == 'rejected_students' ? 'selected' : '' }}>
                        Rejected Students
                    </option>

                    <option value="interview_students"
                        {{ ($recipientType ?? '') == 'interview_students' ? 'selected' : '' }}>
                        Interview Scheduled Students
                    </option>

                </select>

            </div>

            <!-- JOB SELECT -->
            <div class="mb-5">

                <label class="block font-semibold mb-2 text-gray-700">
                    Select Job (Optional)
                </label>

                <select name="job_id"
                        id="jobSelect"
                        onchange="fillJobDetails()"
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                    <option value="">
                        -- Select Job --
                    </option>

                    @foreach($jobs as $job)

                        <option
                            value="{{ $job->id }}"
                            data-company="{{ $job->company->name }}"
                            data-title="{{ $job->title }}"
                            {{ ($selectedJobId ?? '') == $job->id ? 'selected' : '' }}>

                            {{ $job->title }} - {{ $job->company->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- AUTO FILLED DETAILS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

                <div>

                    <label class="block font-semibold mb-2 text-gray-700">
                        Job Title
                    </label>

                    <input type="text"
                           id="jobTitle"
                           readonly
                           class="w-full p-3 border border-gray-300 rounded-xl bg-gray-100">

                </div>

                <div>

                    <label class="block font-semibold mb-2 text-gray-700">
                        Company Name
                    </label>

                    <input type="text"
                           id="companyName"
                           readonly
                           class="w-full p-3 border border-gray-300 rounded-xl bg-gray-100">

                </div>

            </div>

            <!-- SUBJECT -->
            <div class="mb-5">

                <label class="block font-semibold mb-2 text-gray-700">
                    Email Subject
                </label>

                <input type="text"
                       name="subject"
                       placeholder="Enter email subject"
                       required
                       class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">

            </div>

            <!-- MESSAGE -->
            <div class="mb-5">

                <label class="block font-semibold mb-2 text-gray-700">
                    Message
                </label>

                <textarea name="message"
                          rows="10"
                          placeholder="Write your email content here..."
                          required
                          class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none resize-none"></textarea>

            </div>

            <!-- QUICK TEMPLATES -->
            <div class="mb-6">

                <label class="block font-semibold mb-2 text-gray-700">
                    Quick Templates
                </label>

                <select onchange="insertTemplate(this.value)"
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                    <option value="">
                        Select Template
                    </option>

                    <option value="interview">
                        Interview Schedule
                    </option>

                    <option value="acceptance">
                        Application Accepted
                    </option>

                    <option value="rejection">
                        Application Rejected
                    </option>

                    <option value="job">
                        New Job Posting
                    </option>

                </select>

            </div>

            <!-- SUBMIT BUTTON -->
            <button class="w-full bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700 transition font-bold shadow-md">

                Send Notifications

            </button>

        </form>

    </main>

</div>

<!-- SCRIPT -->
<script>

    function toggleSidebar() {

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    }

    function fillJobDetails() {

        const jobSelect = document.getElementById('jobSelect');
        const selectedOption = jobSelect.options[jobSelect.selectedIndex];

        document.getElementById('jobTitle').value =
            selectedOption.getAttribute('data-title') || '';

        document.getElementById('companyName').value =
            selectedOption.getAttribute('data-company') || '';

    }

    async function insertTemplate(type) {

        const subject = document.querySelector('input[name="subject"]');
        const message = document.querySelector('textarea[name="message"]');

        const jobSelect = document.getElementById('jobSelect');
        const jobId = jobSelect.value;

        const jobTitle = document.getElementById('jobTitle').value;
        const companyName = document.getElementById('companyName').value;

        let jobInfo = '';

        if (jobTitle && companyName) {

            jobInfo =
                `\n\nJob Details:` +
                `\nJob Title: ${jobTitle}` +
                `\nCompany: ${companyName}`;

        }

        // =========================================
        // INTERVIEW TEMPLATE
        // =========================================
        if(type === 'interview') {

            subject.value =
                `Interview Schedule Notification - ${jobTitle || 'Placement Opportunity'}`;

            let interviewDetails = '';

            if(jobId) {

                try {

                    const response =
                        await fetch(`/admin/interview-details/${jobId}`);

                    const data = await response.json();

                    if(data.success) {

                        interviewDetails =
                            `\n\nInterview Details:` +
                            `\nDate: ${data.interview.interview_date}` +
                            `\nTime: ${data.interview.interview_time}` +
                            `\nMode: ${data.interview.mode}` +
                            `\nVenue/Location: ${data.interview.location}` +
                            `\nAdditional Notes: ${
                                data.interview.notes || 'No additional instructions.'
                            }`;

                    } else {

                        interviewDetails =
                            `\n\nInterview details are not available yet.`;

                    }

                } catch(error) {

                    interviewDetails =
                        `\n\nUnable to load interview details.`;

                }

            }

            message.value =
                `Dear Student,\n\n` +

                `Congratulations! Your interview has been scheduled successfully.` +

                `${jobInfo}` +

                `${interviewDetails}` +

                `\n\nPlease arrive on time and carry all required documents.` +

                `\n\nBest Regards,\nPlacement Cell`;

        }

        // =========================================
        // ACCEPTANCE TEMPLATE
        // =========================================
        if(type === 'acceptance') {

            subject.value =
                `Application Accepted - ${jobTitle || 'Placement Opportunity'}`;

            message.value =
                `Congratulations!\n\n` +
                `We are pleased to inform you that your application has been accepted.` +
                `${jobInfo}` +
                `\n\nFurther onboarding instructions and next steps will be communicated shortly.` +
                `\n\nBest Regards,\nPlacement Cell`;

        }

        // =========================================
        // REJECTION TEMPLATE
        // =========================================
        if(type === 'rejection') {

            subject.value =
                `Application Update - ${jobTitle || 'Placement Opportunity'}`;

            message.value =
                `Dear Student,\n\n` +
                `Thank you for your interest. We regret to inform you that your application was not selected for the next stage.` +
                `${jobInfo}` +
                `\n\nWe encourage you to continue applying for future opportunities.` +
                `\n\nBest Regards,\nPlacement Cell`;

        }

        // =========================================
        // JOB TEMPLATE
        // =========================================
        if(type === 'job') {

            subject.value =
                `New Job Opportunity - ${jobTitle || 'Placement Opportunity'}`;

            message.value =
                `Dear Student,\n\n` +
                `A new placement opportunity is now available.` +
                `${jobInfo}` +
                `\n\nVisit your dashboard to review eligibility criteria and submit your application before the deadline.` +
                `\n\nBest Regards,\nPlacement Cell`;

        }

    }

    // AUTO FILL ON LOAD + PAGE LOADER
    window.onload = function () {

        fillJobDetails();

        setTimeout(() => {

            document.getElementById('pageLoader')
                .classList.add('loader-hidden');

        }, 700);

    };

</script>

</body>
</html>