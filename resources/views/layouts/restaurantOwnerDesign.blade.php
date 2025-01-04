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
        }
    </script>
</head>

<body class="bg-gray">
    <div class="flex h-screen overflow-hidden">
        <aside class="bg-customBlue text-gray w-64 space-y-6 py-7 px-2 overflow-y-auto absolute inset-y-0 left-0 transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-200">
            <div class="flex justify-center">
                <a href="{{route('restaurantOwnerDashboard')}}">
                <img src="{{asset('/images/Logo.png')}}" style="width: 100px; height: 100px;">
            </div>
            <nav>
                <a href="{{ route('restaurantOwnerDashboard') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ Route::current()->getName()== 'restaurantOwnerDashboard' ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-house pr-2"></i> Dashboard
                </a>
                <a href="{{ route('restaurantInfo') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ in_array(Route::current()->getName(), ['restaurantInfo', 'addRestaurantInfo', 'editRestaurantInfo']) ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-utensils pr-2"></i>Restaurant
                </a>
                <a href="{{ route('menu') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ in_array(Route::current()->getName(), ['menu', 'addMenu', 'editMenu', 'searchMenu']) ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-file-lines pr-2"></i>Menu
                </a>
                <a href="{{ route('reservation') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ in_array(Route::current()->getName(), ['reservation', 'searchReservation']) ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-calendar-check pr-2"></i>Reservation
                </a>
                <a href="{{ route('reviewRating') }}"
                    class="block py-3 px-4 rounded hover:bg-darkBlue hover:text-white
                        {{ in_array(Route::current()->getName(), ['reviewRating', 'searchReviewRating']) ? 'bg-darkBlue text-white' : '' }}">
                    <i class="fa-solid fa-comment pr-2"></i>Review and Rating
                </a>

                <div class="p-2 border-t border-gray-300 mt-32">
                    <div class="flex items-center pr-2">
                        <div class="absolute bottom-4 left-5 w-36 origin-bottom-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none hidden" 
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
                            <div class="text-sm text-gray-400 pl-4">Restaurant Owner</div>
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

        <script>
            document.getElementById('menuForm').addEventListener('submit', function(e) {
                const checkboxes = document.querySelectorAll('input[name="diet_restriction[]"]');
                let isChecked = false;

                checkboxes.forEach((checkbox) => {
                    if (checkbox.checked) {
                        isChecked = true;
                    }
                });

                if (!isChecked) {
                    e.preventDefault();
                    alert('Please select at least one diet restriction.');
                }
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const submitButton = document.getElementById("submit-button");
                if (submitButton) {
                    submitButton.addEventListener("click", () => {
                        console.log("Button clicked!");
                    });
                } else {
                    console.error("Submit button not found!");
                }
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const submitButton = document.getElementById("submit-button");
                const apiKey = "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";
                const apiUrl = "https://api-inference.huggingface.co/models/meta-llama/Llama-3.2-3B-Instruct/v1/chat/completions";

                submitButton.addEventListener("click", async (event) => {
                    event.preventDefault();

                    const name = document.getElementById("name").value;
                    const description = document.getElementById("description").value;
                    const cuisine = document.getElementById("cuisine").value;
                    const category = document.getElementById("category").value;
                    const ingredients = document.getElementById("ingredients").value;
                    const dietRestrictions = Array.from(document.querySelectorAll('input[name="diet_restriction[]"]:checked'))
                        .map(input => input.value);

                    if (!name || !description || !cuisine || !category || !price || !ingredients) {
                        alert("All fields are required. Please fill out all fields.");
                        return;
                    }

                    const info = `Name: ${name}\nDescription: ${description}\nCuisine: ${cuisine}\nCategory: ${category}\nIngredients: ${ingredients}\nDiet Restrictions: ${dietRestrictions.join(", ")}`;
                    console.log("Info:", info);
                    const body = {
                        model: "meta-llama/Llama-3.2-3B-Instruct",
                        messages: [
                            {
                                role: "system",
                                content: `You are a Professional Nutritionist. List the nutritional values for calories(kcal), protein(g), carbohydrates(g), and fats(g) 
                                based on the given food info and return the result as JSON with keys: calories, protein, carbs, fats. JUST RETURN IN ORIGINAL JSON FORMAT, 
                                dont use code block or any special characters. Just predict the value, dont return 0, if it is not food, just return null`
                            },
                            {
                                role: "user",
                                content: info
                            }
                        ],
                        temperature: 0.3,
                        max_tokens: 512,
                        top_p: 0.7,
                        stream: false
                    };

                    try {
                        const response = await fetch(apiUrl, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                Authorization: `Bearer ${apiKey}`
                            },
                            body: JSON.stringify(body)
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        const predicted = data['choices'][0]['message']['content'];

                        console.log("Predicted:", predicted);

                    let nutritionData;
                    try {
                        nutritionData = JSON.parse(predicted);
                    } catch (error) {
                        console.error("Failed to parse predicted content:", error);
                        nutritionData = {};
                    }

                    if (!nutritionData || !nutritionData.calories || !nutritionData.protein || !nutritionData.carbs || !nutritionData.fats) {
                        alert("Nutritional information could not be predicted. Please check the input and try again, type the food name correctly. :)");
                        return;
                    }

                    document.getElementById("calories").value = nutritionData.calories || 0;
                    document.getElementById("protein").value = nutritionData.protein || 0;
                    document.getElementById("carbs").value = nutritionData.carbs || 0;
                    document.getElementById("fats").value = nutritionData.fats || 0;

                        console.log("Nutrition Info:", data);
                    } catch (error) {
                        console.error("Error fetching from Hugging Face API:", error);
                        alert("Failed to fetch nutrition info. Please try again.");
                    }
                });
            });
        </script>
        
    </div>
</body>
</html>
