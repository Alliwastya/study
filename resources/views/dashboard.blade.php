<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md">
            <div class="p-6 font-bold text-purple-700 text-2xl">AdminPanel</div>
            <nav class="mt-8">
                <a href="{{ route('dashboard') }}" class="block py-3 px-6 text-gray-700 hover:bg-purple-100 {{ request()->routeIs('dashboard') ? 'bg-purple-100 font-semibold' : '' }}">
                    Dashboard
                </a>
                <a href="#" class="block py-3 px-6 text-gray-700 hover:bg-purple-100">Users</a>
                <a href="#" class="block py-3 px-6 text-gray-700 hover:bg-purple-100">Analytics</a>
                <a href="#" class="block py-3 px-6 text-gray-700 hover:bg-purple-100">Settings</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navbar -->
            <header class="bg-white shadow-md p-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-purple-700">Dashboard</h1>
                <div class="flex items-center gap-4">
                    <input type="text" placeholder="Search..." class="px-4 py-2 border rounded-lg">
                    
                    <!-- Auth User Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 px-4 py-2 border rounded-full bg-purple-600 text-white hover:bg-purple-700 focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6 space-y-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <p class="text-sm text-gray-500">Total Users</p>
                        <h2 class="text-3xl font-bold text-purple-700 mt-2">1,240</h2>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <p class="text-sm text-gray-500">Revenue</p>
                        <h2 class="text-3xl font-bold text-green-600 mt-2">$24,500</h2>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <p class="text-sm text-gray-500">New Orders</p>
                        <h2 class="text-3xl font-bold text-blue-600 mt-2">320</h2>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <p class="text-sm text-gray-500">Pending Tickets</p>
                        <h2 class="text-3xl font-bold text-red-500 mt-2">12</h2>
                    </div>
                </div>

                <!-- User Table -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 border-b font-bold text-purple-700">User List</div>
                    <table class="w-full text-left">
                        <thead class="bg-purple-50">
                            <tr>
                                <th class="p-4">Name</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Role</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t">
                                <td class="p-4">John Doe</td>
                                <td class="p-4">john@example.com</td>
                                <td class="p-4">Admin</td>
                                <td class="p-4 text-green-600 font-bold">Active</td>
                            </tr>
                            <tr class="border-t">
                                <td class="p-4">Jane Smith</td>
                                <td class="p-4">jane@example.com</td>
                                <td class="p-4">Editor</td>
                                <td class="p-4 text-yellow-500 font-bold">Pending</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white p-6 rounded-lg shadow-md grid grid-cols-2 md:grid-cols-4 gap-4">
                    <button class="bg-purple-600 text-white py-3 rounded-lg shadow hover:bg-purple-700">Add User</button>
                    <button class="bg-blue-600 text-white py-3 rounded-lg shadow hover:bg-blue-700">Export Data</button>
                    <button class="bg-green-600 text-white py-3 rounded-lg shadow hover:bg-green-700">Generate Report</button>
                    <button class="bg-red-600 text-white py-3 rounded-lg shadow hover:bg-red-700">Delete Records</button>
                </div>

                <!-- Profile Card -->
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center gap-6">
                    <img src="https://i.pravatar.cc/100" alt="Profile" class="w-20 h-20 rounded-full shadow">
                    <div>
                        <h3 class="text-xl font-bold text-purple-700">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-500">Administrator</p>
                        <a href="{{ route('profile.edit') }}" class="mt-2 inline-block bg-purple-600 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-700">Edit Profile</a>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="bg-white p-4 mt-10 text-center text-sm text-gray-400 border-t">
                    © {{ now()->year }} AdminPanel. All rights reserved.
                </footer>
            </main>
        </div>
    </div>
</x-app-layout>
