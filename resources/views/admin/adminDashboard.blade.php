@extends('layouts.adminDesign')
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
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-lg p-6 transition-all duration-300">
               <div class="flex items-center gap-4 mt-8">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 448 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464l349.5 0c-8.9-63.3-63.3-112-129-112l-91.4 0c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304l91.4 0C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7L29.7 512C13.3 512 0 498.7 0 482.3z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalCustomerCount }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Customers</h3>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-6 transition-all duration-300">
               <div class="flex items-center gap-4 mt-8">
                  <div class="shrink-0">
                     <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke-width="1.5" viewBox="0 0 576 512" stroke="currentColor" class="size-6">
                           <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M512 80c8.8 0 16 7.2 16 16l0 320c0 8.8-7.2 16-16 16L64 432c-8.8 0-16-7.2-16-16L48 96c0-8.8 7.2-16 16-16l448 0zM64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32zM208 256a64 64 0 1 0 0-128 64 64 0 1 0 0 128zm-32 32c-44.2 0-80 35.8-80 80c0 8.8 7.2 16 16 16l192 0c8.8 0 16-7.2 16-16c0-44.2-35.8-80-80-80l-64 0zM376 144c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0zm0 96c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0z"/>
                        </svg>
                     </div>
                  </div>
                  <div>
                     <span class="text-4xl sm:text-3xl font-bold text-gray-900 block mb-2">{{ $totalOwnerCount }}</span>
                     <h3 class="text-base text-gray-600 font-medium">Total Restaurant Owners</h3>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <h3 class="text-base font-normal text-gray-900">Total Users</h3>
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900" id="total-customers" hidden>Loading...</span><br>
                     <div class="font-bold text-red-500 text-base flex">
                        <canvas id="pieChart" style="width:100%; max-width: 200px"></canvas>
                           <script>
                              var xValues = ["Customer", "Restaurant Owner"];
                              var yValues = [{{$totalCustomerCount}}, {{$totalOwnerCount}}];
                              var barColors = ["#ffe98a", "#b0e589"];

                              new Chart("pieChart", {
                                 type: "pie",
                                 data: {
                                    labels: xValues,
                                    datasets: [{
                                       backgroundColor: barColors,
                                       data: yValues
                                    }]
                                 },
                                 options: {
                                    legend: {
                                       position: 'right',
                                       labels: {
                                          fontSize: 10,
                                          padding: 20,
                                          boxWidth: 10,
                                          usePointStyle: true
                                       },
                                    }  
                                 }
                              });
                           </script>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <div class="mt-4 w-full">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8">
               <div class="flex justify-between">
                  <h3 class="text-lg font-semibold text-gray-800">Monthly Statistics (Total Customers VS. Total Restaurant Owners)</h3><br> 
                  <select name="year" id="yearSelector" class="form-select w-24 ml-4">
                     <option value="2024">2024</option>
                     <option value="2025">2025</option>
                  </select>
               </div>
               <canvas id="barChart" style="width:100%; max-width:900px; height: 300px"></canvas>
                  <script>
                     var xValues = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];
                     
                     var monthlyCustomerCountCurrentYear = @json($monthlyCustomerCountCurrentYear);
                     var monthlyCustomerCountNextYear = @json($monthlyCustomerCountNextYear);
                     var monthlyOwnerCountCurrentYear = @json($monthlyOwnerCountCurrentYear);
                     var monthlyOwnerCountNextYear = @json($monthlyOwnerCountNextYear);

                     function updateChart(year) {
                        var yValues1;
                        var yValues2;
                        if (year === "2024") {
                           yValues1 = [
                              monthlyCustomerCountCurrentYear['January'] ?? 0,
                              monthlyCustomerCountCurrentYear['February'] ?? 0,
                              monthlyCustomerCountCurrentYear['March'] ?? 0,
                              monthlyCustomerCountCurrentYear['April'] ?? 0,
                              monthlyCustomerCountCurrentYear['May'] ?? 0,
                              monthlyCustomerCountCurrentYear['June'] ?? 0,
                              monthlyCustomerCountCurrentYear['July'] ?? 0,
                              monthlyCustomerCountCurrentYear['August'] ?? 0,
                              monthlyCustomerCountCurrentYear['September'] ?? 0,
                              monthlyCustomerCountCurrentYear['October'] ?? 0,
                              monthlyCustomerCountCurrentYear['November'] ?? 0,
                              monthlyCustomerCountCurrentYear['December'] ?? 0
                           ];
                           yValues2 = [
                              monthlyOwnerCountCurrentYear['January'] ?? 0,
                              monthlyOwnerCountCurrentYear['February'] ?? 0,
                              monthlyOwnerCountCurrentYear['March'] ?? 0,
                              monthlyOwnerCountCurrentYear['April'] ?? 0,
                              monthlyOwnerCountCurrentYear['May'] ?? 0,
                              monthlyOwnerCountCurrentYear['June'] ?? 0,
                              monthlyOwnerCountCurrentYear['July'] ?? 0,
                              monthlyOwnerCountCurrentYear['August'] ?? 0,
                              monthlyOwnerCountCurrentYear['September'] ?? 0,
                              monthlyOwnerCountCurrentYear['October'] ?? 0,
                              monthlyOwnerCountCurrentYear['November'] ?? 0,
                              monthlyOwnerCountCurrentYear['December'] ?? 0
                           ];
                        } else {
                           yValues1 = [
                              monthlyCustomerCountNextYear['January'] ?? 0,
                              monthlyCustomerCountNextYear['February'] ?? 0,
                              monthlyCustomerCountNextYear['March'] ?? 0,
                              monthlyCustomerCountNextYear['April'] ?? 0,
                              monthlyCustomerCountNextYear['May'] ?? 0,
                              monthlyCustomerCountNextYear['June'] ?? 0,
                              monthlyCustomerCountNextYear['July'] ?? 0,
                              monthlyCustomerCountNextYear['August'] ?? 0,
                              monthlyCustomerCountNextYear['September'] ?? 0,
                              monthlyCustomerCountNextYear['October'] ?? 0,
                              monthlyCustomerCountNextYear['November'] ?? 0,
                              monthlyCustomerCountNextYear['December'] ?? 0
                           ];
                           yValues2 = [
                              monthlyOwnerCountNextYear['January'] ?? 0,
                              monthlyOwnerCountNextYear['February'] ?? 0,
                              monthlyOwnerCountNextYear['March'] ?? 0,
                              monthlyOwnerCountNextYear['April'] ?? 0,
                              monthlyOwnerCountNextYear['May'] ?? 0,
                              monthlyOwnerCountNextYear['June'] ?? 0,
                              monthlyOwnerCountNextYear['July'] ?? 0,
                              monthlyOwnerCountNextYear['August'] ?? 0,
                              monthlyOwnerCountNextYear['September'] ?? 0,
                              monthlyOwnerCountNextYear['October'] ?? 0,
                              monthlyOwnerCountNextYear['November'] ?? 0,
                              monthlyOwnerCountNextYear['December'] ?? 0
                           ];
                        }
                       
                        new Chart("barChart", {
                           type: "bar",
                              data: {
                                 labels: xValues,
                                 datasets: [{
                                    label: "Customer", 
                                    backgroundColor: "#ffe98a",
                                    data: yValues1,
                                    barPercentage: 0.4,
                                    categoryPercentage: 0.5
                                 },
                                 {
                                    label: "Restaurant Owner", 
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
                                       }
                                    }]
                                 }
                              }
                        });
                     }

                     document.getElementById("yearSelector").addEventListener("change", function() {
                        updateChart(this.value);
                     });

                     updateChart("2024");
                  </script>
            </div>
         </div>

         <div class="mt-4 w-full gap-4">
            <div class="flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
                  <h3 class="text-lg font-semibold text-gray-800 mb-2">Daily Tasks</h3>
                  <table class="border-collapse md:table w-full">
                     <thead class="bg-gray-200 text-gray-600">
                        <tr>
                           <th class="border px-2 py-2 text-left">Activity</th>
                           <th class="border px-2 py-2 text-left">Reason</th>
                           <th class="border px-2 py-2 text-left">Status</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Check Customer</td>
                           <td class="border px-2 py-2">Check if there is any illegal action</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Check Restaurant</td>
                           <td class="border px-2 py-2">Check if there is no fake restaurants registered</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Check Restaurant Owner</td>
                           <td class="border px-2 py-2">Check if there is any illegal action</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Check Review and Rating</td>
                           <td class="border px-2 py-2">Check if there is any sensitive content</td>
                           <td class="border px-2 py-2"><input type="checkbox"></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">Review feedback</td>
                           <td class="border px-2 py-2">Do amendment if needed</td>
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
