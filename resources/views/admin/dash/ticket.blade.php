@extends('admin.dash.layout')
@section("content")


<body class="bg-gray-100 text-sm">

  <div class="max-w-7xl mx-auto p-6">

   
    <div class="mb-6">
     
      <h1 class="text-2xl font-semibold mt-2">REQ-1: Manage Ticket</h1>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

      <div class="lg:col-span-2 space-y-6">

        <div>
          <h2 class="font-medium text-gray-700 mb-2">Description :</h2>
          <textarea class="w-full border rounded border-black-600 p-2" rows="1" placeholder="..."></textarea>
        </div>

        

       <div>
          <details open>
            <summary class="cursor-pointer font-bold text-lg text-gray-700">Activity</summary>
            <div class="mt-2">
              <div class="flex space-x-4 border-b pb-2 text-sm text-gray-600">
                <button class=" font-semibold mr-4">All</button>
                <button class=" font-semibold mr-4">History</button>
                <button class=" font-semibold">comment</button>
              </div>
             
              <div class="mt-4 flex items-start space-x-2">  
                
                <textarea class="w-full border rounded border-black-600 p-2" rows="3" placeholder="Add a comment..."></textarea>
              </div>
             
            </div>
          </details>
        </div>
      </div>

 <!---- Right Sidebar ---->
  <aside class="w-full max-w-sm bg-white border-l border-gray-200 p-4 space-y-4 sticky top-0 h-screen overflow-y-auto shadow">

  

<!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
 <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
<el-dropdown class="inline-block">
  <button class="inline-flex w-full justify-center gap-x-1.5 rounded-mf text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lf text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-sky-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
    Status
    <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="-mr-1 size-4  text-white font-semibold">
      <path d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
    </svg>
  </button>
   <select id="settings-timezone" name="countries" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lf focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option>Admin</option>
                            <option>Development</option>
                            <option>Operation</option>
                            <option>It</option>
                        </select>

  <!--<el-menu anchor="top end" popover class="w-56 origin-top-right divide-y divide-white/10 rounded-mf bg-white outline-1 -outline-offset-1 outline-gray-700 transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-100 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
    <div class="py-1">
      <a href="#" class="block px-4 py-2 text-sm font-semibold text-black focus:bg-gray-400 focus:text-gray-800 focus:outline-hidden outline-gray-700">process</a>
     
    </div>
    <div class="py-1">
      <a href="#" class="block px-4 py-2 text-sm text-black focus:bg-gray-400 focus:text-gray-800 focus:outline-hidden outline-gray-700">pending</a>
    </div>
    <div class="py-1">
      <a href="#" class="block px-4 py-2 text-sm text-black focus:bg-white/5 focus:text-gray-800 focus:outline-hidden outline-gray-700">completed</a>
      
    </div>
  </el-menu>
</el-dropdown>---->
    <!--rt
    <div class="flex items-center justify-between">
      <button class="flex items-center bg-blue-400 text-blue-700 text-lg font-semibold px-2 py-1 rounded">
        Status
      </button>
     </div> ------>

   
    <div class="bg-white border rounded shadow-sm p-4 space-y-3">
      <h2 class="font-bold  text-xl text-gray-700">Details</h2>

      <div class="text-base mb-4 space-y-2">
        <div class="mb-4">
          <strong class="font-medium text-base">Assignee :</strong>
          
        </div>

        <div><strong class="font-medium text-base ">Due-Date :</strong></div>

        <div>
         <strong class="font-medium text-base ">Departmante :</strong>
        </div>

         <div>
         <strong class="font-medium text-base ">Desk_name :</strong>
        </div>

         <div>
         <strong class="font-medium text-base ">Assest_name :</strong>
        </div>

        <div>
          <strong class="font-medium text-base ">Issue_type :</strong>
        </div>

        <div><strong class="font-medium text-base ">Create-by :</strong></div>
        <div><strong class="font-medium text-base ">Reporter :</strong></div>

        

       
      </div>
    </div>
</aside>     
</body>     


    


@endsection("content")