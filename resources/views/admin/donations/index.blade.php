<x-app-layout>
    @section('title', 'Donations')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- Filter Bar -->
        <div class="p-4 border-b border-gray-100 flex flex-wrap gap-4 items-center justify-between">
            <div class="flex gap-2">
                <a href="{{ route('admin.donations.index', ['event_id' => request('event_id')]) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium {{ !request('status') ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">All</a>
                <a href="{{ route('admin.donations.index', ['status' => 'success', 'event_id' => request('event_id')]) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('status') === 'success' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Success</a>
                <a href="{{ route('admin.donations.index', ['status' => 'pending', 'event_id' => request('event_id')]) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Pending</a>
                <a href="{{ route('admin.donations.index', ['status' => 'failed', 'event_id' => request('event_id')]) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('status') === 'failed' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Failed</a>
            </div>

            <!-- Visit Selector -->
            <form method="GET" class="flex items-center gap-2">
                @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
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
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Donor</th>
                    <th class="px-6 py-4">Phone</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Receipt</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th class="px-6 py-4">Status</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($donations as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                        {{ $d->created_at->format('M d, Y H:i') }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $d->name ?? 'Anonymous' }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $d->phone_number }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $d->type }}</td>
                    <td class="px-6 py-4 text-xs font-mono text-gray-500">{{ $d->mpesa_receipt ?? '-' }}</td>
                    <td class="px-6 py-4 text-right font-bold text-gray-800">KES {{ number_format($d->amount, 2) }}</td>
                    <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    @if($d->status === 'success') bg-green-100 text-green-700
                                    @elseif($d->status === 'pending') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst($d->status) }}
                                </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-receipt text-4xl text-gray-300 mb-3"></i>
                            <p>No donations found for this visit.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($donations->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $donations->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
