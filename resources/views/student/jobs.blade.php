<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10">

        <h2 class="text-3xl font-bold text-center mb-6 text-blue-700">
            Available Jobs
        </h2>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">

            @foreach($jobs as $job)
            <div class="bg-white p-6 rounded shadow hover:shadow-lg transition">

                <h3 class="text-xl font-bold text-blue-700">
                    {{ $job->title }}
                </h3>

                <p class="text-gray-600">
                    <strong>Company:</strong> {{ $job->company->name }}
                </p>

                <p class="text-gray-600">
                    <strong>Location:</strong> {{ $job->location }}
                </p>

                <p class="text-gray-600">
                    <strong>Last Date:</strong> {{ $job->last_date }}
                </p>

                <p class="text-gray-600 mt-2">
                    {{ Str::limit($job->description, 100) }}
                </p>

                <div class="mt-4 flex gap-2">

                    <!-- Apply Button -->
                    <form method="POST" action="{{ route('job.apply', $job->id) }}">
                        @csrf

                        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Apply Now
                        </button>
                    </form>

                </div>

            </div>
            @endforeach

        </div>

    </div>
</x-app-layout>