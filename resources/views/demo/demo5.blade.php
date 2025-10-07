<x-step :step="5">
    <main class="p-8">
        <div class="space-y-4">
            <div class="overflow-x-auto shadow ring-1 ring-black/5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Урок</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Комментарии</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($lessons as $lesson)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-xl font-slant text-gray-900 sm:pl-6">
                                {{ $lesson->name }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @if($lesson->comments?->count())
                                    <div>
                                        <ul class="space-y-4">
                                            @foreach($lesson->comments as $comment)
                                                <li class="border-b border-gray-200 pb-4">
                                                    <p class="text-sm font-medium text-blue-500">{{ $comment->date->format('d.m.Y H:i') }}</p>
                                                    <h3 class="font-bold text-lg">{{ $comment->name }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $comment->email }}</p>
                                                    <div class="mt-2">{{ $comment->body }}</div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    <code>
                                        No data.
                                    </code>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</x-step>
