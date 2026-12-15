<x-filament-panels::page>

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-2xl font-bold mb-6">
            Realtime Fingerprint Attendance
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full border text-sm">

                <thead class="bg-gray-100">

                    <tr>
                        <th class="border p-3 text-left">User ID</th>
                        <th class="border p-3 text-left">Timestamp</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($logs as $log)

                        <tr class="hover:bg-gray-50">

                            <td class="border p-3">
                                {{ $log['user_id'] }}
                            </td>

                            <td class="border p-3">
                                {{ $log['timestamp'] }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="border p-4 text-center text-gray-500">
                                Tidak ada data fingerprint
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-filament-panels::page>