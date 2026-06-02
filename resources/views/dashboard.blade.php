<x-app-layout>

    @if(session('success'))
        <div class="max-w-6xl mx-auto mt-6">
            <div class="bg-green-200 text-green-800 p-4 rounded-lg text-center shadow">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl rounded-2xl p-10">

                <!-- Header -->
                <h1 class="text-4xl font-extrabold text-center text-blue-700 mb-3">
                    Welcome to Campus Placement Management System
                </h1>

                <p class="text-center text-gray-600 mb-10 text-lg">
                    Manage your profile, explore job opportunities, and track applications efficiently.
                </p>

                <!-- STUDENT SECTION -->
                <h2 class="text-2xl font-bold text-gray-700 mb-6 border-b pb-2">
                    Student Dashboard
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <!-- Student Profile -->
                    <div class="bg-blue-100 p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                        <h3 class="text-2xl font-semibold mb-4 text-blue-800">
                            Student Profile
                        </h3>

                        <p class="mb-6 text-gray-700">
                            Create and update your academic and personal profile.
                        </p>

                        <a href="{{ route('student-profile.index') }}"
                           class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            Go to Profile
                        </a>
                    </div>

                    <!-- Available Jobs -->
                    <div class="bg-green-100 p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                        <h3 class="text-2xl font-semibold mb-4 text-green-800">
                            Available Jobs
                        </h3>

                        <p class="mb-6 text-gray-700">
                            View placement opportunities and apply to jobs.
                        </p>

                        <a href="{{ route('student.jobs') }}"
                           class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                            View Jobs
                        </a>
                    </div>

                    <!-- My Applications -->
                    <div class="bg-purple-100 p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                        <h3 class="text-2xl font-semibold mb-4 text-purple-800">
                            My Applications
                        </h3>

                        <p class="mb-6 text-gray-700">
                            Track all jobs you have applied for.
                        </p>

                        <a href="{{ route('my.applications') }}"
                           class="inline-block bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                            My Applications
                        </a>
                    </div>

                </div>


                <!-- ADMIN SECTION -->
                @if(Auth::user()->role === 'admin')

                    <h2 class="text-2xl font-bold text-gray-700 mt-14 mb-6 border-b pb-2">
                        Admin Dashboard
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <!-- Manage Companies -->
                        <div class="bg-yellow-100 p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                            <h3 class="text-2xl font-semibold mb-4 text-yellow-800">
                                Manage Companies
                            </h3>

                            <p class="mb-6 text-gray-700">
                                Add, edit, and manage recruiting companies.
                            </p>

                            <a href="{{ route('companies.index') }}"
                               class="inline-block bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
                                Companies
                            </a>
                        </div>

                        <!-- Manage Jobs -->
                        <div class="bg-red-100 p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                            <h3 class="text-2xl font-semibold mb-4 text-red-800">
                                Manage Jobs
                            </h3>

                            <p class="mb-6 text-gray-700">
                                Post, edit, and manage job opportunities.
                            </p>

                            <a href="{{ route('jobs.index') }}"
                               class="inline-block bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                                Manage Jobs
                            </a>
                        </div>

                    </div>

                @endif

            </div>
        </div>
    </div>

</x-app-layout>