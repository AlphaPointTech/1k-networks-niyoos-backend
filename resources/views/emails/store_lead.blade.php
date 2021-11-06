<hr/>
Name : {{$data->name}}<br></br>
Mobile : {{$data->mobile}}<br></br>
Location : {{$data->location}}<br></br>
@if($data->existing_store == 1)
    Store Name: {{$data->store_name}}<br></br>
    Store Size: {{$data->store_size}}<br></br>
    Store Address: {{$data->store_address}}<br></br>
@else
    Home Address: {{$data->home_address}}<br></br>
@endif
<hr/>
Customer Id : {{$customer->id}}<br></br>
App Version : {{$app_version}}<br></br>
<br></br>
<br></br>
