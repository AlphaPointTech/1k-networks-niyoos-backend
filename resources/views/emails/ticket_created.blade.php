<hr>
<table>
    <tr>
        <tbody>
        <td>Created By :</td>
        <td>{{$ticket->createdBy->name}}</td>
        </tbody>
    </tr>
    <tr>
        <tbody>
        <td>Created On :</td>
        <td>{{Carbon\Carbon::parse($ticket->created_at)->toFormattedDateString()}}</td>
        </tbody>
    </tr>
    @if(!empty($ticket->store))
        <tr>
            <td>Store Name :</td>
            <td>{{$ticket->store->name}}</td>
        </tr>
        <tr>
            <td>Store Number :</td>
            <td>{{$ticket->store->mobile}}</td>
        </tr>
    @endif

    @if(!empty($ticket->customer))
        <tr>
            <td>Customer Name :</td>
            <td>{{$ticket->customer->name}}</td>
        </tr>
        <tr>
            <td>Customer Number :</td>
            <td>{{$ticket->customer->mobile}}</td>
        </tr>
    @endif
</table>

Support Message ID : {{$ticket->id}}

<h4>{{$ticket->title}}</h4>
<p>{{$ticket->remarks->first()->remark}}</p>
<hr>
