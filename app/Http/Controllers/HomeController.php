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
        $order = new Order();
        $order->user_id = auth()->id();
        $order->total_price = $request['totalPrice'];
        $order->note = $request['note'];
        $order->status = Order::NEW_ORDER;
        $order->save();

        $errors = array();
        $ordersProducts = array();
        $errorProductIds = array();
        if (isset($request['quantity'])){
            foreach ($request['quantity'] as $productIdKey => $quantity) {
                if ($request['quantity'][$productIdKey] > 0) {
                    $product = Product::find($productIdKey);

                    if ($product->quantity >= $quantity) {
                        $orderProduct = array();
                        $orderProduct['order_id'] = $order->id;
                        $orderProduct['product_id'] = $productIdKey;
                        $orderProduct['quantity'] = $quantity;
                        $orderProduct['price'] = $product->price;
                        $ordersProducts[] = $orderProduct;
                    } else {
                        $errors[] = 'Товар "' . $product->title . '" меньше требуемого.';
                        $errorProductIds[] = $product->id;
                    }
                }
            }
        }else
            $errors[] = 'Ошибка при оформлении заказа.';


        if (count($errors) > 0) {
            $errors[] = 'Ошибка при оформлении заказа.';
            Order::destroy($order->id);
            return Redirect::back()->withErrors($errors)->withInput()->with(compact('errorProductIds', $errorProductIds));
        } else {
            if(count($ordersProducts) > 0){
                foreach ($ordersProducts as $value) {
                    $productId = $value['product_id'];
                    $quantity = $value['quantity'];
                    $price = $value['price'];

                    $product = Product::find($productId);

                    if ($product->quantity >= $quantity) {
                        $product->quantity = $product->quantity - $quantity;
                        $product->save();

                        $orderProduct = new OrderProduct();
                        $orderProduct->order_id = $value['order_id'];
                        $orderProduct->product_id = $productId;
                        $orderProduct->quantity = $quantity;
                        $orderProduct->price = $price;
                        $orderProduct->save();
                    } else {
                        Order::destroy($order->id);
                        return Redirect::back()->withErrors(['Ошибка при оформлении заказа.']);
                    }

                }
            }else{
                $errors[] = 'Ошибка при оформлении заказа';
                Order::destroy($order->id);
                return Redirect::back()->withErrors($errors)->withInput()->with(compact('errorProductIds', $errorProductIds));
            }
        }

        return redirect()->route('home')->with('success', 'Заказ принят.');
    }
}
