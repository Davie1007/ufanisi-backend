<x-app-layout>
    @section('title', 'Manage Visits')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT: Create New Event -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-plus text-pink-500"></i> Schedule New Visit
                </h3>

                <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Visit Title</label>
                        <input name="title" placeholder="e.g. Community Visit Day" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Venue</label>
                        <input name="venue" placeholder="e.g. Korogocho Children's Home" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Latitude</label>
                            <input name="latitude" type="number" step="any" placeholder="-1.2711" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Longitude</label>
                            <input name="longitude" type="number" step="any" placeholder="36.8877" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Date & Time</label>
                        <input name="starts_at" type="datetime-local" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm focus:outline-none focus:border-pink-500" required>
                    </div>

                    <button type="submit" class="w-full bg-pink-600 text-white py-2.5 rounded-lg font-bold text-sm hover:bg-pink-700 transition flex items-center justify-center gap-2">
                        <i class="fas fa-plus"></i> Create Visit
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT: List of Events -->
        <div class="lg:col-span-2 space-y-4">
            @forelse ($events as $event)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col md:flex-row justify-between gap-4 items-start md:items-center">

                <!-- Event Details -->
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-xl flex flex-col items-center justify-center flex-shrink-0
                            {{ $event->status === 'upcoming' ? 'bg-pink-50 text-pink-600' : 'bg-gray-100 text-gray-500' }}">
                        <span class="text-xs font-bold uppercase">{{ $event->starts_at->format('M') }}</span>
                        <span class="text-xl font-black leading-none">{{ $event->starts_at->format('d') }}</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold text-lg text-gray-800">{{ $event->title }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                    {{ $event->status === 'upcoming' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $event->status }}
                                </span>
                        </div>
                        <p class="text-sm text-gray-600 flex items-center gap-1">
                            <i class="fas fa-map-marker-alt text-gray-400 text-xs"></i> {{ $event->venue }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                            <i class="fas fa-clock text-gray-400 text-xs"></i> {{ $event->starts_at->format('l, M d, Y \a\t H:i') }}
                        </p>

                        <!-- Stats for this specific event -->
                        <div class="flex gap-4 mt-3 pt-3 border-t border-gray-100">
                            <div class="text-xs">
                                <span class="text-gray-500">Donations:</span>
                                <span class="font-bold text-gray-800">{{ $event->donations->count() }}</span>
                            </div>
                            <div class="text-xs">
                                <span class="text-gray-500">Volunteers:</span>
                                <span class="font-bold text-gray-800">{{ $event->volunteers->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col items-end gap-2 w-full md:w-auto">
                    @if ($event->status === 'upcoming')
                    <form action="{{ route('admin.events.complete', $event->id) }}" method="POST" onsubmit="return confirm('Mark this visit as completed? This will archive its donations and volunteers.')" class="w-full md:w-auto">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 transition flex items-center justify-center gap-2 shadow-sm">
                            <i class="fas fa-check-circle"></i> Mark as Visited
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Delete this event? This action cannot be undone.')" class="w-full md:w-auto">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-red-500 hover:text-red-700 text-xs font-medium flex items-center justify-center gap-1 py-1">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center text-gray-500">
                <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3"></i>
                <p>No visits scheduled yet. Create one on the left.</p>
            </div>
            @endforelse

            <!-- Pagination -->
            @if($events->hasPages())
            <div class="mt-4">
                {{ $events->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
