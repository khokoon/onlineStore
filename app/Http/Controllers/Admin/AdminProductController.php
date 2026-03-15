<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    //
    public function index()
    {
        $viewData =[];
        $viewData['title'] = 'Admin Page - Products - Online Store';
        $viewData['products']= Product::all();

        return view('admin.product.index')->with('viewData', $viewData);
        
    }


    public function store(Request $request)
    {
        product::validate($request);
        
//product creation

        $newProduct = new Product();
        $newProduct-> setName($request->input('name'));
        $newProduct-> setDescription($request->input('description'));
        $newProduct-> setPrice($request->input('price'));
        $newProduct-> setImage('game.png');
        $newProduct-> save();

//image upload
//check if the request has an image file
//if it does, we will save it in the public disk with the name of the product id and the extension of the file
//then we will update the product with the name of the image
//if the request does not have an image file, we will keep the default image

        if($request->hasFile('image')){
            $imageName = $newProduct->getId().".".$request->file('image')->extension();
            Storage::disk('public')->put(
                $imageName,
                file_get_contents($request->file('image')->getRealPath())
            );

            $newProduct->setImage($imageName);
            $newProduct->save();
            
        }

        return back();
    }

    //delete function for products
    //we will use the destroy method of the Product model to delete the product with the given id
    public function delete($id)
    {
        Product::destroy($id);
        return back();
    }


    //Edit function for products

    public function edit($id)
    {
        $viewData = [];
        $viewData['title'] = 'Admin Page - Edit Product - Online Store';
        $viewData['product'] = Product::findOrFail($id);

        return view('admin.product.edit')->with('viewData', $viewData);
    }

    public function update(Request $request, $id)
    {
        Product::validate($request);
        
        $product = Product::findOrFail($id);
        $product->setName($request->input('name'));
        $product->setDescription($request->input('description'));
        $product->setPrice($request->input('price'));


        if($request->hasFile('image')){
            $imageName = $product->getId(). "." . $request->file('image')->extension();
            Storage::disk('public')->put(
                $imageName,
                file_get_contents($request->file('image')->getRealPath())
            );
            $product->setImage($imageName);
        }

        $product->save();

        return redirect()->route('admin.product.index');
    }
}
