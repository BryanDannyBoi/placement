<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10">

        <h2 class="text-3xl font-bold text-center mb-6 text-blue-700">
            My Applications
        </h2>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-hidden">

            <table class="w-full text-left border">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Job Title</th>
                        <th class="p-3">Company</th>
                        <th class="p-3">Location</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Applied On</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($applications as $app)
                        <tr class="border-t">
                            <td class="p-3">{{ $app->job->title }}</td>
                            <td class="p-3">{{ $app->job->company->name }}</td>
                            <td class="p-3">{{ $app->job->location }}</td>

                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-white
                                    @if($app->status == 'Applied') bg-blue-500
                                    @elseif($app->status == 'Shortlisted') bg-yellow-500
                                    @elseif($app->status == 'Rejected') bg-red-500
                                    @else bg-gray-500
                                    @endif">
                                    {{ $app->status }}
                                </span>
                            </td>

                            <td class="p-3">
                                {{ $app->created_at->format('d-m-Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-gray-500">
                                No applications found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>