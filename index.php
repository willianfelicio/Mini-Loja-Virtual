<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Loja Virtual</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">

</head>

<body>

    <!--CABEÇALHO-->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand">Mini Loja</a>

            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Pesquisar Produto">

                <button class="btn btn-outline-light">Buscar</button>

            </form>
            <a href="./pages/login.php" class="btn btn-light ms-3">Login</a>
        </div>
    </nav>

    <!--BANNER-->

    <div class="container mt-4">

        <div class="p-5 text-center bg-light rounded">

            <h1>Bem Vindo a Mini Loja Virtual</h1>
            <p>Conheça nosso produtos</p>

        </div>
    </div>

    <!--PRODUTOS-->

    <div class="container mt-5">
        <h2>Produtos em Destaque</h2>

        <div class="row">

            <div class="col-md-3">

                <div class="card">

                    <img src="img/pc gamer.jpg" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title">PC Gamer</h5>

                        <p class="card-text">R$ 2.000,00</p>

                        <button class="btn btn-primary">Comprar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">

                <div class="card">

                    <img src="img/mouse.jpg" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title">Mouse</h5>

                        <p class="card-text">R$ 79,90</p>

                        <button class="btn btn-primary">Comprar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">

                <div class="card">

                    <img src="img/headset.jpg" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title">Headset</h5>

                        <p class="card-text">R$ 199,90</p>

                        <button class="btn btn-primary">Comprar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">

                <div class="card">

                    <img src="img/controle.jpg" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title">Controle</h5>

                        <p class="card-text">R$ 149,90</p>

                        <button class="btn btn-primary">Comprar</button>
                    </div>
                </div>
            </div>


        </div>

    </div>

    <!--RODAPÉ-->

    <footer class="bg-dark text-white text-center p-3 mt-5">
        Mini Loja Virtual © 2026
    </footer>
</body>

</html>