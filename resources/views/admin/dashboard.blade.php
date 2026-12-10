<x-app-layout>
    @section('title', 'Dashboard Overview')

    {{-- CURRENT VISIT BANNER --}}
    @if ($upcoming)
    <div class="mb-8 bg-gradient-to-r from-pink-500 to-pink-600 text-white rounded-xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center shadow-md">
        <div>
            <p class="text-pink-100 text-xs font-bold uppercase tracking-wider mb-1">Current Upcoming Visit</p>
            <h2 class="text-2xl font-bold">{{ $upcoming->title }}</h2>
            <p class="text-pink-100 text-sm mt-1 flex items-center gap-2">
                <i class="fas fa-map-marker-alt"></i> {{ $upcoming->venue }}
                <span class="mx-1">·</span>
                <i class="fas fa-calendar"></i> {{ $upcoming->starts_at->format('l, M d, Y \a\t H:i') }}
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <a href="{{ route('admin.donations.index', ['event_id' => $upcoming->id]) }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-semibold transition">
                View Donations
            </a>
            <a href="{{ route('admin.volunteers.index', ['event_id' => $upcoming->id]) }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-semibold transition">
                View Volunteers
            </a>
        </div>
    </div>
    @else
    <div class="mb-8 bg-gray-800 text-white rounded-xl p-6 flex justify-between items-center shadow-md">
        <div>
            <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Status</p>
            <h2 class="text-xl font-bold">No upcoming visit scheduled</h2>
            <p class="text-gray-400 text-sm mt-1">New donations will not be tied to a specific visit until you create one.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="bg-pink-600 hover:bg-pink-700 px-4 py-2 rounded-lg text-sm font-bold transition">
            Create a Visit
        </a>
    </div>
    @endif

    {{-- KPI CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <!-- Raised for this visit -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute right-0 top-0 w-16 h-16 bg-green-50 rounded-bl-full -z-0"></div>
            <p class="text-xs text-gray-500 font-medium uppercase mb-1 relative z-10">Raised (This Visit)</p>
            <p class="text-2xl font-bold text-gray-800 relative z-10">KES {{ number_format($visitRaised) }}</p>
            <div class="mt-2 text-xs text-green-600 flex items-center gap-1 relative z-10"><i class="fas fa-arrow-up"></i> Successful</div>
        </div>

        <!-- Donations this visit -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute right-0 top-0 w-16 h-16 bg-blue-50 rounded-bl-full -z-0"></div>
            <p class="text-xs text-gray-500 font-medium uppercase mb-1 relative z-10">Donations (This Visit)</p>
            <p class="text-2xl font-bold text-gray-800 relative z-10">{{ $visitDonations }}</p>
            <div class="mt-2 text-xs text-blue-600 flex items-center gap-1 relative z-10"><i class="fas fa-receipt"></i> Count</div>
        </div>

        <!-- Volunteers this visit -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute right-0 top-0 w-16 h-16 bg-purple-50 rounded-bl-full -z-0"></div>
            <p class="text-xs text-gray-500 font-medium uppercase mb-1 relative z-10">Volunteers (This Visit)</p>
            <p class="text-2xl font-bold text-gray-800 relative z-10">{{ $visitVolunteers }}</p>
            <div class="mt-2 text-xs text-purple-600 flex items-center gap-1 relative z-10"><i class="fas fa-hands-helping"></i> Signed up</div>
        </div>

        <!-- Global members -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute right-0 top-0 w-16 h-16 bg-pink-50 rounded-bl-full -z-0"></div>
            <p class="text-xs text-gray-500 font-medium uppercase mb-1 relative z-10">Total Members</p>
            <p class="text-2xl font-bold text-gray-800 relative z-10">{{ $totalMembers }}</p>
            <div class="mt-2 text-xs text-pink-600 flex items-center gap-1 relative z-10"><i class="fas fa-users"></i> All time</div>
        </div>

        <!-- Pending prayers -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute right-0 top-0 w-16 h-16 bg-yellow-50 rounded-bl-full -z-0"></div>
            <p class="text-xs text-gray-500 font-medium uppercase mb-1 relative z-10">Pending Prayers</p>
            <p class="text-2xl font-bold text-gray-800 relative z-10">{{ $pendingPrayers }}</p>
            <div class="mt-2 text-xs text-yellow-600 flex items-center gap-1 relative z-10"><i class="fas fa-clock"></i> Awaiting</div>
        </div>
    </div>

    {{-- UNREAD MESSAGES ALERT --}}
    @if ($unreadMessages > 0)
    <div class="mb-8 bg-red-50 border border-red-100 rounded-xl p-4 flex items-center justify-between">
        <div class="flex items-center gap-3 text-red-700">
            <i class="fas fa-envelope text-lg"></i>
            <p class="font-medium text-sm">You have <strong>{{ $unreadMessages }}</strong> unread contact messages.</p>
        </div>
        <a href="{{ route('admin.messages.index') }}" class="text-sm font-bold text-red-700 hover:underline">View Messages →</a>
    </div>
    @endif

    {{-- QUICK LINKS --}}
    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('admin.donations.index') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center hover:shadow-md hover:border-pink-200 transition group">
            <div class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition">
                <i class="fas fa-coins"></i>
            </div>
            <span class="font-medium text-sm text-gray-700">View Donations</span>
        </a>
        <a href="{{ route('admin.members.index') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center hover:shadow-md hover:border-pink-200 transition group">
            <div class="w-12 h-12 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition">
                <i class="fas fa-users"></i>
            </div>
            <span class="font-medium text-sm text-gray-700">Manage Members</span>
        </a>
        <a href="{{ route('admin.prayers.index') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center hover:shadow-md hover:border-pink-200 transition group">
            <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition">
                <i class="fas fa-pray"></i>
            </div>
            <span class="font-medium text-sm text-gray-700">Moderate Prayers</span>
        </a>
        <a href="{{ route('admin.financials.index') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center hover:shadow-md hover:border-pink-200 transition group">
            <div class="w-12 h-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl mb-3 group-hover:scale-110 transition">
                <i class="fas fa-chart-line"></i>
            </div>
            <span class="font-medium text-sm text-gray-700">Financials</span>
        </a>
    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Donations (this visit) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Recent Donations (This Visit)</h3>
                <a href="{{ route('admin.donations.index', $upcoming ? ['event_id' => $upcoming->id] : []) }}" class="text-xs text-pink-600 font-medium hover:underline">View All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentDonations as $d)
                <div class="p-4 flex justify-between items-center hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-sm font-bold">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <div>
                            <p class="font-medium text-sm text-gray-800">{{ $d->name ?? 'Anonymous' }}</p>
                            <p class="text-xs text-gray-500">{{ $d->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <p class="font-bold text-green-600 text-sm">+KES {{ number_format($d->amount) }}</p>
                </div>
                @empty
                <div class="p-6 text-center text-gray-500 text-sm">No donations yet for this visit.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Members (global) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Recent Members</h3>
                <a href="{{ route('admin.members.index') }}" class="text-xs text-pink-600 font-medium hover:underline">View All</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentMembers as $m)
                <div class="p-4 flex justify-between items-center hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center text-sm font-bold">
                            {{ substr($m->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-sm text-gray-800">{{ $m->name }}</p>
                            <p class="text-xs text-gray-500">{{ $m->email }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400">{{ $m->created_at->diffForHumans() }}</p>
                </div>
                @empty
                <div class="p-6 text-center text-gray-500 text-sm">No members yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
