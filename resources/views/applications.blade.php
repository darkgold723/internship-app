<x-app-layout>
    <div class="py-10 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Admin Welcome Card -->
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 overflow-hidden shadow-xl sm:rounded-2xl relative">
                <div class="p-8 text-white flex flex-col sm:flex-row justify-between items-center relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold">Admin Control Panel 🛡️</h3>
                        <p class="text-gray-300 mt-2">Review and manage student internship applications.</p>
                    </div>
                </div>
            </div>

            <!-- Pending Applications Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pending Applications
                    </h4>
                    
                    @if($applications->isEmpty())
                        <div class="text-center py-12 text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-lg font-medium text-gray-600">All caught up! 🎉</p>
                            <p class="text-sm mt-1">There are no pending applications right now.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-gray-200">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                        <th class="p-4 font-bold border-b border-gray-200">Student</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Company</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Position</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Date</th>
                                        <th class="p-4 font-bold border-b border-gray-200 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach($applications as $app)
                                        <tr class="hover:bg-gray-50 transition duration-150">
                                            <td class="p-4">
                                                <div class="font-semibold text-gray-800">{{ $app->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $app->user->email }}</div>
                                            </td>
                                            <td class="p-4 text-gray-800 font-medium">{{ $app->company_name }}</td>
                                            <td class="p-4 text-gray-600">{{ $app->position }}</td>
                                            <td class="p-4 text-gray-500">{{ \Carbon\Carbon::parse($app->apply_date)->format('d M Y') }}</td>
                                            <td class="p-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <!-- Approve Form -->
                                                    <form method="POST" action="{{ route('admin.approve', $app) }}">
                                                        @csrf 
                                                        @method('PATCH')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 hover:bg-green-200 border border-green-300 rounded-md font-semibold text-xs transition ease-in-out duration-150">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                            Approve
                                                        </button>
                                                    </form>

                                                    <!-- Reject Form -->
                                                    <form method="POST" action="{{ route('admin.reject', $app) }}">
                                                        @csrf 
                                                        @method('PATCH')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 hover:bg-red-200 border border-red-300 rounded-md font-semibold text-xs transition ease-in-out duration-150">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>