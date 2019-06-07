<?php ?>
@extends('admin.layouts.app')

@section('title')
    Заказы за {{ \Carbon\Carbon::today()->format('d/m/Y') }}
@endsection

@section('css')
    <link href="{{ asset('DataTables/DataTables-1.10.18/css/jquery.dataTables.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    {{--<div class="panel panel-default">--}}
    {{--<div class="panel-body">--}}
    {{--<table class="table table-striped table-bordered table-condensed" id="table">--}}
    {{--<thead>--}}
    {{--<tr>--}}
    {{--<th>Пользователь</th>--}}
    {{--<th>Товар</th>--}}
    {{--<th>Количество</th>--}}
    {{--<th>Дата</th>--}}
    {{--</tr>--}}
    {{--</thead>--}}
    {{--</table>--}}
    {{--</div>--}}
    {{--</div>--}}

    <div class="panel panel-default">
        <div class="panel-body">
            <table class="table table-striped table-bordered table-condensed">
                <thead>
                <tr>
                    <th>Пользователь</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>

                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->user->name }}</td>
                        <td>
                            <input type="button"
                                   name="ordername"
                                   value='Заказы магазина "<?= $order->user->name; ?>" за {{ \Carbon\Carbon::today()->format('d/m/Y') }}'
                                   id="<?= $order->id; ?>"
                                   class="btn btn-success btn-block view_data"/>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div id="dataModal" class="modal fade">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title" id="modalTitle"></h4>
                        </div>
                        <div class="modal-body">
                            @csrf
                            <table class="table table-striped table-bordered table-condensed" id="table">
                                <thead>
                                <tr>
                                    <th>Товар</th>
                                    <th>Количество</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('DataTables/DataTables-1.10.18/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('DataTables/Buttons-1.5.6/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('DataTables/Buttons-1.5.6/js/buttons.flash.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="{{ asset('DataTables/pdfmake-0.1.36/pdfmake.min.js') }}"></script>
    <script src="{{ asset('DataTables/pdfmake-0.1.36/vfs_fonts.js') }}"></script>
    <script src="{{ asset('DataTables/Buttons-1.5.6/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('DataTables/Buttons-1.5.6/js/buttons.print.min.js') }}"></script>
    <script>

        $(function () {
            var order_id = 0;
            var _token = $("input[name=_token]").val();

            $('.view_data').click(function () {
                order_id = $(this).attr("id");
                var ordername = $(this).attr("value");

                $('#modalTitle').html(ordername);
                $('#dataModal').modal("show");
                $("#table").dataTable().fnDestroy()

                $('#table').DataTable({
                    processing: true,
                    serverSide: true,
                    ordering: false,
                    info: false,
                    searching: false,
                    paging: false,
                    ajax: {
                        url: '{!! route( 'ordersList' ) !!}',
                        method: "post",
                        data: {order_id: order_id, _token: _token},
                    },
                    columns: [
                        {data: 'title', name: 'product.title'},
                        {data: 'quantity', name: 'order_product.quantity'}
                    ],
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'print',
                            title: ordername,
                        },
                        {
                            extend: 'excel',
                            title: ordername,
                        },
                        // 'csv', 'excel', 'pdf',

                    ]
                });

            });

        });
    </script>
@endsection