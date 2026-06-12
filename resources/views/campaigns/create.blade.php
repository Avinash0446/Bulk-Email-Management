<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Campaign</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form method="POST" action="{{ route('campaigns.store') }}"
              class="bg-white p-6 rounded shadow">
            @csrf
            <div class="mb-4">
                <label>Campaign Name</label>
                <input name="name" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label>Template</label>
                <select name="template_id" class="w-full border p-2 rounded">
                    @foreach($templates ?? [] as $template)
                        <option value="{{ $template->id }}">
                            {{ $template->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label>Schedule</label>
                <input type="datetime-local" name="scheduled_at"
                       class="w-full border p-2 rounded">
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Create Campaign
            </button>

             <a href="{{ route('campaigns.index') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
                Back
            </a>

        </form>

    </div>
</x-app-layout>