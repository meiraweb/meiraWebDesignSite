<nav class="navbar navbar-expand-lg bg-black">
    <div class="container">
        <div class="col-md-2 box_img_navbar">
            <a class="navbar-brand" href="#"><img class="img_navbar"
                    src="{{ asset('storage/imagens/logotipo/armeiraLogo.png') }}" /></a>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                <li class="nav-item">
                    <a class=" nav_link_text nav-link active" aria-current="page" href=" {{ route('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link_text" aria-current="page" href=" {{ route('sobre_a_empresa') }}">A
                        Empresa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link_text" aria-current="page" href=" {{ route('produto_sites') }}">Sites</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link_text" style="color:red;"
                        href=" {{ route('produto_hospedagem') }}">Hospedagem</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Nossos serviços
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item text-red" href="produto_sites">Site institucional</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('produto_site_dinamico') }}">Site com Painel
                                Admin</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('produto_hospedagem') }}">Hospedagem de sites</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('produto_manutencao') }}">Manutenção de sites</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav_link_text" style="color:black;" href=" {{ route('contato') }}">Contato</a>
                </li>
            </ul>
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>
