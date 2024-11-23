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
                    <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold mb-3 ">View Restaurant Information</h3><br>
                        <button type="button" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    @if(session('addSuccess'))
                        <div class="alert alert-success">
                            {{ session('addSuccess') }}
                        </div>
                    @endif
                    
                    @if(session('addError'))
                        <div class="alert alert-danger">
                            {{ session('addError') }}
                        </div>
                    @endif

                    @if(session('editSuccess'))
                        <div class="alert alert-success">
                            {{ session('editSuccess') }}
                        </div>
                    @endif
                    
                    @foreach ($restaurants as $restaurant)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <input type="hidden" name="id" value="{{$restaurant->id}}">
                                    <div>
                                        <label for="name" class="block text-lg font-medium text-gray-700">Restaurant Name</label>
                                        <input type="text" name="name" id="name" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$restaurant->name}}">
                                    </div>

                                    <div>
                                        <input type="hidden" name="ownerID" value="{{$restaurant->ownerID}}">
                                    </div>

                                    <div>
                                        <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                                        <textarea name="description" id="description" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue">{{$restaurant->description}}</textarea>
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-lg font-medium text-gray-700">Phone</label>
                                        <input type="text" name="phone" id="phone" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$restaurant->phone}}">
                                    </div>

                                    <div>
                                        <label for="address" class="block text-lg font-medium text-gray-700">Address</label>
                                        <textarea type="text" name="address" id="address" rows="3" class="mt-1 pl-2 block w-full rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue">{{$restaurant->address}}</textarea>
                                    </div>

                                    <div>
                                        <label for="opening_hour" class="block text-lg font-medium text-gray-700">Opening Hour</label>
                                        <div class="mt-1 flex gap-4">
                                            <input type="time" name="opening_hour_start" id="opening_hour_start" class="block w-50 h-10 pl-2 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{ $restaurant->opening_hour_start }}">
                                            <p class="mt-2">to</p>
                                            <input type="time" name="opening_hour_end" id="opening_hour_end" class="w-50 h-10 pl-2 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$restaurant->opening_hour_end}}">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="cuisine" class="block text-lg font-medium text-gray-700">Cuisine Type</label>
                                        <select name="cuisine" id="cuisine" class="mt-1 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue">
                                            <option value="" disabled selected hidden>Select a cuisine</option>
                                            <option value="African" {{ $restaurant->cuisine == 'African' ? 'selected' : '' }}>African</option>
                                            <option value="Arab" {{ $restaurant->cuisine == 'Arab' ? 'selected' : '' }}>Arab</option>
                                            <option value="Chinese" {{ $restaurant->cuisine == 'Chinese' ? 'selected' : '' }}>Chinese</option>
                                            <option value="French" {{ $restaurant->cuisine == 'French' ? 'selected' : '' }}>French</option>
                                            <option value="Filipino" {{ $restaurant->cuisine == 'Filipino' ? 'selected' : '' }}>Filipino</option>
                                            <option value="Greek" {{ $restaurant->cuisine == 'Greek' ? 'selected' : '' }}>Greek</option>
                                            <option value="Indian" {{ $restaurant->cuisine == 'Indian' ? 'selected' : '' }}>Indian</option>
                                            <option value="Italian" {{ $restaurant->cuisine == 'Italian' ? 'selected' : '' }}>Italian</option>
                                            <option value="Japanese" {{ $restaurant->cuisine == 'Japanese' ? 'selected' : '' }}>Japanese</option>
                                            <option value="Korean" {{ $restaurant->cuisine == 'Korean' ? 'selected' : '' }}>Korean</option>
                                            <option value="Mexican" {{ $restaurant->cuisine == 'Mexican' ? 'selected' : '' }}>Mexican</option>
                                            <option value="Spanish" {{ $restaurant->cuisine == 'Spanish' ? 'selected' : '' }}>Spanish</option>
                                            <option value="Thai" {{ $restaurant->cuisine == 'Thai' ? 'selected' : '' }}>Thai</option>
                                            <option value="Vietnamese" {{ $restaurant->cuisine == 'Vietnamese' ? 'selected' : '' }}>Vietnamese</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="website_link" class="block text-lg font-medium text-gray-700">Website/Social Media Page</label>
                                        <input type="url" name="website_link" id="website_link" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$restaurant->website_link}}">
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
                                                    <img src="{{asset('restaurantImages/')}}/{{$restaurant->image}}">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach    
                    <div class="mt-6 flex justify-end space-x-3">
                        @if($restaurants->isEmpty())
                            <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <a href="{{ route('addRestaurantInfo') }}">Insert</a>
                            </button>
                        @else
                            <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <a href="{{ route('editRestaurantInfo', $restaurant->id) }}">Need to Edit?</a>
                            </button>
                        @endif
                    </div>
                </div>    
            </div>
        </div>
    </div>
</div>
@endsection