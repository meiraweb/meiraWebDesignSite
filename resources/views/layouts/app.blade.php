<!DOCTYPE html>

<html lang="pt-br">
<x-site.head />


<body style="background-image: url('imagens/capa-32x19cm.jpg')">
    <!-- Início da Navbar -->
    <x-site.navbar />
    <!-- Final da Navbar -->

    @yield('home')
    @yield('welcome')
    @yield('navbar')


    <!-- Início do footer-->
    <x-site.footer />
    <x-buttons.button_whats />
    <!-- Final do footer-->

    <!-- Modal deve ficar abaixo das novas versões dos scripts
    <x-site.modal /> -->
    <x-scripts.footer_script />
</body>

</html>
