@extends('layouts.restaurantOwnerDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Menu</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">Manage Menu</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form action="{{ route('searchMenu') }}" method="POST">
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
                     <label for="cuisine" class="block text-sm font-medium text-gray-700 mb-3">Cusine Type</label>
                     <select name="cuisine" id="cuisine" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="African" {{ request('cuisine') == 'African' ? 'selected' : '' }}>African</option>
                        <option value="Arab" {{ request('cuisine') == 'Arab' ? 'selected' : '' }}>Arab</option>
                        <option value="Chinese" {{ request('cuisine') == 'Chinese' ? 'selected' : '' }}>Chinese</option>
                        <option value="French" {{ request('cuisine') == 'French' ? 'selected' : '' }}>French</option>
                        <option value="Filipino" {{ request('cuisine') == 'Filipino' ? 'selected' : '' }}>Filipino</option>
                        <option value="Greek" {{ request('cuisine') == 'Greek' ? 'selected' : '' }}>Greek</option>
                        <option value="Indian" {{ request('cuisine') == 'Indian' ? 'selected' : '' }}>Indian</option>
                        <option value="Italian" {{ request('cuisine') == 'Italian' ? 'selected' : '' }}>Italian</option>
                        <option value="Japanese" {{ request('cuisine') == 'Japanese' ? 'selected' : '' }}>Japanese</option>
                        <option value="Korean" {{ request('cuisine') == 'Korean' ? 'selected' : '' }}>Korean</option>
                        <option value="Malay" {{ request('cuisine') == 'Malay' ? 'selected' : '' }}>Malay</option>
                        <option value="Mexican" {{ request('cuisine') == 'Mexican' ? 'selected' : '' }}>Mexican</option>
                        <option value="Spanish" {{ request('cuisine') == 'Spanish' ? 'selected' : '' }}>Spanish</option>
                        <option value="Thai" {{ request('cuisine') == 'Thai' ? 'selected' : '' }}>Thai</option>
                        <option value="Vietnamese" {{ request('cuisine') == 'Vietnamese' ? 'selected' : '' }}>Vietnamese</option>
                     </select>
                  </div>
                  <div class="relative">
                     <label for="category" class="block text-sm font-medium text-gray-700 mb-3">Category</label>
                     <select name="category" id="category" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="Appetizers"  {{ request('category') == 'Appetizers' ? 'selected' : '' }}>Appetizers</option>
                        <option value="Beverages" {{ request('category') == 'Beverages' ? 'selected' : '' }}>Beverages</option>
                        <option value="Breads" {{ request('category') == 'Breads' ? 'selected' : '' }}>Breads</option>
                        <option value="Breakfast" {{ request('category') == 'Breakfast' ? 'selected' : '' }}>Breakfast</option>
                        <option value="Brunch" {{ request('category') == 'Brunch' ? 'selected' : '' }}>Brunch</option>
                        <option value="Condiments and Sauces" {{ request('category') == 'Condiments and Sauces' ? 'selected' : '' }}>Condiments and Sauces</option>
                        <option value="Desserts" {{ request('category') == 'Desserts' ? 'selected' : '' }}>Desserts</option>
                        <option value="Dinner" {{ request('category') == 'Dinner' ? 'selected' : '' }}>Dinner</option>
                        <option value="Lunch" {{ request('category') == 'Lunch' ? 'selected' : '' }}>Lunch</option>
                        <option value="Salads" {{ request('category') == 'Salads' ? 'selected' : '' }}>Salads</option>
                        <option value="Side Dishes" {{ request('category') == 'Side Dishes' ? 'selected' : '' }}>Side Dishes</option>
                        <option value="Snacks" {{ request('category') == 'Snacks' ? 'selected' : '' }}>Snacks</option>
                        <option value="Soups" {{ request('category') == 'Soups' ? 'selected' : '' }}>Soups</option>
                     </select>
                  </div>
                  <div class="relative">
                     <label for="min_price" class="block text-sm font-medium text-gray-700 mb-3">Search by Min Price</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-dollar" style="color:gray"></i>
                        </span>
                        <input type="number" 
                              id="min_price" 
                              name="min_price" 
                              value="{{ old('min_price', request('min_price')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Min Price">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="max_price" class="block text-sm font-medium text-gray-700 mb-3">Search by Max Price</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-dollar" style="color:gray"></i>
                        </span>
                        <input type="number" 
                              id="max_price" 
                              name="max_price" 
                              value="{{ old('max_price', request('max_price')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Max Price">
                     </div>
                  </div>
                  <div class="flex justify-end items-end space-x-4">
                     <button type="submit" class="h-12 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Search
                     </button>
                     <a href="{{ route('menu') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Clear Filters
                     </a>
                  </div>
               </div>
            </div>
         </form>
      </div>

      <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
         <div class="flex flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0 mb-4 justify-end">
            <button class="bg-darkBlue hover:darkBlue text-white py-2 px-4 rounded w-36"><a href="{{route('addMenu')}}">Add Item</a></button>
         </div>
         <div class="w-full h-auto mt-4 hidden lg:block">
            <div class="w-full text-center border-collapse border-y border-gray-100 bg-white">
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
                        <th class="border px-2 py-2">Item ID</th>
                        <th class="border px-2 py-2">Item Name</th>
                        <th class="border px-2 py-2">Cuisine</th>
                        <th class="border px-2 py-2">Category</th>
                        <th class="border px-2 py-2">Price (RM)</th>
                        <th class="border px-2 py-2">Calories</th>
                        <th class="border px-2 py-2">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @if (count($menus) == 0)
                        <tr>
                           <td colspan="7" class="border text-center py-4">No menu item found</td>
                        </tr>
                     @endif
                     @foreach ($menus as $menu)
                     <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">M {{ $menu->id }}</td>
                        <td class="border px-2 py-2">{{ $menu->name }}</td>
                        <td class="border px-2 py-2">{{ $menu->cuisine }}</td>
                        <td class="border px-2 py-2">{{ $menu->category }}</td>
                        <td class="border px-2 py-2">{{ $menu->price }}</td>
                        <td class="border px-2 py-2">{{ $menu->calories }}</td>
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

         <div class="lg:hidden block mt-4">
            @if (count($menus) == 0)
               <tr>
                  <td colspan="7" class="border text-center py-4">No menu item found</td>
               </tr>
            @endif
            @foreach ($menus as $menu)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Item ID</div>
                     <div>
                        M {{ $menu->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Item Name</div>
                     <div>
                     {{ $menu->name }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Cuisine</div>
                     <div>
                        {{ $menu->cuisine }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Category</div>
                     <div>
                        {{ $menu->category }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Price (RM)</div>
                     <div>
                        {{ $menu->price }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Calories</div>
                     <div>
                        {{ $menu->calories }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                     <div>
                        <a href="{{route('editMenu', $menu->id)}}"><i class="fa fa-edit"></a></i>
                        <span class="px-2">|</span>
                        <a href="{{route('deleteMenu', ['id'=>$menu->id])}}" onClick ="return confirm('Are you sure to delete this item')"><i class="fa fa-trash"></a></i>                     </div>
                  </div>
               </div>
            @endforeach
         </div>   
      </div>
   </div>
</div>

@endsection