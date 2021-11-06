@extends('web.layouts.app')

@section('title', 'Coupons')

@section('content')
    <header class="content__title">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">Coupons</li>
                </ol>
                <h1 class="h2">Coupons</h1>
            </div>
            {{-- @can('create-coupon')
                <div class="mb-2">
                    <a href="{{route('web::coupons.create')}}" class="btn btn-primary btn--icon-text"><i class="zmdi zmdi-collection-plus"></i> Add Coupon</a>
                </div>
            @endcan --}}
        </div>
    </header>
    @include('web.grid')
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function () {
        $('input[name=coupon-visibility]').on('change', async function (event) {
            console.log({event});
            const id = $(this).data('id');
            console.log({id});
            const visibility = $(this).is(':checked') ? 1 : 0;
            console.log({visibility});

            await $.ajax({
                type: "POST",
                url: `/coupons/${id}/toggle`,
                data: {
                    visibility
                },
                success: (response) => {
                    console.log({response})
                },
                error: (error) => {
                    console.log("ERROR : ", error);
                },
            });
        });
    });
</script>
@endpush
