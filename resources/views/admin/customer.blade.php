@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Manage Customer</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Customer List</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form action="{{ route('searchCustomer') }}" method="POST">
            @csrf
            <div class="space-y-4">
               <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div class="relative">
                     <label for="name" class="block text-sm font-medium text-gray-700 mb-3">Search by Name</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="name" 
                              name="name" 
                              value="{{ old('name', request('name')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Name">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="username" class="block text-sm font-medium text-gray-700 mb-3">Search by Username</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="username" 
                              name="username" 
                              value="{{ old('username', request('username')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Username">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="phone" class="block text-sm font-medium text-gray-700 mb-3">Search by Phone Number</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="phone" 
                              name="phone" 
                              value="{{ old('phone', request('phone')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Phone Number">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="email" class="block text-sm font-medium text-gray-700 mb-3">Search by Email</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="email" 
                              name="email" 
                              value="{{ old('email', request('email')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Email">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="date_range" class="block text-sm font-medium text-gray-700 mb-3">Registered On</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fas fa-calendar" style="color:gray"></i>
                        </span>
                        <input type="text"
                              id="date_range"
                              name="datetime"
                              value="{{ old('datetime', request('datetime')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Select date range">
                     </div>
                  </div>
                  <div class="flex justify-end items-end space-x-4">
                     <button type="submit" class="h-12 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Search
                     </button>
                     <a href="{{ route('customer') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Clear Filters
                     </a>
                  </div>
               </div>
            </div>
         </form>
      </div>

      <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
         <div class="w-full h-auto mt-4 hidden lg:block">
            <div class="w-full text-center border-collapse border-y border-gray-100 bg-white">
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
                        <th class="border px-2 py-2">Customer ID</th>
                        <th class="border px-2 py-2">Name</th>
                        <th class="border px-2 py-2">Username</th>
                        <th class="border px-2 py-2">Phone Number</th>
                        <th class="border px-2 py-2">Email</th>
                        <th class="border px-2 py-2">Registered On</th>
                        <th class="border px-2 py-2">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @if (count($customers) == 0)
                        <tr>
                           <td colspan="7" class="border text-center py-4">No customers found</td>
                        </tr>
                     @endif
                     @foreach ($customers as $customer)
                     <tr>
                        <td class="border px-2 py-2">CUST {{ $customer->id }}</td>
                        <td class="border px-2 py-2">{{ $customer->name }}</td>
                        <td class="border px-2 py-2">{{ $customer->username }}</td>
                        <td class="border px-2 py-2">{{ $customer->phone }}</td>
                        <td class="border px-2 py-2">{{ $customer->email }}</td>
                        <td class="border px-2 py-2">{{ $customer->created_at }}</td>
                        <td class="border px-2 py-2">
                           <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded"><a href="{{route('editCustomerInfo', ['id'=>$customer->id])}}"><i class="fa fa-edit"></i></a></button>
                           <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded"><a href="{{route('deleteCustomer', ['id'=>$customer->id])}}" onClick ="return confirm('Are you sure to delete this customer?')"><i class="fa fa-trash"></i></a></button>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
         
         <div class="lg:hidden block mt-4">
            @if (count($customers) == 0)
               <tr>
                  <td colspan="7" class="border text-center py-4">No customers found</td>
               </tr>
            @endif
            @foreach ($customers as $customer)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Customer ID</div>
                     <div>
                        CUST {{ $customer->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Name</div>
                     <div>
                        {{ $customer->name }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Username</div>
                     <div>
                           {{ $customer->name }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Phone Number</div>
                     <div>
                        {{ $customer->phone }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Email</div>
                     <div>
                        {{ $customer->email }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Registered On</div>
                     <div>
                        {{ $customer->created_at }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                     <div>
                        <a href="{{route('editCustomerInfo', ['id'=>$customer->id])}}"><i class="fa fa-edit"></i></a>
                        <span class="px-2">|</span>
                        <a href="{{route('deleteCustomer', ['id'=>$customer->id])}}" onClick ="return confirm('Are you sure to delete this customer?')"><i class="fa fa-trash"></i></a>
                     </div>
                  </div>
               </div>
            @endforeach
         </div>   
      </div>
   </div>
</div>

@endsection