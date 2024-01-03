<x-mail :title=$title :system=$system>
    <x-slot name="header">
        <h1>{{$title}}</h1>
    </x-slot>
    <div>
        <p>{{$text}} </p>

        <table style="width: 100%">
            @foreach($data as $item)
                <tr>
                    <td style="width: 140px">{{$item['name']}}</td>
                    <td style="width: 10px">:</td>
                    <td>{{$item['value'] ?? '-'}}</td>
                </tr>

            @endforeach


        </table>
    </div>
</x-mail>