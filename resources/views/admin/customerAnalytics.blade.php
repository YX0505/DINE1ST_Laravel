@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Analytics</div>
   </header>

   <main class="m-2">
      <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">Customer Activities</h3><br>
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900 block">{{$totalCustomerCount}}</span>
                     <h3 class="text-base font-normal text-gray-500 block">Total Customer</h3><br>
                     <div class="font-bold text-green-500 text-base flex">
                        <span>0.65% <i class='fas fa-arrow-up'></i></span>
                     </div>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">26</span>
                     <h3 class="text-base font-normal text-gray-500">Daily Active Customer</h3><br>
                     <div class="font-bold text-red-500 text-base flex">
                        <span>0.94% <i class='fas fa-arrow-down'></i></span>
                     </div>
                  </div>
               </div>
            </div>  
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">10</span>
                     <h3 class="text-base font-normal text-gray-500">New Customer Today</h3><br>
                     <div class="font-bold text-red-500 text-base flex">
                        <span>1.01% <i class='fas fa-arrow-down'></i></span>
                     </div>
                  </div>
               </div>
            </div>  
         </div>
         <div class="mt-4 grid gap-4 md:grid-cols-4">
            <div class="col-span-2 md:col-span-2 flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
               <h3 class="text-lg font-semibold text-gray-800">Statistics</h3><br>
                  <canvas id="lineChart" style="width:100%; max-width:700px; height: 200px"></canvas>
                     <script>
                        var xValues = [1,2,3,4,5,6,7,8,9,10];
                        var yValues1 = [7,8,8,9,9,9,10,11,14,14];
                        var yValues2 = [8,7,7,8,8,11,9,10,12,12];
                           new Chart("lineChart", {
                              type: "line",
                              data: {
                                 labels: xValues,
                                 datasets: [{
                                    label: 'Daily Active Customer',
                                    fill: false,
                                    lineTension: 0,
                                    backgroundColor: "rgba(0,0,255,1.0)",
                                    borderColor: "#8feaac",
                                    data: yValues1
                                 },
                                 {
                                    label: 'New Customer Today',
                                    fill: false,
                                    lineTension: 0,
                                    backgroundColor: "rgba(0,0,255,1.0)",
                                    borderColor: "#8bd4fb",
                                    data: yValues2
                              }]
                              },
                              options: {
                                 legend: {display: true},
                                 scales: {
                                    yAxes: [{ticks: {min: 6, max:16}}],
                                 }
                              }
                              });
                     </script>
               </div>
            </div>
            <div class="col-span-2 md:col-span-2 flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8">
               <canvas id="barChart" style="width:100%; max-width:900px; height: 300px"></canvas>
                  <script>
                     var xValues = ["1", "2", "3", "4", "5", "6", "7"];
                     var yValues1 = [55, 49, 44, 24, 15, 55, 49];
                     var yValues2 = [45, 39, 34, 14, 25, 45, 39];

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
                                 position: 'top',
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
                  </script>
               </div>
            </div>
         </div>
         <div class="mt-4 grid gap-4 md:grid-cols-4">
            <div class="col-span-2 md:col-span-2 flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
               <h3 class="text-lg font-semibold text-gray-800">Customer setting preferences</h3>
                  <table class="border-collapse md:table w-full">
                     <thead class="bg-gray-200 text-gray-600">
                        <tr>
                           <th class="border px-2 py-2 text-left">Customer ID</th>
                           <th class="border px-2 py-2 text-left">Progress Bar</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">CUST001</td>
                           <td class="border px-2 py-2">
                              <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                 <div class="bg-blue-600 h-4" style="width: 20%;"></div>
                              </div>
                           </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">CUST002</td>
                           <td class="border px-2 py-2">
                              <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                 <div class="bg-blue-600 h-4" style="width: 40%;"></div>
                              </div>
                           </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2">CUST003</td>
                           <td class="border px-2 py-2">
                              <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                 <div class="bg-blue-600 h-4" style="width: 70%;"></div>
                              </div>
                           </td>
                        </tr>
                     </tbody>
                  </table>
               </div>      
            </div>
         </div>
   </main>
</div>

@endsection