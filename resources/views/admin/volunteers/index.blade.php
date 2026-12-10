<x-app-layout>
    @section('title', 'Volunteers')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- Filter Bar -->
        <div class="p-4 border-b border-gray-100 flex flex-wrap gap-4 items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">Volunteer Sign-ups</h3>
                <p class="text-sm text-gray-500">Manage people who have offered to help on a specific visit.</p>
            </div>

            <!-- Visit Selector -->
            <form method="GET" class="flex items-center gap-2">
                <label class="text-sm text-gray-500 font-medium">Visit:</label>
                <select name="event_id" onchange="this.form.submit()" class="border border-gray-200 rounded-lg text-sm py-1.5 px-3 focus:outline-none focus:border-pink-500 bg-gray-50 cursor-pointer">
                    <option value="">Current Upcoming</option>
                    @foreach ($events as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                    {{ $event->starts_at->format('M d, Y') }} — {{ $event->title }} ({{ ucfirst($event->status) }})
                    </option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 font-medium text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Volunteer</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Areas of Interest</th>
                    <th class="px-6 py-4">Signed Up</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($volunteers as $v)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Volunteer #{{ $v->id }}</p>
                                <p class="text-xs text-gray-500">Registered via web</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-800">{{ $v->email }}</p>
                        <p class="text-xs text-gray-500">{{ $v->phone }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach ($v->roles as $role)
                            <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-pink-50 text-pink-700 border border-pink-100">
                                            {{ $role }}
                                        </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $v->created_at->format('M d, Y') }}
                        <span class="block text-xs text-gray-400">{{ $v->created_at->diffForHumans() }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-hands-helping text-4xl text-gray-300 mb-3"></i>
                            <p>No volunteers have signed up for this visit yet.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($volunteers->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $volunteers->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
