<aside class="w-64 bg-white border-r border-gray-100 min-h-screen flex flex-col">
    <!-- Optional Logo/Header Area -->
    <div class="flex items-center justify-center h-16 border-b border-gray-100">
        <span class="text-xl font-bold text-gray-800">OSA Admin</span>
    </div>

    <!-- Sidebar Links -->
    <nav class="flex-1 px-4 py-6 space-y-2">
        
        <!-- Dashboard Button -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 hover:text-gray-900 transition-colors">
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Student List Button -->
        <a href="{{ route('students.index') }}" 
        class="flex items-center px-4 py-3 {{ request()->routeIs('students.*') ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100' }} rounded-lg transition-colors">
            <span class="font-medium">Student list</span>
        </a>

        <!-- Offense Type Button -->
        <a href="#" 
           class="flex items-center px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-colors">
            <span class="font-medium">Offense type</span>
        </a>

    </nav>
</aside>