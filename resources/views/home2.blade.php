@extends('layouts.app')

@section('title')
    Index
@endsection

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fonts/themify/themify-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fonts/Linearicons-Free-v1.0.0/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fonts/elegant-font/html-css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/animate/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/animsition/css/animsition.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/css-hamburgers/hamburgers.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/slick/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/util.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
@endsection

@section('content')
    <header class="header1">
        <!-- Header desktop -->
        <div class="container-menu-header">

            <div class="wrap_header">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="IMG-LOGO">
                </a>

                <!-- Menu -->
                <div class="wrap_menu">
                    <nav class="menu">
                        <ul class="main_menu">
                            @foreach($categories as $category)
                                <li class="sale-noti">
                                    <a href="{{ route('category',$category->slug) }}">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>

                <!-- Header Icon -->
                <div class="header-icons">
                    <p>{{ Auth::user()->name }}</p>

                    <span class="linedivide1"></span>

                    <div class="header-wrapicon2">
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <img src="{{ asset('images/exit.png') }}" class="header-icon1" alt="ICON">
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header Mobile -->
        <div class="wrap_header_mobile">
            <!-- Logo moblie -->
            <a href="/" class="logo-mobile">
                <img src="{{ asset('images/logo.png') }}" alt="IMG-LOGO">
            </a>

            <!-- Button show menu -->
            <div class="btn-show-menu">
                <!-- Header Icon mobile -->
                <div class="header-icons-mobile">
                    <p>{{ Auth::user()->name }}</p>

                    <span class="linedivide2"></span>

                    <div class="header-wrapicon2">
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <img src="{{ asset('images/exit.png') }}" class="header-icon1" alt="ICON">
                        </a>
                    </div>
                </div>

                <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div class="wrap-side-menu">
            <nav class="side-menu">
                <ul class="main-menu">
                    @foreach($categories as $category)
                        <li class="item-menu-mobile">
                            <a href="{{ route('category',$category->slug) }}">{{ $category->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            @foreach ($errors->all() as $error)
                <p><strong>{{$error}}</strong></p>
            @endforeach
        </div>
    @endif

    <!-- Cart -->
    <section class="cart bgwhite p-b-100">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <b>Товар</b>
                </div>
                <div class="col-md-2">
                    <b>Цена</b>
                </div>
                <div class="col-md-2">
                    <b>Кол-во</b>
                </div>
                <div class="col-md-2">
                    <b> </b>
                </div>
                <div class="col-md-2">
                    <b>Сумма</b>
                </div>
            </div>

            <hr>
            {!! Form::open(['route' => 'order']) !!}

            @foreach($products as $product)
                <?php $key = 0;?>
                <div class="row p-t-10">
                    <div class="col-md-4 p-t-5 alert alert-secondary" role="alert">
                        <h5>{{ $product->title }}</h5>
                    </div>
                    <div class="col-md-2 p-t-5">
                        <b id="price_{{ $product->id }}">{{ $product->price }}</b>
                        <span class="font-weight-bold">сум</span>
                    </div>
                    @if($product->quantity > 0)
                        <div class="col-md-2 p-t-5">
                            {{ $product->quantity }} шт
                        </div>

                        <div class="col-md-2 p-t-5">
                            <div class="flex-w bo5 of-hidden w-size17">
                                {{--<button class="btn-num-product-down color1 flex-c-m size7 bg8 eff2">--}}
                                    {{--<i class="fs-12 fa fa-minus" aria-hidden="true"></i>--}}
                                {{--</button>--}}

                                <input
                                        class=" m-text18 t-center num-product"
                                        min="0"
                                        id="productQuantity_{{ $product->id }}"
                                        type="number"
                                        name="quantity[]"
                                        onchange="qtyChange({{ $product->id. ','.$product->quantity }}, this.value)"
                                        onkeypress="javascript:return isNumber(event)"
                                        value="0">

                                <input type="hidden" name="ptoduct_id[]" value="{{ $product->id }}">

                                {{--<button class="btn-num-product-up color1 flex-c-m size7 bg8 eff2">--}}
                                    {{--<i class="fs-12 fa fa-plus" aria-hidden="true"></i>--}}
                                {{--</button>--}}
                            </div>
                        </div>

                        <div class="col-md-2 p-t-5">
                            <p id="total_{{$product->id}}" class="prices">0</p>
                        </div>
                    @else
                        <div class="col-md-6 p-t-5">
                            <b>Нет в наличии </b>
                        </div>
                    @endif
                </div>
            @endforeach

        <!-- Total -->
            <div class="bo9 w-size18 p-l-40 p-r-40 p-t-30 p-b-38 m-t-30 m-r-0 m-l-auto p-lr-15-sm">
                <!--  -->
                <div class="flex-w flex-sb-m p-b-30">
					<span class="m-text22 w-size6 w-full-sm">
						Итого:
					</span>

                    <input class="m-text21 w-size6 w-full-sm" id="totalPrice" name="totalPrice" type="text" value="0"
                           readonly>
                    <span class="w-size6"> сум</span>
                </div>

                <div class="size15 trans-0-4">
                    <!-- Button -->
                    <button class="flex-c-m sizefull bg1 bo-rad-23 hov1 s-text1 trans-0-4">
                        Оформить заказ
                    </button>
                </div>
            </div>

            {!! Form::close() !!}
        </div>
    </section>

    <!-- Back to top -->
    <div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
    </div>
@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/animsition/js/animsition.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/bootstrap/js/popper.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('js/main.js') }}"></script>

    <script type="text/javascript">
        /*[ +/- num product ] =====================================*/
        $('.btn-num-product-down').on('click', function (e) {
            e.preventDefault();
            var numProduct = Number($(this).next().val());
            var productId = Number($(this).next().next().val());

            if (numProduct > 0) {
                var result = numProduct - 5;
                if (result < 0)
                    result = 0;
                $(this).next().val(result);
                qtyChange(productId, result);
            }
        });

        $('.btn-num-product-up').on('click', function (e) {
            e.preventDefault();
            var numProduct = Number($(this).prev().prev().val());
            var productId = Number($(this).prev().val());
            var result = numProduct + 5;
            var quantity = $('#quantity_' + productId).text();

            if (result < quantity || result == quantity)
                $(this).prev().prev().val(result);
            else {
                result = numProduct;
                $(this).prev().prev().val(result);
            }

            qtyChange(productId, result);
        });

        function isNumber(evt) {
            var iKeyCode = (evt.which) ? evt.which : evt.keyCode
            if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57))
                return false;

            return true;
        }

        function qtyChange(id, val) {
            var productId = Number($('#productQuantity_' + id).val());
            var quantity = $('#quantity_' + id).text();

            if (val < quantity || val == quantity) {
                var price = $('#price_' + id).text();
                var numb = price.match(/\d/g);
                numb = numb.join("");
                var result = val * numb;
            } else {
                var result = 0;
                $('#productQuantity_' + id).val(result);
            }
            $('#total_' + id).text(result);
            calculate();
        }

        function calculate() {
            var divs = document.getElementsByClassName("prices");
            var totalCartPrice = 0;

            for (var i = 0; i < divs.length; i += 1)
                totalCartPrice += Number(divs[i].innerHTML);

            $('#totalPrice').val(totalCartPrice);
        }
    </script>
@endsection
