<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Prayer Requests</h2></x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @foreach ($prayers as $p)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between mb-2">
                <div>
                    <span class="font-bold">{{ $p->name }}</span>
                    @if ($p->is_anonymous) <span class="text-xs text-gray-500">(anonymous)</span> @endif
                    <span class="text-xs text-gray-500 ml-2">{{ $p->created_at->diffForHumans() }}</span>
                </div>
                <span class="text-xs px-2 py-1 rounded
                        @if($p->status === 'approved') bg-green-100 text-green-700
                        @elseif($p->status === 'answered') bg-blue-100 text-blue-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ $p->status }}
                    </span>
            </div>
            <p class="text-gray-700 mb-3">{{ $p->request }}</p>
            <div class="flex gap-2">
                @if ($p->status === 'pending')
                <form action="{{ route('admin.prayers.approve', $p->id) }}" method="POST">
                    @csrf <button class="bg-green-600 text-white px-3 py-1 rounded text-sm">Approve</button>
                </form>
                @endif
                @if ($p->status !== 'answered')
                <form action="{{ route('admin.prayers.answered', $p->id) }}" method="POST">
                    @csrf <button class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Mark Answered</button>
                </form>
                @endif
                <form action="{{ route('admin.prayers.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Delete this prayer?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
        <div>{{ $prayers->links() }}</div>
    </div>
</x-app-layout>
