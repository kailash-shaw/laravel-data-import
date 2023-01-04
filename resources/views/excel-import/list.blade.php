@extends('admin.layouts.index')

@section('metaDescription')
Customer List
@endsection

@section('metaKeyword')
Customer List
@endsection

@section('pageTitle')
Customer List
@endsection


<!---:- page css begin -:--->
@section('pageCss')
<link rel="stylesheet" type="text/css"
    href="{{asset('public/admin')}}/app-assets/vendors/css/tables/datatable/datatables.min.css">
@endsection
<!---:- page css end -:--->

@section('breadCrumbs')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Customer Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Customer List
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.banner.create') }}" data-toggle="tooltip" data-placement="top"
data-original-title="Add New" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
<i class="fa fa-plus"></i>
</a>
</div>
</div> --}}

@endsection

@section('bodyContent')

<!-- Scroll - horizontal and vertical table -->
<section id="horizontal-vertical">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    {{-- <h4 class="card-title">Scroll - horizontal and vertical</h4> --}}
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            <table class="table nowrap " id="cmsList">
                                <thead>
                                    <tr>
                                        <th>SL#</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Address</th>
                                        <th>Store Number</th>
                                        <th>Vehicle Make</th>
                                        <th>Vehicle Model</th>
                                        <th>Date</th>


                                        <th>Brainsell Marketing</th>
                                        {{-- <th class="text-center">Actions</th> --}}

                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/ Scroll - horizontal and vertical table -->

@endsection
<!---:- page js begin -:--->
@section('pageJs')

<!-- BEGIN: Page Vendor JS-->

<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
{{-- <script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script> --}}
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>

<script src="{{asset('public/admin')}}/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/extensions/polyfill.min.js"></script>
<!-- END: Page Vendor JS-->

<script>
    $( function () {

        $( '#cmsList' ).DataTable( {
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{route("admin.customerList")}}?ajaxData=1',
                method: 'get',
                headers: {
                    'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                }
            },
            "pageLength": 25,
            "order": [
                // [0, 'desc'],

            ],
            "columnDefs": [ {
                'orderable': false,
                'targets': [ 0 ]
            } ],
            columns: [ {
                    data: 'DT_RowIndex',
                    name: 'customers.id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'customer_first_name',
                    name: 'customer_first_name',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'customer_last_name',
                    name: 'customer_last_name',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'customer_address',
                    name: 'customer_address',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'store_number',
                    name: 'store_number',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'vehicle_make',
                    name: 'vehicle_make',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'vehicle_model',
                    name: 'vehicle_model',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'last_invoice_date',
                    name: 'last_invoice_date',
                    orderable: true,
                    searchable: true
                },
                {
                    data: 'brainsell_marketing',
                    name: 'brainsell_marketing',
                    orderable: true,
                    searchable: true
                },

                // {
                //     data: 'action',
                //     name: 'action',
                //     orderable: false,
                //     searchable: false
                // }

            ]
        } );
    } );



    function destroyCategory( id ) {

        const delete_url = $( id ).data( 'href' );
        const swalWithBootstrapButtons = Swal.mixin( {
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        } );

        swalWithBootstrapButtons.fire( {
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgba(240,255,240,0.7)`,
            confirmButtonColor: '#ed1574',
            cancelButtonColor: '#299969',
        } ).then( ( result ) => {
            if ( result.value ) {
                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    type: 'DELETE',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: ( data ) => {
                        swalWithBootstrapButtons.fire(
                            'Deleted!',
                            `You've successfully deleted the data.`,
                            'success'
                        )
                        refreshDataTable()
                    }
                } )
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                // 'Cancelled',
                // 'Your imaginary file is safe :)',
                // 'error'
                // )
            }
        } )


    };


    function refreshDataTable() {
        $( '#cmsList' ).DataTable().ajax.reload();
    }

</script>
@endsection
<!---:- page js end -:--->
