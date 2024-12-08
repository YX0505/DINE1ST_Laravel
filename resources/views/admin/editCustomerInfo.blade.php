@extends('layouts.adminDesign')
@section('content')
    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
            <div class="text-gray-800 text-xl font-semibold">Customer Info</div>
        </header>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold mb-3 ">Edit Customer Information</h3><br>
                        <button type="button" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><a href = "{{route('customer')}}">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></a>
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('updateCustomerInfo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @foreach($customers as $customer)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <div class="space-y-4">
                                    <input type="hidden" name="id" value="{{$customer->id}}">
                                    <div>
                                        <label for="name" class="block text-lg font-medium text-gray-700">Customer Name</label>
                                        <input type="text" name="name" id="name" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$customer->name}}">
                                    </div>

                                    <div>
                                        <label for="username" class="block text-lg font-medium text-gray-700">Username</label>
                                        <input type="text" name="username" id="username" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$customer->username}}">
                                        </div>

                                    <div>
                                        <label for="phone" class="block text-lg font-medium text-gray-700">Phone Number</label>
                                        <input type="text" name="phone" id="phone" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$customer->phone}}">
                                    </div>

                                    <div>
                                        <label for="email" class="block text-lg font-medium text-gray-700">Email</label>
                                        <input type="text" name="email" id="email" class="mt-1 pl-2 block w-full h-10 rounded-md border-1 border-darkBlue shadow-sm focus:border-darkBlue focus:ring-darkBlue" value="{{$customer->email}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="mt-6 flex justify-end space-x-3">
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