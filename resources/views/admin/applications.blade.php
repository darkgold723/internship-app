<x-app-layout>
    <div class="py-10 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 overflow-hidden shadow-xl sm:rounded-2xl relative">
                <div class="p-8 text-white flex flex-col sm:flex-row justify-between items-center relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold">Admin Control Panel 🛡️</h3>
                        <p class="text-gray-300 mt-2">Review and manage student internship applications.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <h4 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Pending Applications
                        </h4>
                        
                        <!-- SORT BY STATE FORM -->
                        <form method="GET" action="{{ route('admin.applications') }}" class="flex items-center space-x-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                            <label class="text-sm font-semibold text-gray-600">Filter State:</label>
                            <select name="sort_state" onchange="this.form.submit()" class="border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">All States</option>
                                @foreach(['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'Kuala Lumpur', 'Labuan', 'Putrajaya'] as $state)
                                    <option value="{{ $state }}" {{ request('sort_state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    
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
                                        <th class="p-4 font-bold border-b border-gray-200">Company & Position</th>
                                        <th class="p-4 font-bold border-b border-gray-200">State</th>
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
                                            <td class="p-4 text-gray-800 font-medium">
                                                {{ $app->company_name }} <br>
                                                <span class="text-sm text-gray-500 font-normal">{{ $app->position }}</span>
                                            </td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 bg-blue-50 text-blue-700 border border-blue-100 rounded-md text-xs font-semibold">{{ $app->state ?? 'N/A' }}</span>
                                            </td>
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

                                                    <!-- Reject Button (Trigger Modal) -->
                                                    <button type="button" onclick="openRejectModal({{ $app->id }})" class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 hover:bg-red-200 border border-red-300 rounded-md font-semibold text-xs transition ease-in-out duration-150">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Reject Modal (Hidden by default) -->
                                        <div id="rejectModal-{{ $app->id }}" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center p-4">
                                            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6">
                                                <h3 class="text-lg font-bold text-gray-800 mb-4">Reject Application</h3>
                                                <p class="text-sm text-gray-600 mb-4">Please provide a reason for rejecting <strong>{{ $app->user->name }}</strong>'s application.</p>
                                                
                                                <form method="POST" action="{{ route('admin.reject', $app) }}">
                                                    @csrf 
                                                    @method('PATCH')
                                                    <textarea name="reject_reason" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 mb-4" placeholder="e.g. Incomplete documents, CGPA does not meet requirements..." required></textarea>
                                                    
                                                    <div class="flex justify-end space-x-2">
                                                        <button type="button" onclick="closeRejectModal({{ $app->id }})" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-semibold text-sm">Cancel</button>
                                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold text-sm">Confirm Reject</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript for Modal -->
    <script>
        function openRejectModal(id) {
            document.getElementById('rejectModal-' + id).classList.remove('hidden');
        }
        function closeRejectModal(id) {
            document.getElementById('rejectModal-' + id).classList.add('hidden');
        }
    </script>
</x-app-layout>