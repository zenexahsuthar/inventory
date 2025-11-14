@extends('admin.dash.layout')
@section("content")
 <div class="form-container">
    <style>
      .form-container {
      background-color: #fff;
      margin: 40px auto;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 80%;
      max-width: 900px;
    }

    .form-container h2 {
      margin-bottom: 25px;
      font-size: 22px;
    }
    .form-group {
      margin-bottom: 20px;
      flex: 1;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 16px;
      font-weight: 500;
    }

    input, select {
      width: 100%;
      padding: 14px;
      border: 1px solid #ccc;
      background-color: #f0f0f0;
      border-radius: 8px;
      font-size: 16px;
      transition: border 0.3s ease;
    }

    input:focus, select:focus {
      outline: none;
      border: 1px solid #2563eb;
      background-color: #fff;
    }

    .form-row {
      display: flex;
      gap: 25px;
    }

    .btn {
      background-color: #2563eb;
      color: #fff;
      border: none;
      padding: 14px 28px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #1e40af;
    }

    </style>
      <h2>Add Asset</h2>
      <div class="w-full">
         @if ($errors->any())
        <div>
            <ul class="text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
      </div>
      <form action="{{route('add_asset')}}" method="post">
        @csrf
          <div class="form-row">
            <div class="form-group">
              <label for="department">Select Category <span class="text-red-600">*</span></label>
              <select name="type" onchange="sort_type()" required id="category">
                <option value>Select Category</option>
                @foreach($category as $asset)
                @if($asset->is_root==1)
                  <option value="{{$asset->id}}">{{$asset->name}}</option>
                @endif
                @endforeach()
              </select>
            </div>
             <div class="form-group">
              <label for="department">Select Asset Type <span class="text-red-600">*</span></label>
              <select name="type" required id="types">
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
                <label for="department">Select Maker<span class="text-red-600">*</span></label>
                <select name="brand" required id="department">
                  @foreach($brand as $brd)
                    <option value="{{$brd->id}}">{{$brd->name}}</option>
                  @endforeach()
                </select>
            </div>
             <div class="form-group">
              <label for="start">Number of Assets <span class="text-red-600">*</span></label>
              <input type="number" required min="1" name="number_of_asset" id="start" placeholder="Enter number of Assets">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
                <label for="ownership">Ownership Type<span class="text-red-600">*</span></label>
                <select name="ownership" required id="ownership">
                    <option value="rental">Rental</option>
                    <option value="owned">Company Owned</option>
                </select>
            </div>
             <div class="form-group">
              <label for="start">Model <span class="text-red-600">*</span></label>
              <input type="number" required min="1" name="model" id="start" placeholder="Enter model of Assets">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="department">Warranty <span class="text-red-600">*</span></label>
              <select name="warranty" required id="department">
                  <option value="0">No</option>
                  <option value="1">Yes</option>
              </select>
            </div>
            <div class="form-group">
              <label for="department">Warranty Expire Date</label>
              <input name="warranty_expire" type="date">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
                <label for="serial">Serial Number</label>
                <input type="text" name="serial_no" id="serial" placeholder="Enter Serial Number">
            </div>
            <div class="form-group">
              <label for="invoice">Refrence / Invoice Number</label>
              <input type="text" name="ref_no" id="invoice" placeholder="Enter Refrence Number">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="date">Date of Purchase</label>
              <input type="date" name="purchase_date" id="date" placeholder="Enter Date of Purchase">
            </div>
            <div class="form-group">
              <label for="purchase_amt">Purchase Amount</label>
              <input type="text" name="purchase_amt" id="purchase_amt" placeholder="Enter Purchase Amount">
            </div>
          </div>
          <div class="form-row">
            <div class="from-group w-full">
              <label for="start">Remarks</label>
              <textarea rows="3" class="w-full p-2 border rounded-mf border-gray-300" name="remarks" placeholder="Remarks"></textarea>
            </div>
          </div>
          <button class="btn" type="submit">Create Assets</button>
      </form>
  </div>
  <script>
    var types = @json($type);
    function sort_type()
    {
      debugger;
      var category = document.getElementById("category").value;
      var brandSelect = document.getElementById("types");
      brandSelect.innerHTML = "";
        for(var i=0;i<types.length;i++)
        {
          if(types[i].root_id==parseInt(category))
          {
            var option = document.createElement("option");
            option.value = types[i].id;
            option.text = types[i].name;
            brandSelect.appendChild(option);
          }
        }
    }
  </script>
  @endsection("content")