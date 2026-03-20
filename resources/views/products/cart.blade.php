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
<h2 class="w3-center">My Cart</h2>

<div class="w3-container">

@if(session('cart') && count(session('cart')) > 0)

<table class="w3-table-all w3-margin-top">
    <tr>
        <th></th>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

    @php $grandTotal = 0; @endphp

    @foreach($cart as $id => $item)

    @php
        $total = $item['product_price'] * $item['quantity'];
        $grandTotal += $total;
    @endphp

    <tr>
        <td>
    <img src="{{ asset('images/' . $item['product_image']) }}" width="80">
</td>
        <td>{{ $item['product_name'] }}</td>
        <td>₹ {{ $item['product_price'] }}</td>
        <td>{{ $item['quantity'] }}</td>
        <td>₹ {{ $total }}</td>
    </tr>

    @endforeach

    <tr>
        <td colspan="3"><b>Grand Total</b></td>
        <td><b>Total ₹ {{ $grandTotal }}</b></td> - <td><a href="{{route('order-form')}}"><button class="btn btn-primary">Confirm Order</button></a></td>
    </tr>
</table>

@else
    <h4 class="w3-center w3-margin-top">Cart is empty</h4>
@endif

</div>