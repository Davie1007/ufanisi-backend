<x-app-layout>
    @section('title', 'Contact Messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 font-medium text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Received</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($messages as $m)
                <tr class="hover:bg-gray-50 transition {{ !$m->is_read ? 'bg-yellow-50/30' : '' }}">
                    <td class="px-6 py-4">
                        @if ($m->is_read)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Read</span>
                        @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">New</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $m->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $m->email }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $m->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.messages.show', $m->id) }}" class="text-pink-600 hover:text-pink-800 hover:bg-pink-50 px-2 py-1 rounded transition" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.messages.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Delete this message?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded transition" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No messages found.</td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $messages->links() }}</div>
        @endif
    </div>
</x-app-layout>
