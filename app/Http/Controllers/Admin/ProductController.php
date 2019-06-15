<?php

namespace App\Http\Controllers\Admin;

use App\Model\Category;
use App\Model\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id')->get();
        return view('admin.product.index', compact('products'));
    }

    public function create(){
        $categories = Category::get();
        $categoriesArray = [];
        foreach($categories as $item) {
            $categoriesArray[$item->id] = $item->name;
        }
        return view('admin.product.create', compact('categoriesArray'));
    }

    public function store(Request $request)
    {
        $this->validate($request, Product::$rules);
        //create the category role
        $product = new Product();
        $product->title = $request->input('title');
        $product->category_id = $request->input('category_id');
        $product->price = $request->input('price');
        $product->quantity = 0;
        $product->order = 0;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function show($id){return redirect()->route('products.index');}

    public function edit($id)
    {
        $product = Product::find($id);

        $categories = Category::get();
        $categoriesArray = [];
        foreach($categories as $item) {
            $categoriesArray[$item->id] = $item->name;
        }

        return view('admin.product.edit',compact('product', 'categoriesArray'));
    }

    public function updateQuantity(Request $request)
    {
        $product = Product::find($request->id);
        $product->quantity = (int) filter_var($request->quantity, FILTER_SANITIZE_NUMBER_INT);
        $product->save();
        echo "Quantity successfully updated";
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, Product::$rules);

        //Find the category and update its details
        $product = Product::find($id);
        $product->title = $request->input('title');
        $product->category_id = $request->input('category_id');
        $product->price = $request->input('price');
        $product->save();
        return redirect()->route('products.index')->with('success','Product updated successfully');
    }

    public function destroy($id)
    {
        Product::destroy($id);

        return redirect()->route('products.index')->with('success','Product deleted successfully');
    }
}
