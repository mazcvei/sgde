<header class="header custom-sticky !top-0 !w-full">
    <nav class="main-header" aria-label="Global">
        <div class="header-content">
            <div class="header-left">
                <!-- Navigation Toggle -->
                <div class="">
                    <button type="button" class="sidebar-toggle !w-100 !h-100">
                        <span class="sr-only"></span>
                        <i class="ri-arrow-right-circle-line header-icon"></i>
                    </button>
                </div>
                <!-- End Navigation Toggle -->
            </div>

            <div class="header-right">
                <div class="responsive-headernav">
                    <div class="header-nav-right">
                        <a href="{{route('document.create')}}"
                            class=" p-1 ti-btn ti-btn-secondary mr-12">
                            <i class="ti ti-file-upload text-lg"></i>
                            Subir documentos
                        </a>
                        <div class="header-profile hs-dropdown ti-dropdown" data-hs-dropdown-placement="bottom-right">


                            <button id="dropdown-profile" type="button"
                                class="hs-dropdown-toggle ti-dropdown-toggle gap-2 p-0 flex-shrink-0 h-8 w-8 rounded-full shadow-none focus:ring-gray-400 text-xs">
                                <img class="inline-block rounded-full ring-2 ring-white"
                                    src="{{asset('build/assets/img/users/1.jpg')}}" alt="Image Description">
                            </button>

                            <div class="hs-dropdown-menu ti-dropdown-menu border-0 w-[20rem]" aria-labelledby="dropdown-profile">
                                <div class="ti-dropdown-header !bg-primary flex">
                                    <div class="ltr:mr-3 rtl:ml-3">
                                        <img class="avatar shadow-none rounded-full !ring-transparent"
                                            src="{{asset('build/assets/img/users/1.jpg')}}" alt="profile-img">
                                    </div>
                                    <div>
                                        <p class="ti-dropdown-header-title !text-white">Hola {{ Auth::user()->name }}</p>
                                        <p class="ti-dropdown-header-content !text-white/50">{{ Auth::user()->role->name }}</p>
                                    </div>
                                </div>
                                <div class="mt-2 ti-dropdown-divider">
                                    <a href="{{route('profile')}}" class="ti-dropdown-item">
                                        <i class="ti ti-user-circle text-lg"></i>
                                        Perfil
                                    </a>
                                    <!-- 
                                    <a href="{{url('profile-settings')}}" class="ti-dropdown-item">
                                        <i class="ti ti-adjustments-horizontal text-lg"></i>
                                        Settings
                                    </a> -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a href="#" class="ti-dropdown-item"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="ti ti-logout text-lg"></i>
                                            Cerrar sesión
                                        </a>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>