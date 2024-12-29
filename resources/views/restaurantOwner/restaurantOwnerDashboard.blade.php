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

   <footer class="bg-white md:flex md:items-center md:justify-between shadow rounded-lg p-4 md:p-6 xl:p-8 my-6 mx-4">
      <ul class="flex items-center flex-wrap mb-6 md:mb-0">
         <li><a href="#" class="text-sm font-normal text-gray-500 hover:underline mr-4 md:mr-6">Terms and conditions</a></li>
         <li><a href="#" class="text-sm font-normal text-gray-500 hover:underline mr-4 md:mr-6">Privacy Policy</a></li>
         <li><a href="#" class="text-sm font-normal text-gray-500 hover:underline mr-4 md:mr-6">Licensing</a></li>
         <li><a href="#" class="text-sm font-normal text-gray-500 hover:underline mr-4 md:mr-6">Cookie Policy</a></li>
         <li><a href="#" class="text-sm font-normal text-gray-500 hover:underline">Contact</a></li>
      </ul>
      <div class="flex sm:justify-center space-x-6">
         <a href="#" class="text-gray-500 hover:text-gray-900">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
               <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
            </svg>
         </a>
         <a href="#" class="text-gray-500 hover:text-gray-900">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
               <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
            </svg>
         </a>
         <a href="#" class="text-gray-500 hover:text-gray-900">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
               <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
            </svg>
         </a>
         <a href="#" class="text-gray-500 hover:text-gray-900">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
               <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" />
            </svg>
         </a>
         <a href="#" class="text-gray-500 hover:text-gray-900">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
               <path fill-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c5.51 0 10-4.48 10-10S17.51 2 12 2zm6.605 4.61a8.502 8.502 0 011.93 5.314c-.281-.054-3.101-.629-5.943-.271-.065-.141-.12-.293-.184-.445a25.416 25.416 0 00-.564-1.236c3.145-1.28 4.577-3.124 4.761-3.362zM12 3.475c2.17 0 4.154.813 5.662 2.148-.152.216-1.443 1.941-4.48 3.08-1.399-2.57-2.95-4.675-3.189-5A8.687 8.687 0 0112 3.475zm-3.633.803a53.896 53.896 0 013.167 4.935c-3.992 1.063-7.517 1.04-7.896 1.04a8.581 8.581 0 014.729-5.975zM3.453 12.01v-.26c.37.01 4.512.065 8.775-1.215.25.477.477.965.694 1.453-.109.033-.228.065-.336.098-4.404 1.42-6.747 5.303-6.942 5.629a8.522 8.522 0 01-2.19-5.705zM12 20.547a8.482 8.482 0 01-5.239-1.8c.152-.315 1.888-3.656 6.703-5.337.022-.01.033-.01.054-.022a35.318 35.318 0 011.823 6.475 8.4 8.4 0 01-3.341.684zm4.761-1.465c-.086-.52-.542-3.015-1.659-6.084 2.679-.423 5.022.271 5.314.369a8.468 8.468 0 01-3.655 5.715z" clip-rule="evenodd" />
            </svg>
         </a>
      </div>
   </footer>

</div>
@endsection
