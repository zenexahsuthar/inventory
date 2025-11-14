<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HR Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-50 font-sans">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="w-[250px] bg-white shadow-md fixed h-full left-0 top-0">
      <div class="w-full rounded-b-xl bg-gradient-to-r from-blue-800 to-indigo-900">
      <h1 class="text-xl font-bold text-center py-4 text-white">HRDashboard</h1>
      <div class="w-full text-center py-2">
        <img class="mx-auto w-12 h-12 rounded-full" src="{{asset('assets/img/user.jpg')}}" alt="">
        <span class="text-white py-3 text-sm font-semibold">Harish Suthar</span>
        <div class="w-full py-2 flex">
          <a href="#" class="ml-auto mr-1 p-2 bg-white w-8 rounded-mf shadow-md h-8">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 text-gray-700">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
          </a>
          <a href="{{route('logout')}}" class="mr-auto ml-1 p-2 bg-white w-8 rounded-mf shadow-md h-8">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 text-gray-700">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
          </a>
        </div>
       </div>
    </div>
    <nav class="space-y-2 p-2">
      <a href="{{route('dashboard')}}" class="flex items-center px-4 py-2 @if($title=='dashboard')  bg-gradient-to-r from-blue-800 to-indigo-900 text-white @endif font-semibold rounded-lf">Dashboard</a>
      <a href="{{ route('desk')}}" class="flex items-center px-4 py-2 @if($title=='desk')  bg-gradient-to-r from-blue-800 to-indigo-900 text-white @endif font-semibold rounded-lf">Attendances</a>
      <a href="{{ route('asset')}}" class="flex items-center px-4 py-2 @if($title=='asset')  bg-gradient-to-r from-blue-800 to-indigo-900 text-white @endif font-semibold rounded-lf">Leave</a>
      
      <!-- <a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-lf">Payroll</a>
      <a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-lf">Performance</a>
      <a href="#" class="block px-4 py-2 hover:bg-gray-100 rounded-lf">Recruitment</a> -->
    </nav>
  </aside>
  <!-- Main Content -->
  <main class="flex-1 bg-white shadow-md fixed overflow-scroll h-full right-0 top-0" style="width:calc(100% - 250px);">
    <div class="flex items-center sticky top-0 justify-between px-6 py-4 bg-white">
      <div class="w-full">
        <h2 class="text-xl font-thin  text-gray-800">Welcome to <b class=" font-semibold">Harish Suthar</b></h2>
        
      </div>
    </div>
    <!-- Content -->
    <div class="w-full ">
      @yield('content')
    </div>
  </main>
</div>
  
<!-- Slide Form -->

<script>
  feather.replace();

  const form = document.getElementById("employeeForm");
  const openFormBtn = document.getElementById("openFormBtn");
  const closeFormBtn = document.getElementById("closeFormBtn");
  const cancelBtn = document.getElementById("cancelBtn");

  // Open and Close Form
  openFormBtn.onclick = () => form.classList.remove("translate-x-full");
  closeFormBtn.onclick = () => form.classList.add("translate-x-full");
  cancelBtn.onclick = () => form.classList.add("translate-x-full");

  // Add Employee
  document.getElementById("addEmployeeForm").addEventListener("submit", function (e) {
    e.preventDefault();

    let name = document.getElementById("empName").value;
    let email = document.getElementById("empEmail").value;
    let job = document.getElementById("empJob").value;
    let dept = document.getElementById("empDept").value;
    let office = document.getElementById("empOffice").value;
    let joinDate = document.getElementById("empJoinDate").value;
    let status = document.getElementById("empStatus").value;

    let table = document.getElementById("employeeTable");
    let row = document.createElement("tr");
    row.setAttribute("data-status", status);

    row.innerHTML = `
      <td class="px-4 py-3 font-medium">${name}</td>
      <td class="px-4 py-3">${email}</td>
      <td class="px-4 py-3">${job}</td>
      <td class="px-4 py-3">${dept}</td>
      <td class="px-4 py-3">${office}</td>
      <td class="px-4 py-3">${joinDate}</td>
      <td class="px-4 py-3">
        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-600">${status}</span>
      </td>
      <td class="px-4 py-3 flex space-x-2">
        <button class="p-2 rounded-full bg-red-100 deleteRowBtn">
          <i data-feather="x" class="text-red-600 w-4 h-4"></i>
        </button>
      </td>
    `;

    // Delete Row
    row.querySelector(".deleteRowBtn").addEventListener("click", () => {
      row.remove();
    });

    table.appendChild(row);

    feather.replace();
    this.reset();
    form.classList.add("translate-x-full");
  });

  // Status Filter
  document.getElementById("statusFilter").addEventListener("change", function () {
    let selected = this.value;
    let rows = document.querySelectorAll("#employeeTable tr");

    rows.forEach(row => {
      let status = row.getAttribute("data-status");
      row.style.display = (selected === "All" || status === selected) ? "" : "none";
    });
  });
</script>
</body>
</html>