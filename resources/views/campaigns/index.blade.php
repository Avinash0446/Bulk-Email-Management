<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Campaigns</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">

        <a href="{{ route('campaigns.create') }}"
            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
            + Create Campaign
        </a>

        <div class="bg-white mt-4 p-4 shadow rounded">

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th>Name</th>
                        <th>Status</th>
                        <th>Scheduled</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($campaigns ?? [] as $campaign)
                        <tr class="border-b">
                            <td>{{ $campaign->name }}</td>
                            <td>{{ $campaign->status }}</td>
                            <td>{{ $campaign->scheduled_at }}</td>
                            <td>
                                <a href="{{ route('campaigns.show', $campaign->id) }}">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</x-app-layout>