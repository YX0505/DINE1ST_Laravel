<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINE1ST Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> <!-- flatpickr library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- chart.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

    <script>
        function toggleMenu() {
            const menu = document.getElementById("user-menu");
            if (menu.classList.contains("hidden")) {
                menu.classList.remove("hidden");
            } else {
                menu.classList.add("hidden");
            }
            const details = document.querySelectorAll("details");
            details.forEach((detail) => {
                detail.removeAttribute("open");
            });
        }        
    </script>

</head>

<body class="bg-gray">
    <div class="flex h-screen overflow-hidden">
        <aside class="bg-customBlue text-gray w-64 space-y-6 py-7 px-2 overflow-y-auto absolute inset-y-0 left-0 transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-200">
            <div class="flex justify-center">
                <a href="{{route('adminDashboard')}}">
                <img src="{{asset('/images/Logo.png')}}" style="width: 100px; height: 100px;">
            </div>
            <nav>
                <a href="{{ route('adminDashboard') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ Route::current()->getName()== 'adminDashboard' ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-house pr-2"></i> Dashboard
                </a>
                <a href="{{ route('customer') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ Route::current()->getName() == 'customer' || Route::current()->getName() == 'searchCustomer' || Route::current()->getName() == 'editCustomerInfo' ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-user pr-2"></i>Customer
                </a>
                <details class="group" {{ Route::current()->getName() == 'restaurantOwner' || 
                                        Route::current()->getName() == 'searchOwner' || 
                                        Route::current()->getName() == 'editOwnerInfo' || 
                                        Route::current()->getName() == 'restaurant' || 
                                        Route::current()->getName() == 'searchRestaurant' || 
                                        Route::current()->getName() == 'adminEditRestaurantInfo' || 
                                        Route::current()->getName() == 'content' ||
                                        Route::current()->getName() == 'searchReviewRating'
                                        ? 'open' : '' }}>
                    <summary class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white cursor-pointer">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-mitten pr-2"></i>
                                <span>Restaurant</span>
                            </div>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </summary>
                    <ul class="py-2">
                        <li>
                            <a href="{{ route('restaurantOwner') }}"
                            class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                                    {{ Route::current()->getName() == 'restaurantOwner' || Route::current()->getName() == 'searchOwner' || Route::current()->getName() == 'editOwnerInfo' ? 'bg-darkBlue text-white' : '' }}">
                                <i class="fa-solid fa-address-card pr-2"></i>Restaurant Owner
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('restaurant') }}"
                            class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                                    {{ Route::current()->getName() == 'restaurant' || Route::current()->getName() == 'searchRestaurant' || Route::current()->getName() == 'adminEditRestaurantInfo' ? 'bg-darkBlue text-white' : '' }}">
                                <i class="fa-solid fa-utensils pr-2"></i>Restaurant List
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('content') }}"
                            class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                                {{ Route::current()->getName() == 'content' || Route::current()->getName() == 'searchReviewRating' ? 'bg-darkBlue text-white' : '' }}">
                                <i class="fa-solid fa-file-lines pr-2"></i>Review and Rating
                            </a>
                        </li>
                    </ul>
                </details>
               
                <details class="group" {{ Route::current()->getName() == 'customerAnalytics' || Route::current()->getName() == 'restaurantAnalytics' ? 'open' : '' }}>
                    <summary class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white cursor-pointer">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fa-solid fa-chart-simple pr-2"></i>
                                <span>Analytics</span>
                            </div>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </summary>
                    <ul class="py-2">
                        <li>
                            <a href="{{ route('customerAnalytics') }}"
                            class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                                    {{ Route::current()->getName() == 'customerAnalytics' ? 'bg-darkBlue text-white' : '' }}">
                                <i class="fa-solid fa-user pr-2"></i>Customer Activities
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('restaurantAnalytics') }}"
                            class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                                    {{ Route::current()->getName() == 'restaurantAnalytics' ? 'bg-darkBlue text-white' : '' }}">
                                <i class="fa-solid fa-utensils pr-2"></i>Restaurant Activities
                            </a>
                        </li>
                    </ul>
                </details>
                <a href="{{ route('feedback') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ Route::current()->getName() == 'feedback' || Route::current()->getName() == 'searchFeedback' ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-comment pr-2"></i>Feedback
                </a>
                
                <div class="p-2 border-t border-gray-300 mt-32">
                    <div class="flex items-center pr-2">
                        <div class="absolute bottom-0 left-5 w-36 origin-bottom-right rounded-md bg-white py-2 shadow-lg ring-1 ring-black/5 focus:outline-none hidden" 
                                id="user-menu" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700" role="menuitem" tabindex="-1" id="user-menu-item-1">
                                    Sign out
                                </button>
                            </form>
                        </div>
                        <div>
                            @if (Route::has('login'))
                                @auth
                                    <button type="button" class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800"
                                            id="user-menu-button" aria-expanded="false" aria-haspopup="true" onclick="toggleMenu()">
                                        <span class="sr-only">Open user menu</span>
                                        <img class="size-10 rounded-full" src="https://pics.craiyon.com/2024-12-27/36sGvc-AS-y2ZcYg457LUw.webp" alt="Profile Pic"/>
                                    </button>
                                @endauth
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Log in</a>
                            @endif
                        </div>
                        <div class="mt-2 text-sm text-gray-700">
                            <div class="font-medium pl-4">
                                @if (Route::has('login'))
                                    @auth
                                        {{ Auth::user()->name }} 
                            </div>
                            <div class="text-sm text-gray-400 pl-4">Admin</div>
                                    @endauth
                                @endif
                        </div>
                    </div>
                </div>
            </nav>
        </aside>

        <div class="lg:hidden absolute top-0 right-0 mt-4 mr-4">
            <button id="menu-toggle" class="text-gray-800 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>

        <div class="overflow-scroll no-scrollbar w-full">
            @yield('content')
        </div>

        <script>
            document.getElementById('menu-toggle').addEventListener('click', () => {
                document.querySelector('aside').classList.toggle('-translate-x-full');
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                flatpickr("#date_range", {
                        mode: "range",
                        enableTime: true,
                        dateFormat: "Y-m-d H:i",
                        time_24hr: true,
                });
            });
        </script>

    </div>
</body>
</html>
