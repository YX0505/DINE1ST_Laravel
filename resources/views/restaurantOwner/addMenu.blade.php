@extends('layouts.restaurantOwnerDesign')
@section('content')
<div class="flex-1 flex flex-col">
    <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
        <div class="text-gray-800 text-xl font-semibold">Menu</div>
    </header>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold mb-3 ">Add Menu</h3><br>
                        <button type="button" class="text-gray-400 hover:text-gray-500">
                            <a href="{{ route('menu') }}" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                        </button>
                    </div>

                    <form action="{{ route('addMenu') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-lg font-medium text-gray-700">Item Name</label>
                                        <input type="text" name="name" id="name" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>

                                    <div>
                                        <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                                        <textarea name="description" id="description" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required></textarea>
                                    </div>

                                    <div>
                                        <label for="cuisine" class="block text-lg font-medium text-gray-700">Cuisine</label>
                                        <select name="cuisine" id="cuisine" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                            <option value="" disabled selected hidden>Select a cuisine</option>
                                            <option value="African">African</option>
                                            <option value="Arab">Arab</option>
                                            <option value="Chinese">Chinese</option>
                                            <option value="French">French</option>
                                            <option value="Filipino">Filipino</option>
                                            <option value="Greek">Greek</option>
                                            <option value="Indian">Indian</option>
                                            <option value="Italian">Italian</option>
                                            <option value="Japanese">Japanese</option>
                                            <option value="Korean">Korean</option>
                                            <option value="Mexican">Mexican</option>
                                            <option value="Malay">Malay</option>
                                            <option value="Spanish">Spanish</option>
                                            <option value="Thai">Thai</option>
                                            <option value="Vietnamese">Vietnamese</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="category" class="block text-lg font-medium text-gray-700">Category</label>
                                        <select name="category" id="category" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                            <option value="" disabled selected hidden>Select a category</option>
                                            <option value="Appetizers">Appetizers</option>
                                            <option value="Beverages">Beverages</option>
                                            <option value="Breads">Breads</option>
                                            <option value="Breakfast">Breakfast</option>
                                            <option value="Brunch">Brunch</option>
                                            <option value="Condiments and Sauces">Condiments and Sauces</option>
                                            <option value="Desserts">Desserts</option>
                                            <option value="Dinner">Dinner</option>
                                            <option value="Lunch">Lunch</option>
                                            <option value="Salads">Salads</option>
                                            <option value="Side Dishes">Side Dishes</option>
                                            <option value="Snacks">Snacks</option>
                                            <option value="Soups">Soups</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="price" class="block text-lg font-medium text-gray-700">Price</label>
                                        <input type="number" name="price" id="price" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>

                                    <div>
                                        <label for="diet_restriction" class="block pb-2 text-lg font-medium text-gray-700" required>Diet Restriction</label>
                                        <input type="checkbox" id="restriction1" name="diet_restriction[]" value="Vegetarian"> Vegetarian <br>
                                        <input type="checkbox" id="restriction2" name="diet_restriction[]" value="Vegan"> Vegan <br>
                                        <input type="checkbox" id="restriction3" name="diet_restriction[]" value="Halal"> Halal <br>
                                        <input type="checkbox" id="restriction4" name="diet_restriction[]" value="Gluten-Free"> Gluten-Free <br>
                                        <input type="checkbox" id="restriction6" name="diet_restriction[]" value="Dairy-Free"> Dairy-Free <br>
                                        <input type="checkbox" id="restriction7" name="diet_restriction[]" value="Alcohol-Free"> Alcohol-Free
                                    </div>

                                    <div>
                                        <label for="ingredients" class="block text-lg font-medium text-gray-700">List of Main Ingredients</label>
                                        <textarea name="ingredients" id="ingredients" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <label class="block text-lg font-medium text-gray-700">Images</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-darkBlue border-dashed rounded-md">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex justify-center items-center text-sm pl-10">
                                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <input id="image" name="image" type="file" required>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="calories" class="block text-lg font-medium text-gray-700">Calories (g)</label>
                                        <input type="number" name="calories" id="calories" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>    

                                    <div>
                                        <label for="protein" class="block text-lg font-medium text-gray-700">Protein (g)</label>
                                        <input type="number" name="protein" id="protein" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>    

                                    <div>
                                        <label for="carbs" class="block text-lg font-medium text-gray-700">Carbs (g)</label>
                                        <input type="number" name="carbs" id="carbs" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>    

                                    <div>
                                        <label for="fats" class="block text-lg font-medium text-gray-700">Fats (g)</label>
                                        <input type="number" name="fats" id="fats" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>
                                    
                                    <div class="flex justify-end space-x-2">
                                        <div class="relative inline-block group">
                                            <button type="button" 
                                                    id="submit-button" 
                                                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                                                Auto-Filled
                                            </button>
                                            <div class="mt-2 px-3 py-2 text-sm font-medium text-white rounded-lg absolute z-10 hidden group-hover:block group-hover:bg-gray-400">
                                                You can click this button to auto-fill nutritional information.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Create
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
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
                        content: `You are a Nutritionist. Predict the nutritional values for calories, protein, carbs, and fats 
                        based on the given food info and return the result as JSON with keys: calories, protein, carbs, fats. 
                        JUST RETURN IN ORIGINAL JSON FORMAT, dont use code block or any special characters. Just predict the value, 
                        dont return 0, if it is not food, just return null.`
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

@endsection