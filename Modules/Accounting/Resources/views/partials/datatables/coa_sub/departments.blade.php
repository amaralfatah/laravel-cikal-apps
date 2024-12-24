{{--accounting::partials.datatables.coa_sub.departements--}}
@if (count($row->coaSubDepartments))
    @php
        $chunks = $row->coaSubDepartments->chunk(6);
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
