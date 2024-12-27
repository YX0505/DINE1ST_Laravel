@extends('layouts.adminDesign')
@section('content')

<div class="flex-1 flex flex-col">
   <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
      <div class="text-gray-800 text-xl font-semibold">Analytics</div>
   </header>

   <main class="m-2">
      <div class="bg-white min-h-screen rounded-lg p-6 overflow-x-auto">
      <h3 class="text-base font-normal text-gray-500 block">User Activities (Customer vs Restaurant Owner)</h3><br>
         <div class="mt-4 w-full grid grid-cols-1 md:grid-cols-1 xl:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 ">
               <div class="flex items-center">
                  <div class="flex-shrink-0">
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900 block">{{$todayCustomerCount}}</span>
                     <h3 class="text-base font-normal text-gray-500 block">Registered Customer Today</h3><br>
                     <div class="font-bold text-base flex">
                        @if ($customerPercentageChange > 0)
                           <span style="color: green;"><i class='fas fa-arrow-up'></i> {{number_format($customerPercentageChange, 2)}}%</span>
                        @elseif ($customerPercentageChange < 0)
                           <span style="color: red;"><i class='fas fa-arrow-down'></i> {{number_format(abs($customerPercentageChange), 2)}}%</span>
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
                     <span class="text-2xl sm:text-3xl leading-none font-bold text-gray-900">{{$todayOwnerCount}}</span>
                     <h3 class="text-base font-normal text-gray-500">Registered Restaurant Owner Today</h3><br>
                     <div class="font-bold text-base flex">
                        @if ($ownerPercentageChange > 0)
                           <span style="color: green;"><i class='fas fa-arrow-up'></i> {{number_format($ownerPercentageChange, 2)}}%</span>
                        @elseif ($ownerPercentageChange < 0)
                           <span style="color: red;"><i class='fas fa-arrow-down'></i> {{number_format(abs($ownerPercentageChange), 2)}}%</span>
                        @else
                           <span>No change</span>
                        @endif
                     </div>
                  </div>
               </div>
            </div>  
         </div>
         <div class="mt-4 w-full">
            <div class="flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
                  <form method="GET" action="{{ route('userAnalytics') }}">
                     <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Weekly Statistics (Total Customers VS. Total Restaurant Owners)</h3>
                        <div class="relative w-96 pr-20">
                           <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                              <i class="fas fa-calendar" style="color:gray"></i>
                           </span>
                           <input type="text"
                                 id="date_range"
                                 name="datetime"
                                 value="{{ request('datetime') }}"
                                 class="pl-10 block w-full rounded-md border-gray-300 h-10 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                 placeholder="Select date range">
                           <button type="submit" class="absolute inset-y-0 right-0 flex items-center px-4 font-semibold text-gray-600 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring">
                              <i class="fas fa-search"></i>
                           </button>
                        </div>
                     </div>
                  </form>
                  <canvas id="lineChart" style="width:100%; height: 300px"></canvas>
                  <script>
                     var xValues = @json($xValues);
                     var yValues1 = @json($yValues1);
                     var yValues2 = @json($yValues2);

                     new Chart("lineChart", {
                        type: "line",
                        data: {
                           labels: xValues,
                           datasets: [{
                              label: 'Daily New Customer',
                              fill: false,
                              lineTension: 0,
                              backgroundColor: "#e6ea8a",
                              borderColor: "#ffe98a",
                              data: yValues1
                           },
                           {
                              label: 'Daily New Restaurant Owner',
                              fill: false,
                              lineTension: 0,
                              backgroundColor: "#8ce68c",
                              borderColor: "#b0e589",
                              data: yValues2
                           }]
                        },
                        options: {
                           legend: { display: true },
                           scales: {
                              y: { beginAtZero: true }
                           }
                        }
                     });
                  </script>
               </div>
            </div>
         </div>
         <div class="mt-4">
            <div class="flex">
               <div class="bg-white shadow rounded-lg p-4 sm:p-6 xl:p-8 w-full">
               <h3 class="text-lg font-semibold text-gray-800 mb-2">Customer setting preferences (Progress)</h3>
                  <table class="border-collapse md:table w-full">
                     <thead class="bg-gray-200 text-gray-600">
                        <tr>
                           <th class="border px-2 py-2">Customer ID</th>
                           <th class="border px-2 py-2">General Preferences</th>
                           <th class="border px-2 py-2">Extended Preferences</th>
                        </tr>
                     </thead>
                     <tbody>
                     @foreach ($results as $result)
                        <tr class="hover:bg-gray-50">
                           <td class="border px-2 py-2 h-16">{{ $result['customerID'] }}</td>
                           <td class="border px-2 py-2">
                              <div class="w-full bg-gray-200 rounded-full h-8 overflow-hidden">
                                 <div class="bg-indigo-600 h-8" style="width: {{$result['GPcompletion']}}%; color: white;">
                                    <span class="pl-4">{{ $result['GPcompletion'] }}%</span>
                                 </div>
                              </div>
                           </td>
                           <td class="border px-2 py-2">
                           <div class="w-full bg-gray-200 rounded-full h-8 overflow-hidden">
                                 <div class="bg-indigo-600 h-8" style="width: {{$result['EPcompletion']}}%; color: white;">
                                    <span class="pl-4">{{ $result['EPcompletion'] }}%</span>
                                 </div>
                              </div>
                           </td>
                        </tr>
                     @endforeach
                     </tbody>
                  </table>
               </div>      
            </div>
         </div>
   </main>
</div>

@endsection