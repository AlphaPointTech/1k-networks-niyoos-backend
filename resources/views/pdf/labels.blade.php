<html>

<head>
    <style>
        .page-break {
            clear: left;
            display: block;
            page-break-after: always;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            color: #000;
            padding: 0;
        }

        td {
            text-align: center;
            padding: 3px;
        }

        table {
            width: 100%;
            height: 100%;
            border: 1px solid;
        }
    </style>
</head>

<body style="margin:0; padding:0;">
    @for ($i = 1; $i <= $qty/2; $i++) <div style="width: 100%">
        <div style="display:inline-block; margin-left: 10px; margin-top: 4px; width: 46%; ">
            <div style="margin-top:5px;font-size:12px">
                <span>{{substr($product->name, 0, 32)}}</span>
            </div>
            <div style="margin-top:2px; font-size: 10px;">
                <span>MRP: {{$product->mrp}}</span>
                <span style="float:right">1K Price: 74.10</span>
            </div>
            <div style="margin-top:2px">
                <span style="font-size:8px">PID: {{$pId}}</span>
            </div>
            <div style="text-align:center; margin-top: 2px">
                <span style="float:left"><img src="{{$logoPath}}" width="40px; height: 40px" /></span>
                <div style="display:inline;float:right">{!!DNS1D::getBarcodeSvg($product->barcode, "C128",1.4,55)!!}</div>
            </div>
        </div>
        <div style="display:inline-block; margin-right: 15px; margin-top: 4px; width: 46%; margin-left: 5px; float:right">
            <div style="margin-top:5px;font-size:12px">
                <span>{{substr($product->name, 0, 32)}}</span>
            </div>
            <div style="margin-top:2px; font-size: 10px;">
                <span>MRP: {{$product->mrp}}</span>
                <span style="float:right">1K Price: {{$product->price}}</span>
            </div>
            <div style="margin-top:2px">
                <span style="font-size:8px">PID: {{$pId}}</span>
            </div>
            <div style="text-align:center; margin-top: 2px">
                <span style="float:left"><img src="{{$logoPath}}" width="40px; height: 40px" /></span>
                <div style="display:inline;float:right">{!!DNS1D::getBarcodeSvg($product->barcode, "C128",1.4,55)!!}</div>
            </div>
        </div>
        </div>
        <span class="page-break"></span>
        @endfor
</body>

</html>
