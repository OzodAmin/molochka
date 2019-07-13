<?php ?>
@extends('admin.layouts.app')

@section('title')
    Продукты
@endsection
@section('content')
    <section class="content-header">
        <h1>
            Продукты
            <a href="{{ route('products.create') }}" class="btn btn-success">
                <i class="fa fa-btn fa-plus"></i>
                &nbsp;Новый продукт
            </a>
        </h1>
    </section>

    <div class="panel panel-default">
        <div class="panel-body">
            <table class="table table-striped table-bordered table-condensed">
                <thead>
                <tr>
                    <th>Порядок</th>
                    <th>Наименование</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Действия </th>
                </tr>
                </thead>
                <tbody>

                @foreach ($products as $key => $product)

                    <tr class="categories-users">
                        <td>
                            <button type="submit" class="btn btn-primary btn-block">
                                {{ $product->order }}
                            </button>
                        </td>
                        <td>{{ $product->title }}</td>
                        <td>{{ number_format($product->price, 0, '', ' ') }} сум</td>
                        <td contenteditable="true"
                            onblur="updateQuantity({{ $product->id }})"
                            id="{{ $product->id }}">
                                {{ $product->quantity }}
                        </td>
                        <td>
                            <a class="btn btn-primary" href="{{ route('products.edit',$product->id) }}">
                                <i class="fa fa-btn fa-edit"></i> Edit
                            </a>
                            <form action="{{ url('backend/products/'.$product->id) }}" method="POST" style="display: inline-block">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}

                                <button type="submit" id="delete-task-{{ $product->id }}" class="btn btn-danger">
                                    <i class="fa fa-btn fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('sweetalert/sweetalert.min.js') }}"></script>

    <script type="text/javascript">
        function updateQuantity(id) {
            var quantity = $("#"+id).html();
            var token = document.getElementsByName("_token")[0].value;
            $.ajax({
                type:"POST",
                url: "{{ url('backend/updateQuantity') }}",
                data: {
                    quantity: quantity,
                    id: id,
                    _token: token
                },
                success: function (response) {
                    swal("Success", response, "success");
                    console.log(response);
                }
            });
        }
    </script>
@endsection