@extends('admin.dash.layout')
@section("content")
 <div class="form-container">
      <h2>Add Desk</h2>
      
      <div class="form-group">
        <label for="department">Select Department</label>
        <select id="department">
          <option value="">-- Select Department --</option>
          <option value="it">IT</option>
          <option value="hr">HR</option>
          <option value="account">Account</option>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="start">Desk Start Point</label>
          <input type="text" id="start" placeholder="Enter start point">
        </div>
        <div class="form-group">
          <label for="end">Desk End Point</label>
          <input type="text" id="end" placeholder="Enter end point">
        </div>
      </div>

      <button class="btn">Generate Desk</button>
    </div>
@endsection("content")