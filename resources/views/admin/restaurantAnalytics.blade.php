@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Analytics</div>
   </header>

   <main class="m-2">
      <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">Restaurant Activities</h3><br>
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 transition-all duration-300">
               <div class="flex items-center gap-4 mt-2">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 576 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M547.6 103.8L490.3 13.1C485.2 5 476.1 0 466.4 0L109.6 0C99.9 0 90.8 5 85.7 13.1L28.3 103.8c-29.6 46.8-3.4 111.9 51.9 119.4c4 .5 8.1 .8 12.1 .8c26.1 0 49.3-11.4 65.2-29c15.9 17.6 39.1 29 65.2 29c26.1 0 49.3-11.4 65.2-29c15.9 17.6 39.1 29 65.2 29c26.2 0 49.3-11.4 65.2-29c16 17.6 39.1 29 65.2 29c4.1 0 8.1-.3 12.1-.8c55.5-7.4 81.8-72.5 52.1-119.4zM499.7 254.9c0 0 0 0-.1 0c-5.3 .7-10.7 1.1-16.2 1.1c-12.4 0-24.3-1.9-35.4-5.3L448 384l-320 0 0-133.4c-11.2 3.5-23.2 5.4-35.6 5.4c-5.5 0-11-.4-16.3-1.1l-.1 0c-4.1-.6-8.1-1.3-12-2.3L64 384l0 64c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-64 0-131.4c-4 1-8 1.8-12.3 2.3z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalRestaurants }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Restaurants</h3>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 transition-all duration-300">
               <div class="flex items-center gap-4 mt-2">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 512 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M123.6 391.3c12.9-9.4 29.6-11.8 44.6-6.4c26.5 9.6 56.2 15.1 87.8 15.1c124.7 0 208-80.5 208-160s-83.3-160-208-160S48 160.5 48 240c0 32 12.4 62.8 35.7 89.2c8.6 9.7 12.8 22.5 11.8 35.5c-1.4 18.1-5.7 34.7-11.3 49.4c17-7.9 31.1-16.7 39.4-22.7zM21.2 431.9c1.8-2.7 3.5-5.4 5.1-8.1c10-16.6 19.5-38.4 21.4-62.9C17.7 326.8 0 285.1 0 240C0 125.1 114.6 32 256 32s256 93.1 256 208s-114.6 208-256 208c-37.1 0-72.3-6.4-104.1-17.9c-11.9 8.7-31.3 20.6-54.3 30.6c-15.1 6.6-32.3 12.6-50.1 16.1c-.8 .2-1.6 .3-2.4 .5c-4.4 .8-8.7 1.5-13.2 1.9c-.2 0-.5 .1-.7 .1c-5.1 .5-10.2 .8-15.3 .8c-6.5 0-12.3-3.9-14.8-9.9c-2.5-6-1.1-12.8 3.4-17.4c4.1-4.2 7.8-8.7 11.3-13.5c1.7-2.3 3.3-4.6 4.8-6.9l.3-.5z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalReviews }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Review and Rating <br> (All Restaurants)</h3>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 transition-all duration-300">
               <div class="flex items-center gap-4 mt-2">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 448 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalReservations }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Reservations <br> (All Restaurants)</h3>
                  </div>
               </div>
            </div>
         </div>
         <div class="mt-4 w-full">
            <div class="flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
                  <h3 class="text-lg font-semibold text-gray-800">Statistics (Number of Review and Rating VS. Number of Reservation)</h3><br>
                  <form method="GET" action="{{ route('restaurantAnalytics') }}">
                     <div class="flex justify-end mb-4">
                        <div class="flex items-center gap-2 mr-4">
                           <select name="restaurantID" id="restaurantSelector" class="form-select">
                              @foreach($restaurants as $restaurant)
                                 <option value="{{ $restaurant->id }}" {{ request('restaurantID') == $restaurant->id ? 'selected' : '' }}>
                                    {{ $restaurant->name }}
                                 </option>
                              @endforeach                  
                           </select>
                           <button type="submit" class="h-12 inline-flex items-center px-4 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                              <i class="fas fa-filter"></i>
                           </button>
                        </div>      
                     </div>
                  </form>
                  <canvas id="barChart" style="width:100%; max-width:900px; height: 300px"></canvas>
                  <script>
                     @if(isset($restaurantName))
                        var xValues = ["{{ $restaurantName }}"];
                        var yValues1 = [{{ $reviewRating }}];
                        var yValues2 = [{{ $reservationCount }}];

                        new Chart("barChart", {
                              type: "bar",
                              data: {
                                 labels: xValues,
                                 datasets: [{
                                    label: "Review and Rating", 
                                    backgroundColor: "#ffe98a",
                                    data: yValues1,
                                    barPercentage: 0.4,
                                    categoryPercentage: 0.5
                                 },
                                 {
                                    label: "Reservation", 
                                    backgroundColor: "#b0e589",
                                    data: yValues2,
                                    barPercentage: 0.4,
                                    categoryPercentage: 0.5
                                 }]
                              },
                              options: {
                                 legend: {
                                    display: true,
                                    position: 'right',
                                    labels: {
                                       fontSize: 10,
                                       padding: 20
                                    }
                                 },
                                 scales: {
                                    xAxes: [{
                                       gridLines: {
                                          display: false
                                       }
                                    }],
                                    yAxes: [{
                                       gridLines: {
                                          display: true
                                       },
                                       ticks: {
                                          beginAtZero: true
                                       }
                                    }]
                                 }
                              }
                        });
                     @endif
                  </script>
               </div>
            </div>
         </div>
      </div>
   </main>

</div>
@endsection