@extends('layouts.app') 

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                Admin Dashboard - User Feedback
            </h2>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                
                @if($feedbacks->isEmpty())
                    <p class="text-gray-500 text-center py-4">No feedback received yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm font-light">
                            <thead>
                                <tr class="border-b font-medium dark:border-neutral-500">
                                    <th class="px-6 py-4">ID</th>
                                    <th class="px-6 py-4">Status</th> <th class="px-6 py-4">Name</th>
                                    <th class="px-6 py-4">Message</th>
                                    <th class="px-6 py-4">Date (WIB)</th>
                                    <th class="px-6 py-4">Actions</th> </tr>
                            </thead>
                            <tbody>
                                @foreach($feedbacks as $feedback)
                                <tr class="border-b hover:bg-neutral-100 dark:border-neutral-500 dark:hover:bg-neutral-600">
                                    <td class="px-6 py-4 font-medium">{{ $feedback->id }}</td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs font-bold text-white {{ $feedback->status == 'Resolved' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                            {{ $feedback->status }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">{{ $feedback->name }}</td>
                                    <td class="px-6 py-4 min-w-[300px]">{{ Str::limit($feedback->message, 50) }}</td>
                                    <td class="px-6 py-4">{{ $feedback->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }}</td>

                                    <td class="px-6 py-4 flex space-x-2">
                                        
                                        <form action="{{ route('feedback.update', $feedback->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold">
                                                {{ $feedback->status == 'Pending' ? 'Mark Resolved' : 'Mark Pending' }}
                                            </button>
                                        </form>

                                        <span class="text-gray-300">|</span>

                                        <form action="{{ route('feedback.destroy', $feedback->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold">
                                                Delete
                                            </button>
                                        </form>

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
@endsection