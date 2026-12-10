<x-app-layout>
    @section('title', 'Members')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 font-medium text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Member</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Phone</th>
                    <th class="px-6 py-4">Joined Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse ($members as $m)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs">
                                {{ substr($m->name, 0, 1) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $m->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $m->email }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $m->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $m->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.members.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Remove this member?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded transition" title="Remove">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No members found.</td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($members->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $members->links() }}</div>
        @endif
    </div>
</x-app-layout>
