@extends('theme.defalut')
@section('content')

<style>
    label.error {
        color: #dc3545;
        font-size: 14px;
    }
</style>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
  @session('status')
                <div class="alert alert-success" role="alert"> 
                    {{ $value }}
                </div>
            @endsession
                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong>There were some problems in your input. <br><br>
                </div>
                <ul>
                    @foreach ($errors->all() as $error )
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
                @else

                @endif
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Add Products</h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('add-products') }}" method="POST" id="regform" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" name="product_name" type="text"
                                                        placeholder="Enter your Product name" />
                                                    <label for="inputFirstName">Product Name </label>
                                                </div>


                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input class="form-control" name="product_price" type="text"
                                                        placeholder="Enter your Product Price" />
                                                    <label for="inputLastName">Product Price</label>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input type="file" class="form-control" name="product_image">
                                            {{-- <input class="form-control  @error('email') is-invalid @enderror"
                                                id="inputEmail" name="product_image" type="email"
                                                placeholder="name@example.com" /> --}}
                                            {{-- <label for="inputEmail">Email address</label> --}}


                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control"
                                                        name="product_description" id="inputPassword" type="text"
                                                        placeholder="Product Description" />
                                                    <label for="inputPassword">Product Description</label>


                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input
                                                        class="form-control "
                                                        name="size" id="inputPasswordConfirm" type="text"
                                                        placeholder="Size" />
                                                    <label for="inputPasswordConfirm">Size</label>


                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 mb-0">
                                            <button class="btn btn-primary" type="submit">Add Product</button>
                                        </div>
                                    </form>
                                </div>  

                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="theme/js/scripts.js"></script>

    <script type="text/javascript">
        $(document).ready(function(){
            $(#regform).validate({
                rules:{
                    product_name: {
                           required: true,
                        maxlength: 60
                    }
                },
                product_price: {
              required: true,

                },
                product_image : {
                   required: true,

                },
                product_description: {
                       required: true,
                        maxlength: 60
                },
                size: {
                        required: true,
                        maxlength: 60
                },
                messages:{
                    product_name :{
                          required: "Name field is required",
                        maxlength: "Name field cannot be more than 20 characters"
                    },
                    product_price:{
                            required: "Price field is required",
                        maxlength: "Price field cannot be more than 20 characters"
                    },
                    product_description:{
                          required: "Description field is required",
                        maxlength: "Description field cannot be more than 20 characters"
                    },
                    product_image:{
                          required: "Description field is required",
                        maxlength: "product_image field cannot be more than 20 characters"

                    },
                    size:{
                                 required: "size field is required",
                        maxlength: "size field cannot be more than 20 characters"
                    }
                }
            });
        });

    </script>
</body>
@endsection