@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Feedback</div>
   </header>

   <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">View Customer Feedback</h3><br>
      <div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
      <form action="{{ route('searchFeedback') }}" method="POST">
            @csrf
            <div class="space-y-4">
               <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div class="relative">
                     <label for="improvement" class="block text-sm font-medium text-gray-700 mb-3">Search by Improvement</label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="improvement" 
                              name="improvement" 
                              min="1"
                              value="{{ old('improvement', request('improvement')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Improvement">
                     </div>
                  </div>
                  <div class="relative">
                     <label for="bugs" class="block text-sm font-medium text-gray-700 mb-3">Search by Bugs </label>
                     <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                           <i class="fa fa-search" style="color:gray"></i>
                        </span>
                        <input type="text" 
                              id="bugs" 
                              name="bugs" 
                              min="1"
                              value="{{ old('bugs', request('bugs')) }}"
                              class="pl-10 block w-full rounded-md border-gray-300 h-12 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                              placeholder="Enter Bugs">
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
                  <div class="relative">
                     <label for="status" class="block text-sm font-medium text-gray-700 mb-3">Status</label>
                     <select name="status" id="status" class="h-12 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All</option>
                        <option value="Pending Review" {{ request('status') == 'Pending Review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                     </select>
                  </div>
                  <div class="relative">
                     <label for="date_range" class="block text-sm font-medium text-gray-700 mb-3">Posted On</label>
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
                     <a href="{{ route('feedback') }}" class="h-12 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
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
                        <th class="border px-2 py-2" style="width: 10%">Feedback ID</th>
                        <th class="border px-2 py-2" style="width: 10%">Customer ID</th>
                        <th class="border px-2 py-2" style="width: 13%">Improvement</th>
                        <th class="border px-2 py-2" style="width: 12%">Bugs</th>
                        <th class="border px-2 py-2" style="width: 10%">Rating</th>
                        <th class="border px-2 py-2" style="width: 10%">Status</th>
                        <th class="border px-2 py-2" style="width: 15%">Posted On</th>
                        <th class="border px-2 py-2" style="width: 20%">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                  @if (count($feedbacks) == 0)
                     <tr>
                        <td colspan="8" class="border text-center py-4">No feedbacks found</td>
                     </tr>
                  @endif
                  @foreach ($feedbacks as $feedback)
                     <tr class="hover:bg-gray-50">
                        <td class="border px-2 py-2">F {{ $feedback->id }}</td>
                        <td class="border px-2 py-2">{{ $feedback->customerID }}</td>
                        <td class="border px-2 py-2">{{ $feedback->improvement }}</td>
                        <td class="border px-2 py-2">{{ $feedback->bugs }}</td>
                        <td class="border px-2 py-2">{{ $feedback->rating }}</td>
                        <td class="border px-2 py-2">{{ $feedback->status }}</td>
                        <td class="border px-2 py-2">{{ $feedback->created_at }}</td>
                        <td class="border px-2 py-2">
                           <button
                              class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded check-btn" data-id="{{ $feedback->id }}" data-status="In Progress">
                              Check
                           </button>
                           <button
                              class="ml-4 bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded solve-btn"  data-id="{{ $feedback->id }}"
                              data-status="Resolved">
                              Solve
                           </button>
                        </td>
                     </tr>
                  @endforeach
                  </tbody>
               </table>
            </div>
         </div>
         <div class="lg:hidden block mt-4">
            @if (count($feedbacks) == 0)
                <tr>
                    <td colspan="8" class="border text-center py-4">No feedbacks found</td>
                </tr>
            @endif
            @foreach ($feedbacks as $feedback)
               <div class="bg-white border border-gray-100 rounded-md shadow-sm mb-4 p-4">
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Feedback ID</div>
                     <div>
                        F {{ $feedback->id }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Customer ID</div>
                     <div>
                        {{ $feedback->customerID }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Improvement</div>
                     <div>
                        {{ $feedback->improvement }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Bugs</div>
                     <div>
                        {{ $feedback->bugs }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Rating</div>
                     <div>
                        {{ $feedback->rating }}
                     </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Status</div>
                     <div>
                        {{ $feedback->status }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Posted On</div>
                     <div>
                        {{ $feedback->created_at }}
                     </div>
                  </div>
                  <div class="flex justify-between">
                     <div class="text-gray-500 font-medium">Action</div>
                        <div>
                        <button
                              class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded check-btn" data-id="{{ $feedback->id }}" data-status="In Progress">
                              Check
                           </button>
                           <span>|</span>
                           <button
                              class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded solve-btn"  data-id="{{ $feedback->id }}"
                              data-status="Resolved">
                              Solve
                           </button>                          
                        </div>
                  </div>
               </div>
            @endforeach
         </div>      
      </div>
   </div>
</div>
<script>
   document.querySelectorAll('button').forEach(button => {
      button.addEventListener('click', function () {
         const feedbackID = this.getAttribute('data-id');
         const newStatus = this.getAttribute('data-status');

         fetch('/admin/feedback/update', {
            method: 'POST',
            headers: {
               'Content-Type': 'application/json',
               'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: feedbackID, status: newStatus })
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
@endsection
