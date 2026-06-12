<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Campaign Details</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">

        <div class="bg-white p-4 shadow rounded">

            <h3 class="text-lg font-bold mb-3">
                {{ $campaign->name }}
            </h3>

            <p>Status: {{ $campaign->status }}</p>

            <p class="mb-4">
                Scheduled: {{ $campaign->scheduled_at }}
            </p>

            <h4 class="font-semibold mb-2">Email Status</h4>

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($campaign->contacts ?? [] as $contact)
                        <tr class="border-b">
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->pivot->status ?? 'pending' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('campaigns.index') }}"
            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
            Back
        </a>

    </div>
</x-app-layout>