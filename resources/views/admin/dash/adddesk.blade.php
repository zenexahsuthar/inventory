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
      <h2>Add Desk</h2>
      <form action="{{route('add_desk')}}" method="post">
        @csrf
          <div class="form-group">
            <label for="department">Select Department</label>
            <select name="department" id="department">
              <option value="">-- Select Department --</option>
               <option value="DEV">DEV</option>
               <option value="IT">IT</option>
              <option value="HR">HR</option>
              <option value="OPR">OPERATION</option>
              <option value="ACC">ACCOUNT</option>
              <option value="SALES">SALES</option>
              <option value="ADM">ADMIN</option>
              <option value="MIS">MIS</option>
              <option value="QA">QA</option>
              <option value="SERVER">SERVER</option>
              <option value="SWITCH">SWITCH</option>
              <option value="FW">FIREWALL</option>
              <option value="DIR">DIRECTOR</option>
              <option value="CS">CUSTOMER SUCCESS</option>
            </select>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="start">Desk Start Point</label>
              <input type="number" min="1" name="start_range" id="start" placeholder="Enter start point">
            </div>
            <div class="form-group">
              <label for="end">Desk End Point</label>
              <input type="number" max="1000" name="end_range" id="end" placeholder="Enter end point">
            </div>
          </div>
          <button class="btn" type="submit">Generate Desk</button>
      </form>
  </div>
  @endsection("content")