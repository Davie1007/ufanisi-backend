<x-app-layout>
    @section('title', 'Message Details')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $message->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $message->email }} @if($message->phone) · {{ $message->phone }} @endif</p>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-500 hover:text-pink-600 flex items-center gap-1">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="p-6">
                <p class="text-xs text-gray-400 mb-4">Received {{ $message->created_at->format('M d, Y \a\t H:i') }}</p>
                <div class="bg-gray-50 p-6 rounded-lg text-gray-700 leading-relaxed whitespace-pre-line">{{ $message->message }}</div>
            </div>

            <div class="p-6 border-t border-gray-100 flex justify-end">
                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition flex items-center gap-2">
                        <i class="fas fa-trash-alt"></i> Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
