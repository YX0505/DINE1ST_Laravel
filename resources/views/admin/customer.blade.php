@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Manage Customer</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Customer List</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form id="filterForm" class="grid grid-cols-3 md:grid-cols-3 gap-4">
            <div>
               <label for="register_date" class="block text-sm font-medium text-gray-700">Registration Date</label>
               <input type="date" name="register_date" id="register_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
               <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
               <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="">All</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="terminated">Terminated</option>
               </select>
            </div>
            <div>
               <label for="last_login" class="block text-sm font-medium text-gray-700">Last Login</label>
               <input type="date" name="last_login" id="last_login" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
               <label for="order" class="block text-sm font-medium text-gray-700">Order By (Alphabetical)</label>
               <select name="order" id="order" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="customerID">customerID</option>
                  <option value="username">Username</option>
                  <option value="email">Email</option>
               </select>
            </div>
            <div class="flex items-center w-10 space-x-2 mx-2">
               <span>Show</span>
               <select class="p-2 rounded border border-gray-300">
                  <option>5</option>
                  <option>10</option>
                  <option>15</option>
                  <option>20</option>
                  <option>All</option>
               </select>
               <span>Results</span>
            </div>
            <div class="flex justify-end space-x-2">
               <button type="button" onclick="applyFilters()" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                  Apply Filters
               </button>
               <button type="button" onclick="resetFilters()" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                  Reset
               </button>
            </div>
         </form>
      </div>

      <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
         <form class="flex flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0 mb-4 justify-end" method="GET" action="{{route('searchCustomer')}}">
            <input type="text" id="keyword-input" name="query" placeholder="Search" class="w-full md:w-1/3 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
         </form>

         @if(session('editSuccess'))
            <div class="alert alert-success">
                  {{ session('editSuccess') }}
            </div>
         @endif

         @if(session('deleteSuccess'))
            <div class="alert alert-success">
                  {{ session('deleteSuccess') }}
            </div>
         @endif
         
         <table class="min-w-full divide-y divide-gray-200l">
            <thead class="bg-indigo-100">
               <tr>
                  <th class="border px-2 py-2 text-left">Customer ID</th>
                  <th class="border px-2 py-2 text-left">Name</th>
                  <th class="border px-2 py-2 text-left">Username</th>
                  <th class="border px-2 py-2 text-left">Phone Number</th>
                  <th class="border px-2 py-2 text-left">Email</th>
                  <th class="border px-2 py-2 text-left">Registered On</th>
                  <th class="border px-2 py-2 text-left">Action</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($customers as $customer)
               <tr>
                  <td class="border px-2 py-2 text-left">CUST {{ $customer->id }}</td>
                  <td class="border px-2 py-2 text-left">{{ $customer->name }}</td>
                  <td class="border px-2 py-2 text-left">{{ $customer->username }}</td>
                  <td class="border px-2 py-2 text-left">{{ $customer->phone }}</td>
                  <td class="border px-2 py-2 text-left">{{ $customer->email }}</td>
                  <td class="border px-2 py-2 text-left">{{ $customer->created_at }}</td>
                  <td class="border px-2 py-2">
                     <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded"><a href="{{route('editCustomerInfo', ['id'=>$customer->id])}}"><i class="fa fa-edit"></i></a></button>
                     <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded"><a href="{{route('deleteCustomer', ['id'=>$customer->id])}}" onClick ="return confirm('Are you sure to delete this customer?')"><i class="fa fa-trash"></i></a></button>
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
         
         <div class="rounded-lg p-4 mt-8 flex justify-between items-center">
            <div class="text-gray-600">Showing 1 to 3 of 50 entries</div>
            <div class="flex space-x-2">
                  <button class="bg-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-400">Previous</button>
                  <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">1</button>
                  <button class="bg-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-400">2</button>
                  <button class="bg-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-400">3</button>
                  <button class="bg-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-400">Next</button>
            </div>
         </div>

   </div>
</div>

@endsection