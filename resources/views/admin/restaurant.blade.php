@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Manage Restaurant</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Restaurant List</h3><br>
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
                    <option value="Mexican">Mexican</option>
                    <option value="Spanish">Spanish</option>
                    <option value="Thai">Thai</option>
                    <option value="Vietnamese">Vietnamese</option>
               </select>
            </div>
            <div>
               <label for="time" class="block text-sm font-medium text-gray-700">Opening Hours</label>
               <input type="time" name="time" id="time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
               <label for="status" class="block text-sm font-medium text-gray-700">Location</label>
               <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="">All</option>
                  <option value="Pasir">Pasir Gudang</option>
                  <option value="Skudai">Skudai</option>
                  <option value="JB">Johor Bahru</option>
               </select>
            </div>
            <div>
               <label for="order" class="block text-sm font-medium text-gray-700">Order By (Alphabetical)</label>
               <select name="order" id="order" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="restaurantID">restaurantID</option>
                  <option value="name">Name</option>
                  <option value="cuisine">Cuisine Type</option>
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
            <input type="text" id="keyword-input" placeholder="Search" class="w-full md:w-1/3 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
         </div>
         <table class="min-w-full divide-y divide-gray-200l">
            <thead class="bg-indigo-100">
               <tr>
                  <th class="border px-2 py-2 text-left">Restaurant ID</th>
                  <th class="border px-2 py-2 text-left">Restaurant Name</th>
                  <th class="border px-2 py-2 text-left">Cuisine Type</th>
                  <th class="border px-2 py-2 text-left">Opening Hours</th>
                  <th class="border px-2 py-2 text-left">Locaiton</th>
                  <th class="border px-2 py-2 text-left">Action</th>
               </tr>
            </thead>
            <tbody>
               <tr class="hover:bg-gray-50">
                  <td class="border px-2 py-2">1</td>
                  <td class="border px-2 py-2">The Marcopolo Kitchen</td>
                  <td class="border px-2 py-2">Italian</td>
                  <td class="border px-2 py-2">11am-10pm</td>
                  <td class="border px-2 py-2">Johor Bahru</td>
                  <td class="border px-2 py-2">
                     <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Edit</button>
                     <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">Delete</button>
                  </td>
               </tr>
               <tr class="hover:bg-gray-50">
                  <td class="border px-2 py-2">2</td>
                  <td class="border px-2 py-2">The Tribus</td>
                  <td class="border px-2 py-2">Mexican</td>
                  <td class="border px-2 py-2">11am-12am</td>
                  <td class="border px-2 py-2">Skudai</td>
                  <td class="border px-2 py-2">
                     <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Edit</button>
                     <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">Delete</button>
               </tr>
               <tr class="hover:bg-gray-50">
                  <td class="border px-2 py-2">3</td>
                  <td class="border px-2 py-2">Kampung Carabao</td>
                  <td class="border px-2 py-2">Thailand</td>
                  <td class="border px-2 py-2">12pm-11pm</td>
                  <td class="border px-2 py-2">Iskandar Puteri</td>
                  <td class="border px-2 py-2">
                     <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Edit</button>
                     <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">Delete</button>
               </tr>
            </tbody>
         </table>
   </div>
</div>

@endsection