<nav class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-slate-900 hover:text-indigo-600 transition-colors">
            Training Institute
        </a>

        <div class="flex items-center gap-4 text-sm font-medium">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('courses.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('students.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    Students
                </a>

                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 border-l border-slate-200 pl-4">
                    <span>{{ auth()->user()->name }}</span>
                    @if(auth()->user()->role === 'admin')
                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 font-semibold text-indigo-700">Admin</span>
                    @endif
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition-colors"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
