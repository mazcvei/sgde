        <aside class="app-sidebar" id="sidebar">


            <div class="main-sidebar-header">
                <h3 class="text-center text-white">SGDE</h3>
            </div>
            <div class="main-sidebar " id="sidebar-scroll">


                <!-- Start::nav -->
                <nav class="main-menu-container nav nav-pills flex-column sub-open">
                    <div class="slide-left" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                            height="24" viewBox="0 0 24 24">
                            <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                        </svg></div>
                    <ul class="main-menu">



                        <li class="slide">
                            <a href="{{route('home')}}" class="side-menu__item">
                                <i class="ri-home-8-line side-menu__icon"></i>
                                <span class="side-menu__label">Dashboard</span>

                            </a>
                        </li>

                        @if (is_admin())
                         <li class="slide">
                            <a href="{{route('employees.index')}}" class="side-menu__item">
                                <i class="ri-team-line side-menu__icon"></i>
                                <span class="side-menu__label">Empleados</span>
                            </a>
                        </li>
                        <li class="slide">
                            <a href="{{route('documents.index')}}" class="side-menu__item">
                                <i class="ri-file-list-line side-menu__icon"></i>
                                <span class="side-menu__label">Documentos</span>
                            </a>
                        </li>
                       
                        <li class="slide">
                            <a href="{{route('departaments.index')}}" class="side-menu__item">
                                <i class="ri-community-line side-menu__icon"></i>
                                <span class="side-menu__label">Departamentos</span>
                            </a>
                        </li>
                        <li class="slide">
                            <a href="{{route('categories.index')}}" class="side-menu__item">
                                <i class="ri-folders-line side-menu__icon"></i>
                                <span class="side-menu__label">Categorías</span>
                            </a>
                        </li>
                        @else
                        <li class="slide">
                            <a href="{{route('documents.my')}}" class="side-menu__item">
                                <i class="ri-file-list-line side-menu__icon"></i>
                                <span class="side-menu__label">Mis documentos</span>
                            </a>
                        </li>
                        @endif





                    </ul>
                    <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                            height="24" viewBox="0 0 24 24">
                            <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                        </svg></div>
                </nav>
                <!-- End::nav -->

            </div>


        </aside>