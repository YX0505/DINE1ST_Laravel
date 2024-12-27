@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Manage Content</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">Check Customer Review and Rating</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form action="{{ route('searchReviewRating') }}" method="POST">
            @csrf
            <div class="space-y-4">
               <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div class="relative">
                     <label for="customerID" class="block text-sm font-medium text-gray-700 mb-3">Search by Customer ID</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="number" 
                              id="customerID" 
                              name="customerID" 
                              min="1"
                              value="{{ old('customerID', request('customerID')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Customer ID (e.g. 1)">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="restaurantID" class="block text-sm font-medium text-gray-700 mb-3">Search by Restaurant ID</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="number" 
                              id="restaurantID" 
                              name="restaurantID" 
                              min="1"
                              value="{{ old('restaurantID', request('restaurantID')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Restaurant ID (e.g. 1)">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="review" class="block text-sm font-medium text-gray-700 mb-3">Search by Review</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="review" 
                              name="review" 
                              value="{{ old('review', request('review')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter review">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="rating" class="block text-sm font-medium text-gray-700 mb-3">Rating</label>
                     <select name="rating" id="rating" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5</option>
                     </select>
                  </div>
                  <div class="relative"></div>
                  <div class="flex justify-end items-end space-x-4">
                     <button type="submit" class="h-12 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Search
                     </button>
                     <a href="{{ route('content') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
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
               <table class="min-w-full divide-y divide-gray-200l">
                  <thead class="bg-indigo-100">
                     <tr>
                        <th class="border px-2 py-2">Review ID</th>
                        <th class="border px-2 py-2">Customer ID</th>
                        <th class="border px-2 py-2">Restaurant ID</th>
                        <th class="border px-2 py-2">Review</th>
                        <th class="border px-2 py-2">Rating</th>
                        <th class="border px-2 py-2">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @if (count($reviews) == 0)
                        <tr>
                           <td colspan="6" class="border text-center py-4">No reviews found</td>
                        </tr>
                     @endif
                     @foreach ($reviews as $review)
                     <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">REV {{ $review->id }}</td>
                        <td class="border px-2 py-2">CUST {{ $review->customerID }}</td>
                        <td class="border px-2 py-2">R {{ $review->restaurantID }}</td>
                        <td class="border px-2 py-2"> {{ $review->review }}</td>
                        <td class="border px-2 py-2"> {{ $review->rating }}</td>
                        <td class="border px-2 py-2">
                           <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded"><a href="{{route('deleteReviewRating', ['id'=>$review->id])}}" onClick ="return confirm('Are you sure to delete this restaurant?')"><i class="fa fa-trash"></i></a></button>
                        </td>
                     </tr>
                  @endforeach
                  </tbody>
               </table>
            </div>
         </div>
         <div class="lg:hidden block mt-4">
            @if (count($reviews) == 0)
               <tr>
                  <td colspan="7" class="border text-center py-4">No reviews found</td>
               </tr>
            @endif
            @foreach ($reviews as $review)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Review ID</div>
                     <div>
                        REV {{ $review->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Customer ID</div>
                     <div>
                        CUST {{ $review->customerID }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Restaurant ID</div>
                     <div>
                        R {{ $review->restaurantID }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Review</div>
                     <div>
                        {{ $review->review }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Rating (Stars)</div>
                     <div>
                        {{ $review->rating }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                     <div>
                        <a href="{{route('deleteReviewRating', ['id'=>$review->id])}}" onClick ="return confirm('Are you sure to delete this restaurant?')"><i class="fa fa-trash"></i></a>
                     </div>
                  </div>
               </div>
            @endforeach
         </div>   
      </div>
   </div>
</div>

@endsection