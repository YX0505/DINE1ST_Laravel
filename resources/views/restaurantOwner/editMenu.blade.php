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
                    <h3 class="text-xl font-semibold mb-3 ">Edit Menu Information</h3><br>
                        <button type="button" class="text-gray-400 hover:text-gray-500">
                            <a href="{{ route('menu') }}" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                        </button>
                    </div>

                    <form action="{{ route('updateMenu') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @foreach($menus as $menu)
                        @php
                            $selectedRestrictions = json_decode($menu->diet_restriction, true) ?? [];
                        @endphp
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <input type="hidden" name="id" value="{{$menu->id}}">
                                    <div>
                                        <label for="name" class="block text-lg font-medium text-gray-700">Item Name</label>
                                        <input type="text" name="name" id="name" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->name}}">
                                    </div>
                                    <div>
                                        <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                                        <textarea name="description" id="description" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>{{$menu->description}}</textarea>
                                    </div>
                                    <div>
                                        <label for="cuisine" class="block text-lg font-medium text-gray-700">Cuisine</label>
                                        <select name="cuisine" id="cuisine" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue">
                                            <option value="African" {{ $menu->cuisine == 'African' ? 'selected' : '' }}>African</option>
                                            <option value="Arab" {{ $menu->cuisine == 'Arab' ? 'selected' : '' }}>Arab</option>
                                            <option value="Chinese" {{ $menu->cuisine == 'Chinese' ? 'selected' : '' }}>Chinese</option>
                                            <option value="French" {{ $menu->cuisine == 'French' ? 'selected' : '' }}>French</option>
                                            <option value="Filipino" {{ $menu->cuisine == 'Filipino' ? 'selected' : '' }}>Filipino</option>
                                            <option value="Greek" {{ $menu->cuisine == 'Greek' ? 'selected' : '' }}>Greek</option>
                                            <option value="Indian" {{ $menu->cuisine == 'Indian' ? 'selected' : '' }}>Indian</option>
                                            <option value="Italian" {{ $menu->cuisine == 'Italian' ? 'selected' : '' }}>Italian</option>
                                            <option value="Japanese" {{ $menu->cuisine == 'Japanese' ? 'selected' : '' }}>Japanese</option>
                                            <option value="Korean" {{ $menu->cuisine == 'Korean' ? 'selected' : '' }}>Korean</option>
                                            <option value="Mexican" {{ $menu->cuisine == 'Mexican' ? 'selected' : '' }}>Mexican</option>
                                            <option value="Malay" {{ $menu->cuisine == 'Malay' ? 'selected' : '' }}>Malay</option>
                                            <option value="Spanish" {{ $menu->cuisine == 'Spanish' ? 'selected' : '' }}>Spanish</option>
                                            <option value="Thai" {{ $menu->cuisine == 'Thai' ? 'selected' : '' }}>Thai</option>
                                            <option value="Vietnamese" {{ $menu->cuisine == 'Vietnamese' ? 'selected' : '' }}>Vietnamese</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="category" class="block text-lg font-medium text-gray-700">Category</label>
                                        <select name="category" id="category" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue">
                                            <option value="Appetizers" {{ $menu->category == 'Appetizers' ? 'selected' : '' }}>Appetizers</option>
                                            <option value="Beverages" {{ $menu->category == 'Beverages' ? 'selected' : '' }}>Beverages</option>
                                            <option value="Breads" {{ $menu->category == 'Breads' ? 'selected' : '' }}>Breads</option>
                                            <option value="Breakfast" {{ $menu->category == 'Breakfast' ? 'selected' : '' }}>Breakfast</option>
                                            <option value="Brunch" {{ $menu->category == 'Brunch' ? 'selected' : '' }}>Brunch</option>
                                            <option value="Condiments and Sauces" {{ $menu->category == 'Condiments and Sauces' ? 'selected' : '' }}>Condiments and Sauces</option>
                                            <option value="Desserts" {{ $menu->category == 'Desserts' ? 'selected' : '' }}>Desserts</option>
                                            <option value="Dinner" {{ $menu->category == 'Dinner' ? 'selected' : '' }}>Dinner</option>
                                            <option value="Lunch" {{ $menu->category == 'Lunch' ? 'selected' : '' }}>Lunch</option>
                                            <option value="Salads" {{ $menu->category == 'Salads' ? 'selected' : '' }}>Salads</option>
                                            <option value="Side Dishes" {{ $menu->category == 'Side Dishes' ? 'selected' : '' }}>Side Dishes</option>
                                            <option value="Snacks" {{ $menu->category == 'Snacks' ? 'selected' : '' }}>Snacks</option>
                                            <option value="Soups" {{ $menu->category == 'Soups' ? 'selected' : '' }}>Soups</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="price" class="block text-lg font-medium text-gray-700">Price</label>
                                        <input type="number" name="price" id="price" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->price}}">
                                    </div>
                                    <div>
                                        <label for="diet_restriction" class="block pb-2 text-lg font-medium text-gray-700">Diet Restriction</label>
                                        <input type="checkbox" id="restriction1" name="diet_restriction[]" value="Vegetarian" 
                                            {{ in_array('Vegetarian', $selectedRestrictions) ? 'checked' : '' }}> Vegetarian <br>
                                        <input type="checkbox" id="restriction2" name="diet_restriction[]" value="Vegan" 
                                            {{ in_array('Vegan', $selectedRestrictions) ? 'checked' : '' }}> Vegan <br>
                                        <input type="checkbox" id="restriction3" name="diet_restriction[]" value="Halal" 
                                            {{ in_array('Halal', $selectedRestrictions) ? 'checked' : '' }}> Halal <br>
                                        <input type="checkbox" id="restriction4" name="diet_restriction[]" value="Gluten-Free" 
                                            {{ in_array('Gluten-Free', $selectedRestrictions) ? 'checked' : '' }}> Gluten-Free <br>
                                        <input type="checkbox" id="restriction5" name="diet_restriction[]" value="Dairy-Free" 
                                            {{ in_array('Dairy-Free', $selectedRestrictions) ? 'checked' : '' }}> Dairy-Free <br>
                                        <input type="checkbox" id="restriction6" name="diet_restriction[]" value="Alcohol-Free" 
                                            {{ in_array('Alcohol-Free', $selectedRestrictions) ? 'checked' : '' }}> Alcohol-Free
                                    </div>
                                    <div>
                                        <label for="ingredients" class="block text-lg font-medium text-gray-700">List of Main Ingredients</label>
                                        <textarea name="ingredients" id="ingredients" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>{{$menu->ingredients}}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <label class="block text-lg font-medium text-gray-700">Images</label>
                                    <div class="mt-1 flex justify-center px-6 pt-6 pb-6 border-2 border-darkBlue border-dashed rounded-md">
                                        <div class="text-center">
                                            <div class="flex text-sm text-gray-600">
                                                <label for="images" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <input id="image" name="image" type="file">    
                                                    <img src="{{asset('menuImages/')}}/{{$menu->image}}">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="calories" class="block text-lg font-medium text-gray-700">Calories (kcal)</label>
                                        <input type="number" name="calories" id="calories" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->calories}}">
                                    </div> 
                                    <div>
                                        <label for="protein" class="block text-lg font-medium text-gray-700">Protein (g)</label>
                                        <input type="number" name="protein" id="protein" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->protein}}">
                                    </div>
                                    <div>
                                        <label for="carbs" class="block text-lg font-medium text-gray-700">Carbs (g)</label>
                                        <input type="number" name="carbs" id="carbs" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->carbs}}">
                                    </div>
                                    <div>
                                        <label for="fats" class="block text-lg font-medium text-gray-700">Fats (g)</label>
                                        <input type="number" name="fats" id="fats" step="0.01" min="0" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$menu->fats}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" 
                                    id="submit-button" 
                                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                                Auto-Filled
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection