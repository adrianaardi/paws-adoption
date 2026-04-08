<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center fw-bold" href="/">
            <img src="{{ asset('images/paws-logo.jpg') }}" alt="PAWS Logo" style="height: 60px;" class="me-2">
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">

                @auth
                    <!-- Admin-only -->
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="/profiles">Profiles</a></li>
                    @endif

                    <!-- Staff/Admin Dashboard Homepage -->
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/inventory">Inventory</a></li>
                    <li class="nav-item"><a class="nav-link" href="/adoptions">Adoptions</a></li>
                    <li class="nav-item"><a class="nav-link" href="/animals">Animals</a></li>
                    <li class="nav-item"><a class="nav-link" href="/donations">Donations</a></li>
                    @if(auth()->user()->role === 'staff')
                    <li class="nav-item"><a class="nav-link" href="/profile">Profile</a></li>
                @endif
                
                    <li class="nav-item">
                        <form method="POST" action="/logout" class="d-inline">
                            @csrf
                            <button type="submit" class="btn nav-link border-0 bg-transparent">Logout</button>
                        </form>
                    </li>
                @else
                    <!-- Public Visitors -->
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/animals">Animals</a></li>
                    <li class="nav-item"><a class="nav-link" href="/donate">Donate</a></li>
                    <li class="nav-item"><a class="nav-link" href="/login">Sign In</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
