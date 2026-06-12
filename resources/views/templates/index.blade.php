<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Templates</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">

        <a href="{{ route('templates.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
            + Create Template
        </a>

        <div class="bg-white mt-4 p-4 shadow rounded">

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($templates as $template)
                        <tr class="border-b">
                            <td>{{ $template->name }}</td>
                            <td>{{ $template->subject }}</td>

                            <td>
                                <a href="{{ route('templates.edit', $template->id) }}"
                                   class="text-blue-600 hover:underline inline-block bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-md shadow">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-500">
                                No templates found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>