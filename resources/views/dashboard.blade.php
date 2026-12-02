<x-app-layout>
    <div class="py-10 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 overflow-hidden shadow-xl sm:rounded-2xl relative">
                <div class="absolute right-0 top-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10"></div>
                <div class="p-8 text-white flex flex-col sm:flex-row justify-between items-center relative z-10">
                    <div class="text-center sm:text-left mb-4 sm:mb-0">
                        <h3 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-blue-100 mt-2">Here is the summary of your internship applications.</p>
                    </div>
                    <a href="{{ route('applications.create') }}" class="inline-flex items-center px-5 py-3 bg-white text-blue-700 border border-transparent rounded-lg font-bold text-sm hover:bg-gray-50 transition duration-150 shadow-md">
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Application
                    </a>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                <div class="p-6 text-gray-900">
                    <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        My Applications
                    </h4>
                    
                    @if($applications->isEmpty())
                        <div class="text-center py-12 text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-lg font-medium text-gray-600">No applications yet</p>
                            <p class="text-sm mt-1">Click "New Application" to get started.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-gray-200">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                        <th class="p-4 font-bold border-b border-gray-200">Company</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Position</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Date</th>
                                        <th class="p-4 font-bold border-b border-gray-200">Status</th>
                                        <th class="p-4 font-bold border-b border-gray-200 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach($applications as $app)
                                        <tr class="hover:bg-blue-50 transition duration-150">
                                            <td class="p-4 text-gray-800 font-semibold">{{ $app->company_name }}</td>
                                            <td class="p-4 text-gray-600">
                                                {{ $app->position }} <br>
                                                <span class="text-xs text-gray-400">{{ $app->state }}</span>
                                            </td>
                                            <td class="p-4 text-gray-500">{{ \Carbon\Carbon::parse($app->apply_date)->format('d M Y') }}</td>
                                            <td class="p-4">
                                                @if($app->status === 'pending')
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">Pending</span>
                                                @elseif($app->status === 'approved')
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">Approved</span>
                                                @else
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">Rejected</span>
                                                    @if($app->reject_reason)
                                                        <div class="text-xs text-red-600 mt-1 max-w-[200px] break-words">
                                                            <strong>Reason:</strong> {{ $app->reject_reason }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="p-4 text-right">
                                                @if($app->status === 'pending')
                                                    <a href="{{ route('applications.edit', $app) }}" class="text-blue-600 hover:text-blue-900 text-sm font-semibold mr-3 hover:underline">Edit</a>
                                                    <form method="POST" action="{{ route('applications.destroy', $app) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold hover:underline">Delete</button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400 text-sm italic flex items-center justify-end">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                        Locked
                                                    </span>
                                                @endif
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