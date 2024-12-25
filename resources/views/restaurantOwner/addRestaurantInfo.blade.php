@extends('layouts.restaurantOwnerDesign')
@section('content')
    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
            <div class="text-gray-800 text-xl font-semibold">Restaurant Info</div>
        </header>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-end items-center mb-6">
                        <button type="button" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('addRestaurantInfo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-lg font-medium text-gray-700">Restaurant Name</label>
                                        <input type="text" name="name" id="name" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>

                                    <div>
                                        <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                                        <textarea name="description" id="description" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required></textarea>
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-lg font-medium text-gray-700">Phone</label>
                                        <input type="text" name="phone" id="phone" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>

                                    <div>
                                        <label for="address" class="block text-lg font-medium text-gray-700">Address</label>
                                        <textarea type="text" name="address" id="address" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required></textarea>
                                    </div>

                                    <div>
                                        <label for="offday" class="block text-lg font-medium text-gray-700">Day Closed</label>
                                        <select name="offday" id="offday" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                            <option value="" disabled selected hidden>Select rest day</option>
                                            <option value="None">No Off Day</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                            <option value="Sunday">Sunday</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="opening_hour" class="block text-lg font-medium text-gray-700">Opening Hour</label>
                                        <div class="mt-1 flex gap-4">
                                            <input type="time" name="opening_hour_start" id="opening_hour_start" class="block w-50 h-10 pl-2 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                            <p class="mt-2">to</p>
                                            <input type="time" name="opening_hour_end" id="opening_hour_end" class="w-50 h-10 pl-2 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="cuisine" class="block text-lg font-medium text-gray-700">Cuisine Type</label>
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
                                            <option value="Malay">Malay</option>
                                            <option value="Mexican">Mexican</option>
                                            <option value="Spanish">Spanish</option>
                                            <option value="Thai">Thai</option>
                                            <option value="Vietnamese">Vietnamese</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="ambiance" class="block text-lg font-medium text-gray-700">Ambiance</label>
                                        <select name="ambiance" id="ambiance" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                            <option value="" disabled selected hidden>Select ambiance that match your restaurant</option>
                                            <option value="Quiet/Elegant">Quiet/Elegant</option>
                                            <option value="Casual/Relax">Casual/Relax</option>
                                            <option value="Lively/Energetic">Lively/Energetic</option>
                                            <option value="Romantic">Romantic</option>
                                            <option value="Trendy">Trendy</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <div>
                                        <label for="occasion" class="block text-lg font-medium text-gray-700">Occasion</label><br> 
                                        <input type="checkbox" id="occasion1" name="occasion[]" value="Business Meeting"> Business Meeting <br>
                                        <input type="checkbox" id="occasion2" name="occasion[]" value="Casual Dining"> Casual Dining <br>
                                        <input type="checkbox" id="occasion3" name="occasion[]" value="Gathering"> Gathering <br>
                                        <input type="checkbox" id="occasion4" name="occasion[]" value="Date Night"> Date Night <br>
                                        <input type="checkbox" id="occasion5" name="occasion[]" value="Celebration/Party"> Celebration/Party <br>
                                    </div>

                                    <div>
                                        <label for="requirement" class="block text-lg font-medium text-gray-700">Special Requirement Provided</label><br> 
                                        <input type="checkbox" id="requirement1" name="requirement[]" value="Outdoor Seating"> Outdoor Seating <br>
                                        <input type="checkbox" id="requirement2" name="requirement[]" value="Air-Conditioning"> Air-Conditioning <br>
                                        <input type="checkbox" id="requirement3" name="requirement[]" value="Pet-Friendly"> Pet-Friendly <br>
                                        <input type="checkbox" id="requirement4" name="requirement[]" value="Outside Food Allowed"> Outside Food Allowed <br>
                                        <input type="checkbox" id="requirement5" name="requirement[]" value="Wheelchair Accessible"> Wheelchair Accessible <br>
                                        <input type="checkbox" id="requirement6" name="requirement[]" value="Free WiFi"> Free WiFi <br>
                                        <input type="checkbox" id="requirement7" name="requirement[]" value="Private Room"> Private Room <br>
                                        <input type="checkbox" id="requirement8" name="requirement[]" value="Smoking Area"> Smoking Area <br>
                                        <input type="checkbox" id="requirement9" name="requirement[]" value="Live Entertainment"> Live Entertainment <br>
                                    </div>

                                    <div>
                                        <label for="website_link" class="block text-lg font-medium text-gray-700">Website/Social Media Page</label>
                                        <input type="url" name="website_link" id="website_link" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" required>
                                    </div>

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
@endsection