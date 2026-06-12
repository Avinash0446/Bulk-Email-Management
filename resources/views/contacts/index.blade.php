<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Contacts</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex gap-3">
            <a href="{{ route('contacts.upload.form') }}"
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md shadow">
                + Upload CSV
            </a>
             <a href="{{ route('dashboard') }}"
                class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
               Back
            </a>
        </div>

        {{-- <div class="bg-white mt-4 shadow p-4 rounded">

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">

                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($contacts ?? [] as $contact)
                        <tr class="border-b">
                            <td>{{ $contact->email }}</td>
                            <td>Edit | Delete</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $contacts->links() }}
            </div>
        </div> --}}

    </div>
</x-app-layout>