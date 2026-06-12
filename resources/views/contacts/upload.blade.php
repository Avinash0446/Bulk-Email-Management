<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Upload Contacts CSV</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form action="{{ route('contacts.upload') }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-6 shadow rounded">
            @csrf
            <div class="mb-4">
                <label class="block font-medium">Select CSV File</label>

                <input type="file" name="file" accept=".csv,.xlsx" class="w-full border p-2 rounded">
            </div>

            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Upload CSV
            </button>
        </form>
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
            Back
        </a>
    </div>
</x-app-layout>