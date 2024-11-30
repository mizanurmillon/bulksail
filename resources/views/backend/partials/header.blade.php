<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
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
          <li class="nav-item dropdown nav-icon-hover-bg rounded-circle">
              <a class="nav-link position-relative" href="javascript:void(0)" id="drop2" aria-expanded="false">
                  <iconify-icon icon="solar:bell-bing-line-duotone" class="fs-6"></iconify-icon>
              </a>
              <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="d-flex align-items-center justify-content-between py-3 px-7">
                      <h5 class="mb-0 fs-5 fw-semibold">Notifications</h5>
                      <span class="badge text-bg-primary rounded-4 px-3 py-1 lh-sm">5 new</span>
                  </div>
                  <div class="message-body" data-simplebar="init"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden;"><div class="simplebar-content" style="padding: 0px;">
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-danger-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-danger">
                            <iconify-icon icon="solar:widget-3-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Launch Admin</h6>
                                                      <span class="d-block fs-2">9:30 AM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">Just see the my new admin!</span>
                                              </div>
                                          </a>
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-primary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-primary">
                            <iconify-icon icon="solar:calendar-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Event today</h6>
                                                      <span class="d-block fs-2">9:15 AM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">Just a reminder that you have event</span>
                                              </div>
                                          </a>
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-secondary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-secondary">
                            <iconify-icon icon="solar:settings-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Settings</h6>
                                                      <span class="d-block fs-2">4:36 PM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">You can customize this template as you want</span>
                                              </div>
                                          </a>
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-warning-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-warning">
                            <iconify-icon icon="solar:widget-4-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Launch Admin</h6>
                                                      <span class="d-block fs-2">9:30 AM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">Just see the my new admin!</span>
                                              </div>
                                          </a>
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-primary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-primary">
                            <iconify-icon icon="solar:calendar-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Event today</h6>
                                                      <span class="d-block fs-2">9:15 AM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">Just a reminder that you have event</span>
                                              </div>
                                          </a>
                                          <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item gap-3">
                          <span class="flex-shrink-0 bg-secondary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-secondary">
                            <iconify-icon icon="solar:settings-line-duotone"></iconify-icon>
                          </span>
                                              <div class="w-75">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                      <h6 class="mb-1 fw-semibold">Settings</h6>
                                                      <span class="d-block fs-2">4:36 PM</span>
                                                  </div>
                                                  <span class="d-block text-truncate text-truncate fs-11">You can customize this template as you want</span>
                                              </div>
                                          </a>
                                      </div></div></div></div><div class="simplebar-placeholder" style="width: 0px; height: 0px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: hidden;"><div class="simplebar-scrollbar" style="height: 0px; display: none; transform: translate3d(0px, 0px, 0px);"></div></div></div>
                  <div class="py-6 px-7 mb-1">
                      <button class="btn btn-primary w-100">See All Notifications</button>
                  </div>

              </div>
          </li>
        <!-- User -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
          <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
            <div class="avatar avatar-online">
              <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}" alt class="w-px-40 h-auto rounded-circle" />
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="#">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar avatar-online">
                      <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : asset('/backend/images/user.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <span class="fw-semibold d-block">{{ auth()->user()->first_name }} {{ auth()->user()->last_name ?? '' }}</span>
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
