@extends('layouts.restaurantOwnerDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Reservation</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Reservation List</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
         <form id="filterForm" class="grid grid-cols-3 md:grid-cols-3 gap-4">
            <div>
               <label for="customerID" class="block text-sm font-medium text-gray-700">Customer ID</label>
               <select name="customerID" id="customerID" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                  <option value="all">All</option>
               </select>
            </div>
            <div>
               <label for="reservation_date" class="block text-sm font-medium text-gray-700">Date</label>
               <input type="date" name="reservation_date" id="reservation_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
         <div class="flex flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0 mb-4 justify-end">
            <input type="text" id="keyword-input" placeholder="Search" class="w-full md:w-1/3 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
         </div>
         <table class="min-w-full divide-y divide-gray-200l">
            <thead class="bg-indigo-100">
               <tr>
                  <th class="border px-2 py-2 text-left">Reservation ID</th>
                  <th class="border px-2 py-2 text-left">Customer ID</th>
                  <th class="border px-2 py-2 text-left">Date</th>
                  <th class="border px-2 py-2 text-left">Time</th>
                  <th class="border px-2 py-2 text-left">Num Of Pax</th>
                  <th class="border px-2 py-2 text-left">Special Requests</th>
                  <th class="border px-2 py-2 text-left">Status</th>
                  <th class="border px-2 py-2 text-left">Action</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($reservations as $reservation)
               <tr class="hover:bg-gray-50">
                  <td class="border px-2 py-2">RE {{ $reservation->id }}</td>
                  <td class="border px-2 py-2">{{ $reservation->customerID }}</td>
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
                     <button
                        class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded approve-btn" data-id="{{ $reservation->id }}" data-status="Approve">
                        Approve
                     </button>
                     <button
                        class="ml-4 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded reject-btn"  data-id="{{ $reservation->id }}"
                        data-status="Reject">
                        Reject
                     </button>
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
      </div>
      <script>
         document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function () {
               const reservationID = this.getAttribute('data-id');
               const newStatus = this.getAttribute('data-status');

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
                  if (data.success) {
                     location.reload();
                  }
               });
            });
         });
      </script>
   </div>
</div>

@endsection