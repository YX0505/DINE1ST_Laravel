@extends('layouts.restaurantOwnerDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Reservation</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Reservation List</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
      <form action="{{ route('searchReservation') }}" method="POST">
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
                     <label for="date_range" class="block text-sm font-medium text-gray-700 mb-3">Search by Date and Time</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fas fa-calendar" style="color:gray"></i>
                        </span>
                        <input type="text"
                              id="date_range"
                              name="datetime"
                              value="{{ old('datetime', request('datetime')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Select datetime range">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="numPax" class="block text-sm font-medium text-gray-700 mb-3">Search by Num Of Pax</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="number" 
                              id="numPax" 
                              name="numPax" 
                              value="{{ old('numPax', request('numPax')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Num Of Pax">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="status" class="block text-sm font-medium text-gray-700 mb-3">Status</label>
                     <select name="status" id="status" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approve" {{ request('status') == 'Approve' ? 'selected' : '' }}>Approve</option>
                        <option value="Reject" {{ request('status') == 'Reject' ? 'selected' : '' }}>Reject</option>
                     </select>
                  </div>
                  <div class="relative"></div>
                  <div class="flex justify-end items-end space-x-4">
                     <button type="submit" class="h-12 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Search
                     </button>
                     <a href="{{ route('reservation') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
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
                        <th class="border px-2 py-2">Reservation ID</th>
                        <th class="border px-2 py-2">Customer Name</th>
                        <th class="border px-2 py-2">Date</th>
                        <th class="border px-2 py-2">Time</th>
                        <th class="border px-2 py-2">Num Of Pax</th>
                        <th class="border px-2 py-2">Special Requests</th>
                        <th class="border px-2 py-2">Status</th>
                        <th class="border px-2 py-2">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @if (count($reservations) == 0)
                        <tr>
                           <td colspan="8" class="border text-center py-4">No reservations found</td>
                        </tr>
                     @endif
                     @foreach ($reservations as $reservation)
                     <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">RE {{ $reservation->id }}</td>
                        <td class="border px-2 py-2">{{ $reservation->customerName }}</td>
                        <td class="border px-2 py-2">{{ $reservation->date }}</td>
                        <td class="border px-2 py-2">{{ $reservation->time }}</td>
                        <td class="border px-2 py-2">{{ $reservation->numPax }}</td>
                        <td class="border px-2 py-2">{{ $reservation->special_requests }}</td>
                        <td class="border px-2 py-2">
                           @if ($reservation->status == 'Pending')
                              <span class="bg-gray-200 text-gray-800 px-3 py-1 rounded-full">{{ $reservation->status }}</span>
                           @elseif ($reservation->status == 'Approve')
                              <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full">{{ $reservation->status }}</span>
                           @elseif ($reservation->status == 'Reject')
                              <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full">{{ $reservation->status }}</span>
                           @endif
                        </td>
                        <td class="border px-2 py-2">
                           <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded approve-btn 
                              {{ $reservation->status !== 'Pending' ? 'opacity-50 cursor-not-allowed' : '' }}" 
                              data-id="{{ $reservation->id }}" data-status="Approve" 
                              {{ $reservation->status !== "Pending" ? 'disabled' : '' }}>
                              Approve
                           </button>
                           <button
                              class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded reject-btn 
                              {{ $reservation->status !== 'Pending' ? 'opacity-50 cursor-not-allowed' : '' }}" 
                              data-id="{{ $reservation->id }}" data-status="Reject" 
                              {{ $reservation->status !== "Pending" ? 'disabled' : '' }}>
                              Reject
                           </button>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
         <div class="lg:hidden block mt-4">
            @if (count($reservations) == 0)
               <tr>
                  <td colspan="8" class="border text-center py-4">No reservations found</td>
               </tr>
            @endif
            @foreach ($reservations as $reservation)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Reservation ID</div>
                     <div>
                        RE {{ $reservation->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Customer Name</div>
                     <div>
                        {{ $reservation->customerName }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Date</div>
                     <div>
                        {{ $reservation->date }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Time</div>
                     <div>
                        {{ $reservation->time }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Num Of Pax</div>
                     <div>
                        {{ $reservation->numPax }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Special Requests</div>
                     <div>
                        {{ $reservation->special_requests }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                     <div>
                        <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded approve-btn 
                              {{ $reservation->status !== 'Pending' ? 'opacity-50 cursor-not-allowed' : '' }}" 
                              data-id="{{ $reservation->id }}" data-status="Approve" 
                              {{ $reservation->status !== "Pending" ? 'disabled' : '' }}>
                              Approve
                           </button>
                        <span>|</span>
                        <button
                           class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded reject-btn 
                           {{ $reservation->status !== 'Pending' ? 'opacity-50 cursor-not-allowed' : '' }}" 
                           data-id="{{ $reservation->id }}" data-status="Reject" 
                           {{ $reservation->status !== "Pending" ? 'disabled' : '' }}>
                           Reject
                        </button>
                     </div>
                  </div>
               </div>
            @endforeach
         </div>   
      </div>
   
      <script>
         document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function () {
               const reservationID = this.getAttribute('data-id');
               const newStatus = this.getAttribute('data-status');

               document.querySelectorAll(`button[data-id="${reservationID}"]`).forEach(btn => {
                     btn.disabled = true;
                     btn.classList.add('opacity-50', 'cursor-not-allowed');
               });

               fetch('/restaurantOwner/reservation/update', {
                     method: 'POST',
                     headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                     },
                     body: JSON.stringify({ id: reservationID, status: newStatus })
               })
               .then(response => response.json())
               .then(data => {
                  if (!data.success) {
                     document.querySelectorAll(`button[data-id="${reservationID}"]`).forEach(btn => {
                        btn.disabled = false;
                        btn.classList.remove('opacity-50', 'cursor-not-allowed');
                     });
                     alert('Failed to update the status. Please try again.');
                  }
                  location.reload();
               });
            });
         });
      </script>
</div>
</div>

@endsection