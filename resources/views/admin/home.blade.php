@extends('layout.main')

@section('title', 'Home Page')

@section('content')

<div id="carouselExampleIndicators" class="carousel slide my-4">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/images/slider1.png" class="d-block w-100" alt="Slider 1">
    </div>
    <div class="carousel-item">
      <img src="assets/images/slider2.png" class="d-block w-100" alt="Slider 2">
    </div>
    <div class="carousel-item">
      <img src="assets/images/slider3.png" class="d-block w-100" alt="Slider 3">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<div class="my-5">
    <div class="container">
        
        <div class="d-flex">
            <div class="flex-grow-1"><h2>Top Deals</h2></div>
        </div>
        <div class="row theme-product">
            <div class="col-lg-3">
                <div class="card " >
                
                <a href="#"><img src="assets/images/products/1.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center "><a href="#" class="text-dark text-decoration-none">Campus Shoes</a></h6>
                    <h5 class="card-title text-center">Rs 499.00</h5>
                    
                </div>  
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/2.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple Watch</a></h6>
                    <h5 class="card-title text-center">Rs 1499.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/3.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Nike Cap</a></h6>
                    <h5 class="card-title text-center">Rs 799.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/4.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Wooden Chair</a></h6>
                    <h5 class="card-title text-center">Rs 1399.00</h5>
                    
                </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="my-5">
    <div class="container">
        
        <div class="d-flex">
            <div class="flex-grow-1"><h2>Best of Electronics</h2></div>
                   
            </div>
        <div class="row theme-product">
            <div class="col-lg-3">
                <div class="card " >
                
                <a href="#"><img src="assets/images/products/5.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center "><a href="#" class="text-dark text-decoration-none">Camera</a></h6>
                    <h5 class="card-title text-center">Rs 2499.00</h5>
                    
                </div>  
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/2.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple Watch</a></h6>
                    <h5 class="card-title text-center">Rs 1499.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/7.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">LED TV</a></h6>
                    <h5 class="card-title text-center">Rs 5999.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/8.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Washing Machine</a></h6>
                    <h5 class="card-title text-center">Rs 13999.00</h5>
                    
                </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="my-5">
    <div class="container">
        
        <div class="d-flex">
            <div class="flex-grow-1"><h2>Popular Categories</h2></div>
          
            </div>
        <div class="row theme-product">
            <div class="col-lg-3">
                <div class="card " >
                
                <a href="#"><img src="assets/images/products/9.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center "><a href="#" class="text-dark text-decoration-none">Hand Bag</a></h6>
                    <h5 class="card-title text-center">Rs 799.00</h5>
                    
                </div>  
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/2.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple Watch</a></h6>
                    <h5 class="card-title text-center">Rs 1499.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/10.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Laptop Bag</a></h6>
                    <h5 class="card-title text-center">Rs 599.00</h5>
                    
                </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card" >
                
                <a href="#"><img src="assets/images/products/8.jpg" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Washing Machine</a></h6>
                    <h5 class="card-title text-center">Rs 13999.00</h5>
                    
                </div>
                </div>  
            </div>
        </div>
    </div>
</div>

@endsection