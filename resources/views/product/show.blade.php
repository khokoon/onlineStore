@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<div class="card mb-3">
    <div class="row gap-0">
        <div class="col-md-4">
            <img src="{{ asset('/storage/'.$viewData["product"]->getImage()) }}" alt="" class="img-fluid rounded-start">
        </div>

        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">
                    {{ $viewData["product"]->getName() }} (${{ $viewData["product"]->getPrice() }})
                </h5>
                <p class="card-text">{{ $viewData["product"]->getDescription() }}</p>
                <!--<p class="card-text"><small class="text-muted">Add to Cart</small></p>-->
                
            <!-- This form will allow the user to add the product to the cart by specifying the quantity and submitting the form. The form will send a POST request to the route 'cart.add' with the product ID and quantity as parameters. -->
                <p class="cart-text">
                    <form action="{{ route('cart.add',['id'=>$viewData["product"]->getId()]) }}" method="POST">
                        <div class="row">
                            @csrf
                            <div class="col-auto">
                                <div class="input-group col-auto">
                                    <div class="input-group-text">Quantity:</div>
                                    <input type="number" min="1" max="10" class="form-control quantity-input" name="quantity" value="1">
                                </div>
                            </div>
                            <div class="col-auto">
                                <button class="btn bg-primary text-white" type="submit">Add to Cart</button>
                            </div>
                        </div>
                    </form>
                </p>
            </div>
        </div>
    </div>
</div>
    
@endsection