@extends('layouts.adminDesign')
@section('content')
<div class="flex-1 flex flex-col">
    <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between border-b border-gray-200">
        <div class="text-gray-800 text-xl font-semibold">Content</div>
        <div class="flex items-center space-x-4"></div>
    </header>
</div>

<div class="p-8 bg-gray-50">
    <!-- Page Header -->
    <h1 class="text-2xl font-bold mb-4">Manage Content</h1>
    <h2 class="text-lg font-semibold mb-6">Check Customer Review and Rating</h2>
<!-- Add this filter section at the top of your content area -->
<div class="bg-white p-4 mb-4 rounded-lg shadow-sm">
    <form id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search Filter -->
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input type="text" name="search" id="search" placeholder="Search..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <!-- Date Range Filters -->
        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" 
                   name="end_date" 
                   id="end_date"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <!-- Status Filter -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" 
                    id="status"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <!-- Filter Actions -->
        <div class="md:col-span-4 flex justify-end space-x-2">
            <button type="button" 
                    onclick="applyFilters()"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                Apply Filters
            </button>
            <button type="button" 
                    onclick="resetFilters()"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                Reset
            </button>
        </div>
    </form>
</div>

<!-- Add this JavaScript at the bottom of your file -->
<script>
    function applyFilters() {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value) {
                params.append(key, value);
            }
        }

        // Redirect to the current URL with filter parameters
        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    function resetFilters() {
        // Redirect to the current URL without parameters
        window.location.href = window.location.pathname;
    }

    // Set initial values from URL parameters
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        
        // Set search value
        if (urlParams.has('search')) {
            document.getElementById('search').value = urlParams.get('search');
        }
        
        // Set date values
        if (urlParams.has('start_date')) {
            document.getElementById('start_date').value = urlParams.get('start_date');
        }
        if (urlParams.has('end_date')) {
            document.getElementById('end_date').value = urlParams.get('end_date');
        }
        
        // Set status value
        if (urlParams.has('status')) {
            document.getElementById('status').value = urlParams.get('status');
        }
    });
</script>
    <!-- Filter and Search -->
    <div class="flex items-center gap-4 mb-6">
        <p>Customer ID</p>
        <select class="p-2 rounded border border-gray-300">
            <option>All</option>
            <!-- Add Customer ID options -->
        </select>
        <select class="p-2 rounded border border-gray-300">
            <p>Restaurant ID</p>
            <option>All</option>
            <!-- Add Restaurant ID options -->
        </select>
        <select class="p-2 rounded border border-gray-300">
            <option>All</option>
            <!-- Add Status options -->
        </select>
        <select class="p-2 rounded border border-gray-300">
            <option>All</option>
            <!-- Add Rating options -->
        </select>
        <div class="flex items-center gap-2">
            <span>Show</span>
            <select class="p-2 rounded border border-gray-300">
                <option>5</option>
                <!-- Add more options as needed -->
            </select>
        </div>
        <button class="p-2 bg-purple-500 text-white rounded">
            <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a4 4 0 110-8h8a4 4 0 014 4v8a4 4 0 01-4 4H7l-4 4V7z" />
            </svg>
        </button>
        <input type="text" placeholder="Search" class="p-2 border border-gray-300 rounded w-48">
    </div>

    <!-- Reviews Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Review ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Customer ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Restaurant ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Review</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Rating</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <!-- Example row -->
                <tr>
                    <td class="px-6 py-4">REV 001</td>
                    <td class="px-6 py-4">CUST 003</td>
                    <td class="px-6 py-4">R002</td>
                    <td class="px-6 py-4">...</td>
                    <td class="px-6 py-4">
                        <!-- Replace stars with actual rating system -->
                        ⭐⭐⭐⭐
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-green-200 text-green-800 px-2 py-1 rounded-full">Approve</span>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <button class="p-1 bg-blue-500 text-white rounded">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="p-1 bg-red-500 text-white rounded">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <!-- Repeat for other rows -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        <ul class="flex items-center gap-2">
            <li><button class="p-2 rounded-full bg-gray-200">1</button></li>
            <li><button class="p-2 rounded-full bg-gray-200">2</button></li>
            <li><button class="p-2 rounded-full bg-gray-200">3</button></li>
            <li><button class="p-2 rounded-full bg-gray-200">&gt;</button></li>
        </ul>
    </div>
</div>
@endsection