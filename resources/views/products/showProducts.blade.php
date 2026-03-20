@extends('theme.defalut')
@section('content')

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        DataTable Example
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Index</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Size</th>
                    <th>Actions</th>
                    
                </tr>
            </thead>
           
            <tbody>
                @foreach ($products as $product )
                    
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{$product->product_name}}</td>
                    <td>{{$product->product_price}}</td>
                    <td><img src="/images/{{$product->product_image}}" width="100" height="100" alt=""> </td>
                    <td>{{$product->product_description}}</td>
                    <td>{{$product->size}}</td>
                   <td>
                       
                       <form action="{{ route('delete-product', $product->id) }}" method="POST">
<a href="{{ route('toggle-status', $product->id) }}" 
   class="btn btn-sm {{ $product->status ? 'btn-success' : 'btn-secondary' }}">
   {{ $product->status ? 'Active' : 'Inactive' }}
</a>                            <a class="btn btn-primary btn-sm" href="{{ route('edit-product',$product->id) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
             
                            @csrf
                            @method('DELETE')
                
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    </td>
                    
                </tr>
                @endforeach
              
            </tbody>
        </table>
    </div>
</div>
@endsection