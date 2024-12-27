@extends('layouts.restaurantOwnerDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Menu</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">Manage Menu</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form id="filterForm" class="grid grid-cols-3 md:grid-cols-3 gap-4">
            <div>
                <label for="cuisine" class="block text-sm font-medium text-gray-700">Cusine Type</label>
                <select name="cuisine" id="cuisine" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All</option>
                    <option value="African">African</option>
                    <option value="Arab">Arab</option>
                    <option value="Chinese">Chinese</option>
                    <option value="French">French</option>
                    <option value="Filipino">Filipino</option>
                    <option value="Greek">Greek</option>
                    <option value="Indian">Indian</option>
                    <option value="Italian">Italian</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Korean">Korean</option>
                     <option value="Malay">Malay</option>
                    <option value="Mexican">Mexican</option>
                    <option value="Spanish">Spanish</option>
                    <option value="Thai">Thai</option>
                    <option value="Vietnamese">Vietnamese</option>
                </select>
            </div>
            <div>
               <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
               <select name="category" id="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="All">All</option>
                    <option value="Appetizers">Appetizers</option>
                    <option value="Beverages">Beverages</option>
                    <option value="Breads">Breads</option>
                    <option value="Breakfast">Breakfast</option>
                    <option value="Brunch">Brunch</option>
                    <option value="Condiments and Sauces">Condiments and Sauces</option>
                    <option value="Desserts">Desserts</option>
                    <option value="Dinner">Dinner</option>
                    <option value="Lunch">Lunch</option>
                    <option value="Salads">Salads</option>
                    <option value="Side Dishes">Side Dishes</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Soups">Soups</option>
                    <option value="Others">Others</option>
               </select>
            </div>
            <div>
               <label for="price_range" class="block text-sm font-medium text-gray-700">Price Range (RM)</label>
               <select name="price_range" id="price_range" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All</option>
                    <option value="0-10">0-10</option>
                    <option value="11-20">11-20</option>
                    <option value="21-30">21-30</option>
                    <option value="31-40">31-40</option>
                    <option value="41-50">41-50</option>
                    <option value="above 50">Above 50</option>
               </select>
            </div>
            <div>
               <label for="order" class="block text-sm font-medium text-gray-700">Order By</label>
               <select name="order" id="order" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="itemID">Item ID</option>
                  <option value="name">Item Name</option>
                  <option value="price">Price</option>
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
         <div class="flex flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0 mb-4 justify-end">
            <button class="bg-darkBlue hover:darkBlue text-white py-2 px-4 rounded"><a href="{{route('addMenu')}}">Add Item</a></button>
            <input type="text" id="keyword-input" placeholder="Search" class="w-full md:w-1/3 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
         </div>
         @if(session('addSuccess'))
            <div class="alert alert-success">
               {{ session('addSuccess') }}
            </div>
         @endif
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
                  <th class="border px-2 py-2 text-left">Item ID</th>
                  <th class="border px-2 py-2 text-left">Item Name</th>
                  <th class="border px-2 py-2 text-left">Cuisine</th>
                  <th class="border px-2 py-2 text-left">Category</th>
                  <th class="border px-2 py-2 text-left">Price</th>
                  <th class="border px-2 py-2 text-left">Calories</th>
                  <th class="border px-2 py-2 text-left">Action</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($menus as $menu)
               <tr class="hover:bg-gray-50">
                  <td class="border px-2 py-2">M {{$menu->id}}</td>
                  <td class="border px-2 py-2">{{$menu->name}}</td>
                  <td class="border px-2 py-2">{{$menu->cuisine}}</td>
                  <td class="border px-2 py-2">{{$menu->category}}</td>
                  <td class="border px-2 py-2">{{$menu->price}}</td>
                  <td class="border px-2 py-2">{{$menu->calories}}</td>
                  <td class="border px-2 py-2">
                     <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded"><a href="{{route('editMenu', $menu->id)}}"><i class="fa fa-edit"></a></i></button>
                     <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded"><a href="{{route('deleteMenu', ['id'=>$menu->id])}}" onClick ="return confirm('Are you sure to delete this item')"><i class="fa fa-trash"></a></i></button>
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
   </div>
</div>

@endsection