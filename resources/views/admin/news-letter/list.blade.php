@extends('admin.layouts.index')

@section('metaDescription')
NewsLetter List
@endsection

@section('metaKeyword')
NewsLetter List
@endsection

@section('pageTitle')
NewsLetter List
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
            <h2 class="content-header-title float-left mb-0">Newsletter Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Newsletter List
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.news-letter.create') }}" data-toggle="tooltip" data-placement="top"
            data-original-title="Add New" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            <i class="fa fa-plus"></i>
        </a>
    </div>
</div>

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
                                        <th>Title</th>
                                        <th>Subject</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Actions</th>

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




<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Assign Newsletter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="col-12">


                    <div class="text-bold-600 font-medium-2">
                        User List

                    </div>
                    <div class="form-group">
                        <input type="hidden" name="url" id="url" data-url="">
                        <div class="vs-checkbox-con vs-checkbox-primary">
                            <input type="checkbox" value="false" id="checkbox" name="checkbox" class='checkbox'>
                            <span class="vs-checkbox">
                                <span class="vs-checkbox--check">
                                    <i class="vs-icon feather icon-check"></i>
                                </span>
                            </span>
                            <span class="">Select All</span>
                        </div>

                        <select class="select2 form-control" multiple="multiple" id="large-select-multi">
                            @forelse ($userList as $key=>$value )
                            <option value="{{ $value->id }}">{{ $value->email }}</option>

                            @empty
                            <option readonly disabled selected>No user found</option>

                            @endforelse
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="sendNewsLetterBtn">Send Newsletter</button>
            </div>
        </div>
    </div>
</div>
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


<script src="{{asset('public/admin')}}/app-assets/vendors/js/forms/select/select2.full.min.js"></script>

{{-- <script src="{{asset('public/admin')}}/app-assets/js/scripts/forms/select/form-select2.js"></script> --}}

<link rel="stylesheet" type="text/css"
    href="{{asset('public/admin')}}/app-assets/vendors/css/forms/select/select2.min.css">

<link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/assets/css/style.css">
<script>
    $( function () {
        $( 'input[name=checkbox]' ).attr( 'checked', true ).change();
        var assignUrl = '';
        $( '#cmsList' ).DataTable( {
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{route("admin.news-letter.index")}}?ajaxData=1',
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
                'targets': [ 0, 3 ]
            } ],
            columns: [ {
                    data: 'DT_RowIndex',
                    name: 'Banners.id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'subject',
                    name: 'subject'
                },
                // {
                //     data: 'description',
                //     name: 'description',
                //     orderable: false,
                //     searchable: false
                // },
                {
                    data: 'status',
                    name: 'status'
                },

                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }

            ]
        } );

        $( '.select2' ).select2( {
            dropdownAutoWidth: true,
            width: '100%',
            containerCssClass: 'select-lg'
        } );

        $( "#checkbox" ).click( function () {
            if ( $( "#checkbox" ).is( ':checked' ) ) {
                $( ".select2 > option" ).prop( "selected", true );
                $( ".select2" ).trigger( "change" );
            } else {
                $( ".select2 > option" ).prop( "selected", false );
                $( ".select2 > option" ).removeAttr( "selected" );
                $( ".select2" ).trigger( "change" );
            }
        } );

        $( "#sendNewsLetterBtn" ).click( function () {
            var userId = $( ".select2" ).val();
            // $( "#checkbox" ).attr( 'checked', true ).change();
            // $( '.checkbox' ).attr( 'checked', true ).change();


            assignUrl = $( '#url' ).data( 'url' );
            // alert( assignUrl );
            if ( userId != '' ) {
                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    type: 'get',
                    url: assignUrl,
                    data: {
                        user_id: userId
                    },
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: ( data ) => {
                        $( ".select2 > option" ).prop( "selected", false );
                        $( ".select2 > option" ).removeAttr( "selected" );
                        $( ".select2" ).trigger( "change" );
                        $( "#checkbox" ).prop( "checked", false );
                        setTimeout( () => {
                            $( 'input[name=checkbox]' ).attr( 'checked', false )
                                .change();
                        }, 1000 );
                        $( '#staticBackdrop' ).modal( 'hide' );
                        const swalWithBootstrapButtons = Swal.mixin( {
                            customClass: {
                                confirmButton: 'btn btn-primary m-r-5',
                                cancelButton: 'btn btn-info'
                            },
                            buttonsStyling: true
                        } );
                        swalWithBootstrapButtons.fire(
                            'NewsLetter Assigned!',
                            `You've successfully assigned the newsletter.`,
                            'success'
                        )

                        refreshDataTable()
                    }
                } )
            } else {
                alert( 'Please select at least one user.' );
            }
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

    function assignUser( id ) {

        const delete_url = $( id ).data( 'href' );
        const newsLetterId = $( id ).data( 'id' );
        $( '#url' ).data( 'url', delete_url );

        $( '#staticBackdrop' ).modal( 'show' );
    };


    function refreshDataTable() {
        $( '#cmsList' ).DataTable().ajax.reload();
    }

</script>
@endsection
<!---:- page js end -:--->
