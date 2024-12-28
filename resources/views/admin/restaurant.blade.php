@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Manage Restaurant</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Restaurant List</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form action="{{ route('searchRestaurant') }}" method="POST">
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
                     <label for="offday" class="block text-sm font-medium text-gray-700 mb-3">Closed Day</label>
                     <select name="offday" id="offday" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-</option>
                        <option value="No Off Day" {{ request('offday') == 'No Off Day' ? 'selected' : '' }}>No Off Day</option>
                        <option value="Monday" {{ request('offday') == 'Monday' ? 'selected' : '' }}>Monday</option>
                        <option value="Tuesday" {{ request('offday') == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                        <option value="Wednesday" {{ request('offday') == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                        <option value="Thursday" {{ request('offday') == 'Thursday' ? 'selected' : '' }}>Thursday</option>
                        <option value="Friday" {{ request('offday') == 'Friday' ? 'selected' : '' }}>Friday</option>
                        <option value="Saturday" {{ request('offday') == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                        <option value="Sunday" {{ request('offday') == 'Sunday' ? 'selected' : '' }}>Sunday</option>
                     </select>
                  </div>
                  <div class="relative">
                     <label for="address" class="block text-sm font-medium text-gray-700 mb-3">Search by Address</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="address" 
                              name="address" 
                              value="{{ old('address', request('address')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Address">
                     </div>
                  </div>
                  <div class="relative"></div>
                  <div class="flex justify-end items-end space-x-4">
                     <button type="submit" class="h-12 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Search
                     </button>
                     <a href="{{ route('restaurant') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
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
                        <th class="border px-2 py-2" style="width: 10%">Restaurant ID</th>
                        <th class="border px-2 py-2" style="width: 10%">Owner ID</th>
                        <th class="border px-2 py-2" style="width: 13%">Restaurant Name</th>
                        <th class="border px-2 py-2" style="width: 10%">Cuisine Type</th>
                        <th class="border px-2 py-2" style="width: 12%">Opening Hours</th>
                        <th class="border px-2 py-2" style="width: 10%">Closed Day</th>
                        <th class="border px-2 py-2" style="width: 20%">Address</th>
                        <th class="border px-2 py-2" style="width: 15%">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                  @if (count($restaurants) == 0)
                     <tr>
                        <td colspan="8" class="border text-center py-4">No restaurants found</td>
                     </tr>
                  @endif
                  @foreach ($restaurants as $restaurant)
                     <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">R {{ $restaurant->id }}</td>
                        <td class="border px-2 py-2">RO {{ $restaurant->ownerID }}</td>
                        <td class="border px-2 py-2">{{ $restaurant->name }}</td>
                        <td class="border px-2 py-2">{{ $restaurant->cuisine }}</td>
                        <td class="border px-2 py-2">{{ $restaurant->opening_hour_start }}-{{ $restaurant->opening_hour_end }}</td>
                        <td class="border px-2 py-2">{{ $restaurant->offday }}</td>
                        <td class="border px-2 py-2">{{ $restaurant->address }}</td>
                        <td class="border px-2 py-2">
                           <button class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded"><a href="{{route('adminEditRestaurantInfo', ['id'=>$restaurant->id])}}"><i class="fa fa-edit"></a></i></button>
                           <button class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded"><a href="{{route('adminDeleteRestaurant', ['id'=>$restaurant->id])}}" onClick ="return confirm('Are you sure to delete this restaurant?')"><i class="fa fa-trash"></i></a></button>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
         <div class="lg:hidden block mt-4">
            @if (count($restaurants) == 0)
                <tr>
                    <td colspan="8" class="border text-center py-4">No restaurants found</td>
                </tr>
            @endif
            @foreach ($restaurants as $restaurant)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Restaurant ID</div>
                     <div>
                        R {{ $restaurant->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Owner ID</div>
                     <div>
                        RO {{ $restaurant->ownerID }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Restaurant Name</div>
                     <div>
                        {{ $restaurant->name }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Cuisine Type</div>
                     <div>
                        {{ $restaurant->cuisine }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Opening Hours</div>
                     <div>
                        {{ $restaurant->opening_hour_start }}-{{ $restaurant->opening_hour_end }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Closed Day</div>
                     <div>
                        {{ $restaurant->offday }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Location</div>
                     <div>
                        {{ $restaurant->address }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                        <div>
                           <a href="{{route('adminEditRestaurantInfo', ['id'=>$restaurant->id])}}"><i class="fa fa-edit"></i></a>
                           <span class="px-2">|</span>
                           <a href="{{route('adminDeleteRestaurant', ['id'=>$restaurant->id])}}" onClick ="return confirm('Are you sure to delete this restaurant?')"><i class="fa fa-trash"></i></a>
                        </div>
                  </div>
               </div>
            @endforeach
         </div>   
      </div>
   </div>   
</div>

@endsection