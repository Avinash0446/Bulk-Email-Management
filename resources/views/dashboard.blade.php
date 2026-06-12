<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500">Total Contacts</h3>
                    <p class="text-2xl font-bold">{{ $totalContacts }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500">Total Campaigns</h3>
                    <p class="text-2xl font-bold">{{ $totalCampaigns }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500">Emails Sent</h3>
                    <p class="text-2xl font-bold">{{ $emailsSent }}</p>
                </div>

                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500">Failed Emails</h3>
                    <p class="text-2xl font-bold text-red-500">{{ $failedEmails }}</p>
                </div>

            </div>

            <div class="bg-white shadow rounded p-6">
                <h3 class="text-lg font-semibold mb-4">Recent Campaigns</h3>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Campaign</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentCampaigns as $campaign)
                            <tr class="border-b">

                                <td class="py-2">
                                    {{ $campaign->name }}
                                </td>

                                <td>
                                    @if($campaign->status === 'completed')
                                        <span class="text-green-600 font-semibold">Completed</span>

                                    @elseif($campaign->status === 'processing')
                                        <span class="text-yellow-600 font-semibold">Processing</span>

                                    @elseif($campaign->status === 'scheduled')
                                        <span class="text-blue-600 font-semibold">Scheduled</span>

                                    @else
                                        <span class="text-gray-600 font-semibold">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $campaign->created_at->format('Y-m-d') }}
                                </td>

                                <td>
                                    @if(in_array($campaign->status, ['draft', 'scheduled']))
                                        <form method="POST" action="{{ route('campaigns.send', $campaign->id) }}">
                                            @csrf
                                            <button
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md shadow">
                                                Send Campaign
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm">
                                            Not available
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</x-app-layout>