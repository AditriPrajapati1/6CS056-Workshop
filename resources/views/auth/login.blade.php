<x-layouts.app title="Login">

    <div class="form-card">

        <h1>Login</h1>

        <p>Welcome back! Please log in to your account.</p>

        @if(session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    maxlength="255"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>

    </div>

</x-layouts.app>
