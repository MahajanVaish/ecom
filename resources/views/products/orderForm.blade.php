<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Form</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }
        form {
            width: 400px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        fieldset {
            border: 1px solid black;
            padding: 10px;
            margin: 0;
        }
        legend {
            font-weight: bold;
            margin-bottom: 10px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        input[type="date"] {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .gender-group {
            margin-bottom: 10px;
        }
        .gender-group label {
            display: inline-block;
            margin-left: 10px;
        }
        input[type="radio"] {
            margin-left: 10px;
            vertical-align: middle;
        }
        input[type="submit"] {
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
          label.error {
            color: #dc3545;
            font-size: 14px;
        }
    </style>
</head>
<body>
      @session('success')
                <div class="alert alert-success" role="alert"> 
                    {{ $value }}
                </div>
            @endsession
        
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
  <form action="{{route('storeForm')}}" method="POST" enctype="multipart/form-data" id="orderForm">
    @csrf

    <fieldset>
        <legend>Order Details</legend>

        <!-- Name -->
        <label>Name:</label>
        <input type="text" name="name" >

        <!-- Email -->
        <label>Email:</label>
        <input type="email" name="email" >

        <!-- Phone -->
        <label>Phone:</label>
        <input type="text" name="phone" >

        <!-- Address -->
        <label>Address:</label>
        <textarea name="address" ></textarea>

        <!-- Country -->
        <label>Country:</label>
        <select name="country_id" id="country-dropdown">
            <option value="">Select Country</option>
            @foreach($data as $country)
                <option value="{{ $country->id }}">{{ $country->name }}</option>
            @endforeach
        </select>

        <!-- State -->
        <label>State:</label>
        <select name="state_id" id="state-dropdown">
            <option value="">Select State</option>
        </select>

        <!-- City -->
        <label>City:</label>
        <select name="city_id" id="city-dropdown">
            <option value="">Select City</option>
        </select>

        <!-- Gender -->
        <label>Gender:</label>
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="female"> Female
        <input type="radio" name="gender" value="other"> Other

        <!-- Hobbies -->
        <label>Hobbies:</label>
        <input type="checkbox" name="hobbies[]" value="reading"> Reading
        <input type="checkbox" name="hobbies[]" value="music"> Music
        <input type="checkbox" name="hobbies[]" value="sports"> Sports

        <br><br>

        <button type="submit">Place Order</button>
    </fieldset>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){
        $("#orderForm").validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 60,
                    },
                    email: {
                        required: true,
                        email: true,
                        maxlength: 50
                    },
                    phone: {
                        required: true,
                        minlength: 10
                    },
                    address: {
                        required: true,
                        minlength: 5
                    },
                    country_id: {
                        required: true
                    },
                    state_id: {
                        required: true
                    },
                    city_id: {
                        required: true
                    },
                    gender: {
                        required: true
                    },
                    'hobbies[]': {
                        required: true,
                        minlength: 1
                    }
                },
                messages: {
                    name: {
                        required: "Name field is required",
                        maxlength: "Name field cannot be more than 20 characters"
                    },
                    email: {
                        required: "Email field is r equired",
                        email: "Email field must be a valid email address",
                        maxlength: "Email field cannot be more than 50 characters",
                    },
                    phone: {
                        required: "Phone field is required",
                        minlength: "Phone field must be at least 10 characters"
                    },
                    address: {
                        required:  "Address field is required",
                    },
                        country_id: {
                            required: "Country field is required"
                        },
                    state_id: {
                        required: "State field is required" 
                    },
                    city_id: {
                        required: "City field is required"
                    },
                    gender: {
                        required: "Gender field is required"
                    },
                    'hobbies[]': {
                        required: "Hobbies field is required",
                        minlength: "Please select at least 1 hobbies"
                    }

                }
            });
    });

      $(document).ready(function () {
            $('#country-dropdown').on('change', function () {
                var idCountry = this.value;
                $("#state-dropdown").html('');
                $.ajax({
                    url: "{{url('fetch-states')}}",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $('#state-dropdown').html('<option value="">-- Select State --</option>');
                        $.each(result.states, function (key, value) {
                            $("#state-dropdown").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                        $('#city-dropdown').html('<option value="">-- Select City --</option>');
                    }
                });
            });

            $('#state-dropdown').on('change', function () {
                var idState = this.value;
                $("#city-dropdown").html('');
                $.ajax({
                    url: "{{url('fetch-cities')}}",
                    type: "POST",
                    data: {
                        state_id: idState,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#city-dropdown').html('<option value="">-- Select City --</option>');
                        $.each(res.cities, function (key, value) {
                            $("#city-dropdown").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });

        });
</script>
      

</body>
</html>