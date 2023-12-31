<x-mail title="Notifikasi Konsultasi">
    <x-slot name="header">
        <h1>Budget Request</h1>
    </x-slot>
    <div>
        <p>Please setting tax for this budget request </p>

        <table style="width: 100%">
            <tr>
                <td style="width: 140px">Attention</td>
                <td style="width: 10px">:</td>
                <td>{{$data->payment_type ?? '-'}}</td>
            </tr>
            <tr>
                <td style="width: 140px">Tanggal / Waktu</td>
                <td style="width: 10px">:</td>
                <td>{{ \Illuminate\Support\Carbon::parse($data->created_at)->format('d-m-Y / H:i:s') }}</td>
            </tr>
            <tr>
                <td style="width: 140px">Budget No</td>
                <td style="width: 10px">:</td>
                <td>{{ $data->budget_no }}</td>
            </tr>

            <tr>
                <td style="width: 140px">Note</td>
                <td style="width: 10px">:</td>
                <td>{{$data->note ?? '-'}}</td>
            </tr>

        </table>
    </div>
</x-mail>