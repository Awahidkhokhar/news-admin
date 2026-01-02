
@extends('layout.main')

@section('title', 'product Page')

@section('content')
<div class="container-fluid bg-light m-3 p-5">
    <h1 class="text-center text-secondary"><i class="fa-solid fa-layer-group"></i> Product Detail</h1>
</div>
<div class="my-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                          <img src="{{asset('assets/images/products/1.jpg')}}" class="rounded img-fluid">
             
            </div>
            <div class="col-lg-8">
                <h2>Women Shoes</h2>
                <h5> Rs 3000</h5>
                <div>
                   <div class="d-flex flex-row mb-3">
                      <div>
                         <span class="fa fa-star checked"></span>
                         <span class="fa fa-star checked"></span>
                         <span class="fa fa-star checked"></span>
                         <span class="fa fa-star checked"></span>
                         <span class="fa fa-star"></span>
                      </div>
                      <div class="p-1 mx-2">
                             <h6>(2 Customer Reviews)</h6>
                        </div>
                   </div>                    
                </div>
                                    <div>
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1"><h6>Quantity</h6></div>
                            <div class="p-1">
                                <span class="btn btn-secondary btn-sm rounded-start-pill"><i class="fa-solid fa-minus"></i></span>
                                <span class="mx-2">01</span>
                                <span class="btn btn-secondary btn-sm rounded-end-pill"><i class="fa-solid fa-plus"></i></span>
                            </div>
                            
                        </div>
                          <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>

                    <div>
                        <a class="btn theme-green-btn text-light rounded-pill me-1 px-3 py-2">Add to cart</a>
                        <a class="btn theme-orange-btn text-light rounded-pill px-3 py-2">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="my-4">
                <h2>Product Description</h2>
                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
                <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
            </div>
        </div>

    </div>

</div>

@endsection
