
<style>
    .unread {
    background-color: #f8f9fa; /* Light background for unread */
}

.read {
    background-color: #dde2e7; /* Darker background for read */
    color: white; /* Darker background for read */
}

.unread a {
    font-weight: bold;
}

.read a {
    font-weight: normal;
}

</style>









<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <!-- Search -->
        {{--  <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
          <i class="bx bx-search fs-4 lh-0"></i>
          <input
            type="text"
            class="form-control border-0 shadow-none"
            placeholder="Search..."
            aria-label="Search..."
          />
        </div>
      </div>  --}}
        <!-- /Search -->


        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- User -->
            {{-- <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar">
                        <img src="{{ asset('/backend/images/notification-alert.svg') }}" alt
                            class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    @foreach (auth()->user()->notifications as $notification)
                        <li class="{{ $notification->read_at ? 'read' : 'unread' }}"
                            data-notification-id="{{ $notification->id }}">
                            <a class="dropdown-item" href="{{ route('business.show',$notification->data['user_id'] ) }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}"
                                                alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        @php
                                            $user = App\Models\User::find($notification->data['user_id']);
                                        @endphp
                                        <span class="fw-semibold d-block">{{ $user->first_name }}
                                            {{ $user->last_name }}</span>
                                        <small class="text-muted">{{ $notification->data['message'] }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @if (!$loop->last)
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </li> --}}

            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar">
                        <img src="{{ asset('/backend/images/notification-alert.svg') }}" alt
                            class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- "Mark All as Read" button -->
                    <li>
                        <button id="markAllAsRead" class="dropdown-item text-muted">
                            Mark All as Read
                        </button>
                    </li>

                    <li>
                        <div class="dropdown-divider"></div>
                    </li>

                    @foreach (auth()->user()->notifications as $notification)
                        <li class="{{ $notification->read_at ? 'read' : 'unread' }}" data-notification-id="{{ $notification->id }}">
                            <a class="dropdown-item" href="{{ route('business.show',$notification->data['user_id']) }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}"
                                                alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        @php
                                            $user = App\Models\User::find($notification->data['user_id']);
                                        @endphp
                                        <span class="fw-semibold d-block">{{ $user->first_name }} {{ $user->last_name }}</span>
                                        <small class="text-muted">{{ $notification->data['message'] }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @if (!$loop->last)
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </li>








            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}"
                            alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}"
                                            alt class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block">{{ auth()->user()->first_name }}
                                        {{ auth()->user()->last_name ?? '' }}</span>
                                    <small class="text-muted">Admin</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="bx bx-user me-2"></i>
                            <span class="align-middle">My Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('system.index') }}">
                            <i class="bx bx-cog me-2"></i>
                            <span class="align-middle">Settings</span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button class="dropdown-item" type="submit">
                                <i class="bx bx-power-off me-2"></i>
                                <span class="align-middle">Log Out</span>
                            </button>

                        </form>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>

    </div>
</nav>
