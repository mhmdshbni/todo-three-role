<nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">
                {{-- LOGO --}}
                <div class="shrink-0 flex items-center text-lg font-bold text-gray-700 dark:text-gray-200">
                    Todo App
                </div>

                {{-- ROLE-BASED MENU --}}
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

                    {{-- ADMIN MENU --}}
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link href="{{ route('user/index') }}" :active="request()->routeIs('users*')">
                            Manage Users
                        </x-nav-link>

                        <x-nav-link href="{{ route('todos/index') }}" :active="request()->routeIs('todos*')">
                            Manage Todos
                        </x-nav-link>
                    @endif

                    {{-- MANAGER MENU --}}
                    @if(Auth::user()->role === 'manager')
                        <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('manager.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link href="{{ route('manager.todos.index') }}" :active="request()->routeIs('manager.todos.*')">
                            All Todos
                        </x-nav-link>

                        <x-nav-link href="{{ route('manager.users.index') }}" :active="request()->routeIs('manager.users.*')">
                            All Users
                        </x-nav-link>
                    @endif

                    {{-- USER MENU --}}
                    @if(Auth::user()->role === 'user')
                        <x-nav-link href="{{ route('user.dashboard') }}" :active="request()->routeIs('user.dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link href="{{ route('user.todos.index') }}" :active="request()->routeIs('user.todos.*')">
                            My Todos
                        </x-nav-link>
                    @endif
                </div>
            </div>

            {{-- SETTINGS + LOGOUT --}}
            <div class="hidden sm:flex sm:items-center sm:ml-6">

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center text-sm font-medium text-gray-500">
                            {{ Auth::user()->name }}

                            <svg class="ml-1 -mr-1 h-4 w-4" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a..." />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link href="{{ route('profile.edit') }}">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link onclick="this.closest('form').submit()">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

            </div>

        </div>
    </div>
</nav>
