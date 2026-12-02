<x-app-layout>
    <div class="py-10 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 overflow-hidden shadow-xl sm:rounded-2xl relative">
                <div class="p-8 text-white flex flex-col sm:flex-row justify-between items-center relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold">Application History 📜</h3>
                        <p class="text-gray-300 mt-2">View all approved and rejected applications.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-bold border-b border-gray-200">Student</th>
                                    <th class="p-4 font-bold border-b border-gray-200">Company & Position</th>
                                    <th class="p-4 font-bold border-b border-gray-200">Status</th>
                                    <th class="p-4 font-bold border-b border-gray-200">Date Submitted</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($applications as $app)
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="p-4">
                                            <div class="font-semibold text-gray-800">{{ $app->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $app->user->email }}</div>
                                        </td>
                                        <td class="p-4 text-gray-800 font-medium">
                                            {{ $app->company_name }} <br>
                                            <span class="text-sm text-gray-500 font-normal">{{ $app->position }} ({{ $app->state }})</span>
                                        </td>
                                        <td class="p-4">
                                            @if($app->status === 'approved')
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">Approved</span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">Rejected</span>
                                                @if($app->reject_reason)
                                                    <div class="text-xs text-red-600 mt-1 max-w-[200px] break-words">
                                                        {{ $app->reject_reason }}
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="p-4 text-gray-500">{{ $app->updated_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-gray-500">
                                            No history found yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>