<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500 mb-1">Total Check-in</div>
            <div class="text-3xl font-bold text-blue-600">{{ $totalCheckIn }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500 mb-1">Souvenir Diberikan</div>
            <div class="text-3xl font-bold text-green-600">{{ $totalSouvenir }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500 mb-1">Persentase Kehadiran</div>
            <div class="text-3xl font-bold text-purple-600">{{ $attendanceRate }}%</div>
        </div>
    </div>

    <!-- Refresh Button -->
    <div class="flex justify-end gap-2">
        <button
            wire:click="refresh"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
        >
            Refresh
        </button>
    </div>

    <!-- Guest List Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-semibold text-lg">Daftar Tamu Check-in</h3>
        </div>

        @if(count($guests) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No.</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Telepon</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Waktu Check-in</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Souvenir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($guests as $index => $guest)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium">{{ $guest['name'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $guest['phone'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm">{{ $guest['check_in_at'] }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($guest['souvenir_taken'])
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">✓ Diberikan</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Belum</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <p>Belum ada tamu yang check-in</p>
            </div>
        @endif
    </div>
</div>
