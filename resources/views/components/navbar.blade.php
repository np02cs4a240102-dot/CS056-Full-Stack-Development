<nav class="topnav">
    <a class="brand" href="{{ url('/') }}">Training Institute</a>

    <div class="links">
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <span class="who">
                {{ auth()->user()->name }}
                @if(auth()->user()->role === 'admin')
                    <span class="badge admin">admin</span>
                @endif
            </span>

            <form class="inline-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="link-button" type="submit">Log out</button>
            </form>
        @else
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>
