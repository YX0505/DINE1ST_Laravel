@extends('layouts.restaurantOwnerDesign')
@section('content')

<script>
   document.addEventListener('DOMContentLoaded', () => {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]');
      const storageKey = 'dailyTasks';
      const resetKey = 'tasksResetTime';
      const resetInterval = 24 * 60 * 60 * 1000; 

      const loadCheckboxStates = () => {
         const savedStates = JSON.parse(localStorage.getItem(storageKey)) || {};
         const lastReset = parseInt(localStorage.getItem(resetKey), 10) || 0;
         const now = Date.now();

         if (now - lastReset > resetInterval) {
               localStorage.setItem(resetKey, now);
               localStorage.removeItem(storageKey);
               return {};
         }
         return savedStates;
      };

      const saveCheckboxStates = (states) => {
         localStorage.setItem(storageKey, JSON.stringify(states));
      };

      const states = loadCheckboxStates();
      checkboxes.forEach((checkbox, index) => {
         checkbox.checked = states[index] || false;

         checkbox.addEventListener('change', () => {
               states[index] = checkbox.checked;
               saveCheckboxStates(states);
         });
      });
   });
</script>

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Dashboard</div>
   </header>

   <main class="m-2">
      <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-1 xl:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900 block">{{ $todayReviewCount }}</span>
                     <h3 class="text-base font-normal text-gray-500 block">Review and Rating Today</h3><br>
                     <div class="font-bold text-base flex">
                        @if ($reviewPercentageChange > 0)
                           <span style="color: green;"><i class='fas fa-arrow-up'></i> {{number_format($reviewPercentageChange, 2)}}%</span>
                        @elseif ($reviewPercentageChange < 0)
                           <span style="color: red;"><i class='fas fa-arrow-down'></i> {{number_format(abs($reviewPercentageChange), 2)}}%</span>
                        @else
                           <span>No change</span>
                        @endif
                     </div>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900 block">{{ $todayReservationCount }}</span>
                     <h3 class="text-base font-normal text-gray-500 block">Reservation Today</h3><br>
                     <div class="font-bold text-base flex">
                        @if ($reservationPercentageChange > 0)
                           <span style="color: green;"><i class='fas fa-arrow-up'></i> {{number_format($reservationPercentageChange, 2)}}%</span>
                        @elseif ($reservationPercentageChange < 0)
                           <span style="color: red;"><i class='fas fa-arrow-down'></i> {{number_format(abs($reservationPercentageChange), 2)}}%</span>
                        @else
                           <span>No change</span>
                        @endif
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
         <div class="bg-white shadow rounded-lg p-6 transition-all duration-300">
               <div class="flex items-center gap-4 mt-2">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 512 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M225.8 468.2l-2.5-2.3L48.1 303.2C17.4 274.7 0 234.7 0 192.8l0-3.3c0-70.4 50-130.8 119.2-144C158.6 37.9 198.9 47 231 69.6c9 6.4 17.4 13.8 25 22.3c4.2-4.8 8.7-9.2 13.5-13.3c3.7-3.2 7.5-6.2 11.5-9c0 0 0 0 0 0C313.1 47 353.4 37.9 392.8 45.4C462 58.6 512 119.1 512 189.5l0 3.3c0 41.9-17.4 81.9-48.1 110.4L288.7 465.9l-2.5 2.3c-8.2 7.6-19 11.9-30.2 11.9s-22-4.2-30.2-11.9zM239.1 145c-.4-.3-.7-.7-1-1.1l-17.8-20-.1-.1s0 0 0 0c-23.1-25.9-58-37.7-92-31.2C81.6 101.5 48 142.1 48 189.5l0 3.3c0 28.5 11.9 55.8 32.8 75.2L256 430.7 431.2 268c20.9-19.4 32.8-46.7 32.8-75.2l0-3.3c0-47.3-33.6-88-80.1-96.9c-34-6.5-69 5.4-92 31.2c0 0 0 0-.1 .1s0 0-.1 .1l-17.8 20c-.3 .4-.7 .7-1 1.1c-4.5 4.5-10.6 7-16.9 7s-12.4-2.5-16.9-7z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $countFavourites }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Customers' Favourites</h3>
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
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalReview }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Review and Rating</h3>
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
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalReservation }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Reservations</h3>
                  </div>
               </div>
            </div>
         </div>
         <div class="mt-4 w-full">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8">
               <div class="flex justify-between">
                  <h3 class="text-lg font-semibold text-gray-800">Statistics (Average Rating in a Year)</h3><br> 
                  <select name="year" id="yearSelector" class="form-select w-24 ml-4">
                     <option value="2024">2024</option>
                     <option value="2025">2025</option>
                  </select>
               </div>
               <canvas id="lineChart" width="400" height="200"></canvas>
               <script>
                  var ctx = document.getElementById('lineChart').getContext('2d');
                  var lineChart = new Chart(ctx, {
                     type: 'line',
                     data: {
                        labels: @json(array_keys($monthlyAvgReviewCurrentYear)),
                        datasets: [{
                              label: '2024 Average Rating',
                              data: @json(array_values($monthlyAvgReviewCurrentYear)),
                              borderColor: 'rgba(75, 192, 192, 1)',
                              backgroundColor: 'rgba(75, 192, 192, 0.2)',
                              fill: true,
                              tension: 0.1
                        }, {
                              label: '2025 Average Rating',
                              data: @json(array_values($monthlyAvgReviewNextYear)),
                              borderColor: 'rgba(255, 99, 132, 1)',
                              backgroundColor: 'rgba(255, 99, 132, 0.2)',
                              fill: true,
                              tension: 0.1,
                              hidden: true
                        }]
                     },
                     options: {
                        responsive: true,
                        plugins: {
                              title: {
                                 display: true,
                                 text: 'Average Rating per Month in 2024 and 2025'
                              },
                              tooltip: {
                                 callbacks: {
                                    label: function(tooltipItem) {
                                          return 'Avg Rating: ' + tooltipItem.raw.toFixed(2);
                                    }
                                 }
                              }
                        },
                        scales: {
                              y: {
                                 beginAtZero: true,
                                 ticks: {
                                    stepSize: 1
                                 }
                              }
                        }
                     }
                  });

                  document.getElementById('yearSelector').addEventListener('change', function(event) {
                     var selectedYear = event.target.value;

                     if (selectedYear === '2024') {
                        reviewChart.data.datasets[0].hidden = false;
                        reviewChart.data.datasets[1].hidden = true;
                     } else if (selectedYear === '2025') {
                        reviewChart.data.datasets[0].hidden = true;
                        reviewChart.data.datasets[1].hidden = false;
                     }
                     reviewChart.update();
                  });
               </script>
            </div>
         </div>
         <div class="mt-4 w-full">
            <div class="flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
                  <h3 class="text-lg font-semibold text-gray-800 mb-2">Daily's Tasks</h3>
                  <table class="border-collapse md:table w-full">
                     <thead class="bg-gray-200 text-gray-600">
                        <tr>
                           <th class="border px-2 py-2 text-left">Activity</th>
                           <th class="border px-2 py-2 text-left">Detail</th>
                           <th class="border px-2 py-2 text-left">Status</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Manage Reservation</td>
                           <td class="border px-2 py-2">Schedule then decide whether to approve or reject</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">View Review & Rating</td>
                           <td class="border px-2 py-2">View comment to make improvement</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Update Restaurant Info</td>
                           <td class="border px-2 py-2">Edit information and do update if needed</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
   </main>
</div>
@endsection
