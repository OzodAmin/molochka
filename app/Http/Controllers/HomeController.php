<?php

namespace App\Http\Controllers;

use App\Model\Category;
use App\Model\Order;
use App\Model\OrderProduct;
use App\Model\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $order = Order::where('user_id', auth()->id())->whereDate('created_at', '=', Carbon::today()->addDay(1)->toDateString())->count();
        if ($order > 0) {
            $order = Order::where('user_id', auth()->id())->whereDate('created_at', '=', Carbon::today()->addDay(1)->toDateString())->firstOrFail();

            return view('orderView', compact('order'));
        }

        $beginTime = Carbon::parse(Config::get('custom.systemBegin'));
        $endTime = Carbon::parse(Config::get('custom.systemEnd'));

        if ($beginTime->gt(Carbon::now())) {
            return view('timer', compact('beginTime'));
        } else if ($endTime->lt(Carbon::now())) {
            $beginTime->addDay(1);
            return view('timer', compact('beginTime'));
        } else {
            $categories = Category::get();
            $products = Product::orderBy('id')->get();
            return view('home', compact('products', 'categories'));
        }
    }


    public function category($slug)
    {
        $categories = Category::get();

        $products = Product::whereHas('category', function ($query) use ($slug) {
            $query->where('slug', 'like', '%' . $slug . '%');
        })->get();

        return view('home', compact('products', 'categories'));
    }

    public function order(Request $request)
    {
        $totalPrice = 0;
        $errors = array();
        $ordersProducts = array();
        $errorProductIds = array();
        if (isset($request['quantity'])) {
            foreach ($request['quantity'] as $productIdKey => $quantity) {
                if ($request['quantity'][$productIdKey] > 0 && !empty($request['quantity'][$productIdKey])) {
                    $product = Product::find($productIdKey);

                    if ($product->quantity < $quantity) {
                        $errors[] = 'Товар "' . $product->title . '" меньше требуемого.';
                        $errorProductIds[] = $product->id;
                    } else {
                        $orderProduct = array();
                        $orderProduct['product_id'] = $productIdKey;
                        $orderProduct['quantity'] = $quantity;
                        $ordersProducts[] = $orderProduct;
                        $totalPrice += $product->price * $quantity;
                    }

                }
            }
        } else
            $errors[] = 'Ошибка при оформлении заказа.';

        if (count($errors) > 0) {
            $errors[] = 'Ошибка при оформлении заказа.';
            return Redirect::back()->withErrors($errors)->withInput()->with(compact('errorProductIds', $errorProductIds));
        } else {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $totalPrice,
                'status' => Order::NEW_ORDER,
            ]);

            foreach ($ordersProducts as $value) {
                $productId = $value['product_id'];
                $quantity = $value['quantity'];

                $product = Product::find($productId);
                $product->quantity = $product->quantity - $quantity;
                $product->save();

                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);

            }
        }

        return redirect()->route('home')->with('success', 'Заказ принят.');
    }
}
