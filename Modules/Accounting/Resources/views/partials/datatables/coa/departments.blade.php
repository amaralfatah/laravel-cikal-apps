@if (count($row->coaDepartments))
    @php
        $chunks = $row->coaDepartments->chunk(6);
    @endphp

    @foreach ($chunks as $chunk)
        <div style="margin-bottom: 3px">
            @foreach ($chunk as $department)
                <span class="label label-default">{{ $department->name }}</span>
            @endforeach
        </div>
    @endforeach
@else
    <div>-</div>
@endif
