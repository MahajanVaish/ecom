<div class="w3-container w3-padding-32" id="projects">
  <h3 class="w3-border-bottom w3-border-light-grey w3-padding-16">Projects</h3>
</div>

<div class="w3-row-padding">
  @foreach ($products as $product)
    
    <div class="w3-col l3 m6 s12 w3-margin-bottom">
      
      <div class="w3-card">
        
        <!-- Image -->
        <img src="{{ asset('images/' . $product->product_image) }}" 
             alt="product" 
             style="width:100%; height:400px; object-fit:cover;">

        <!-- Content -->
        <div class="w3-container">  
          <h5>{{ $product->product_name }}</h5>
          <p>{{ $product->product_description }}</p>
          <b>₹ {{ $product->product_price }}</b>
          <div>
<a href="{{ route('add-to-cart', $product->id) }}" 
   class="w3-button w3-block w3-black w3-margin-top">
   Add To Cart
</a>          </div>
        </div>

      </div>

    </div>

  @endforeach
</div>