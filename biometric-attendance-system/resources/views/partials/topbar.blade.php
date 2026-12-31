<nav class="topbar d-flex align-items-center justify-content-between px-3 px-md-4">

    <div class="d-flex align-items-center gap-3">

        <button
            class="btn btn-light d-lg-none"
            type="button"
            onclick="document.getElementById('adminSidebar').classList.toggle('show')"
        >
            ☰
        </button>

        <div>
            <h6 class="mb-0 fw-bold">@yield('page_heading', 'Dashboard')</h6>
            <small class="text-muted">Dennis Osadebay University</small>
        </div>

    </div>

    <div class="dropdown">

        <button
            class="btn btn-light dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
        >
            {{ auth()->user()->name }}
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <span class="dropdown-item-text small text-muted">
                    {{ auth()->user()->email }}
                </span>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="dropdown-item text-danger" type="submit">
                        Sign Out
                    </button>
                </form>
            </li>

        </ul>

    </div>

</nav>