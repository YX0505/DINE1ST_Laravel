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
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900 block">24</span>
                     <h3 class="text-base font-normal text-gray-500 block">Active Restaurant</h3><br>
                     <div class="font-bold text-green-500 text-base flex">
                        <span>0.42% <i class='fas fa-arrow-up'></i></span>
                     </div>
                  </div>
               </div>
            </div>
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">26</span>
                     <h3 class="text-base font-normal text-gray-500">Review and Rating Today</h3><br>
                     <div class="font-bold text-red-500 text-base flex">
                        <span>0.87% <i class='fas fa-arrow-down'></i></span>
                     </div>
                  </div>
               </div>
            </div>  
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">56</span>
                     <h3 class="text-base font-normal text-gray-500">New Cuisine Added</h3><br>
                     <div class="font-bold text-red-500 text-base flex">
                        <span>1.23% <i class='fas fa-arrow-down'></i></span>
                     </div>
                  </div>
               </div>
            </div>  
         </div>
         <div class="mt-4 grid gap-4 md:grid-cols-3">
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
                                    label: 'Daily Active Restaurant',
                                    fill: false,
                                    lineTension: 0,
                                    backgroundColor: "rgba(0,0,255,1.0)",
                                    borderColor: "#8feaac",
                                    data: yValues1
                                 },
                                 {
                                    label: 'New Restaurant',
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
            <div class="col-span-1 md:col-span-1 flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8">
               <h3 class="text-lg font-semibold text-gray-800">Popular Cuisine</h3><br>
                  <canvas id="pieChart" style="width:100%; max-width: 400px"></canvas>
                     <script>
                        var xValues = ["Thai", "Italian", "Korean"];
                        var yValues = [79, 49, 20];
                        var barColors = [
                           "#8feaac",
                           "#8bd4fb",
                           "#eb9da3",
                        ];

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
   </main>

</div>
@endsection