<x-step :step="1">

    <main class="p-8">
        <div class="space-y-4">
            <div class="overflow-x-auto shadow ring-1 ring-black/5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Курс</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Преподаватели</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($courses as $course)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-xl font-slant text-gray-900 sm:pl-6">
                                {{ $course->title }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @if($course->instructors?->count())
                                    <div class="flex -space-x-1 overflow-hidden">
                                        @foreach($course->instructors as $instructor)
                                            <img
                                                src="{{ $instructor->avatar }}"
                                                width="80"
                                                title="{{ $instructor->name }}"
                                                alt="{{ $instructor->name }}"
                                                class="inline-block size-8 rounded-full ring-2 ring-white"
                                            />
                                        @endforeach
                                    </div>
                                @else
                                    <code>
                                        {{ $course->instructor_ids }}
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
