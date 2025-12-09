<!DOCTYPE html>
<html lang="PT-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Os melhores Sorvetes e picolés do Rio de Janeiro com diversos sabores para você deliciar. Vendas no atacado e no varejo.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Soverteria Tropical | Picolés e Sorvetes. Vendas no atacado e Varejo">
    <meta property="og:description"
        content="Os melhores Sorvetes e picolés do Rio de Janeiro com diversos sabores para você deliciar. Vendas no atacado e no varejo.">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <link rel="shortcut icon" href="<?php echo e(asset('images/home/ico-tropical.jpg')); ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <title>Soverteria Tropical | Picolés e Sorvetes. Vendas no atacado e Varejo</title>
</head>

<body id="home">
    <nav class="navbar navbar-expand-md bg-top nav-top fixed-top" id="bg-nav">

        <a class="navbar-brand" href="#" id="img-nav"><img src="<?php echo e(asset('images/home/logo-brand.png')); ?>"
                alt="Sorvereria Tropical" class=""></a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
            <span><i class="fas fa-bars text-white"></i></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
            <ul class="navbar-nav bg-change-nav">
                <li class="nav-item">
                    <a class="nav-link menu-ativo" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#sobre">Sobre</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#produtos">Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contatos">Contatos</a>
                </li>
            </ul>
        </div>
    </nav>
    <header class="container-fluid header">
        <div class="row">
            <div class="col-lg-8 col-md-12">

                <div class="title-header">
                    <img src="<?php echo e(asset('images/home/logo-tropical.png')); ?>" alt="Sorveteria Tropical"
                        class="img-fluid mx-auto d-block">
                    <h1>A melhor <span>sorveteria</span> da região!!</h1>
                    <h2>Venha se deliciar com o melhor sorvete da região!</h2>
                </div>
                <div class="group-btn">
                    <a class="btn btn-yellow"
                        href="https://wa.me/5521984868667"
                        target="_blank">
                        Faça seu pedido </a>
                    <a href="#sobre" class="btn btn-outline-yellow">Conheça</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div id="main-carousel" class="carousel slide main-carousel" data-ride="carousel" data-touch="true">

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?php echo e(asset('images/home/picoles/picoles-sabores-recheados.png')); ?>"
                                class="img-fluid mx-auto d-block" alt="Picolé">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo e(asset('images/home/acai/copo-acai.png')); ?>"
                                class="img-fluid mx-auto d-block" alt="Açaí">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo e(asset('images/home/pote-sorvetes/copo-sorvete-250.png')); ?>"
                                class="img-fluid mx-auto d-block" alt="Copo de Sorvete">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo e(asset('images/home/pote-sorvetes/potes-sorvetes.png')); ?>"
                                class="img-fluid mx-auto d-block" alt="Pote de Sorvete">
                        </div>
                    </div>

                    <a class="carousel-control-prev" href="#main-carousel" data-slide="prev">
                        <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left"></i></span>
                    </a>
                    <a class="carousel-control-next" href="#main-carousel" data-slide="next">
                        <span class="carousel-control-next-icon"><i class="fas fa-arrow-right"></i></span>
                    </a>

                </div>
            </div>
        </div>
    </header>

    <section class="container-fluid sobre" id="sobre">
        <div class="row">
            <div class="col-md-12">
                <h2>Sobre a Sorveteria Tropical</h2>
            </div>
            <div class="col-lg-7 col-md-12 mt-4">
                <div class="info-sobre">
                    <p class="">
                        A SORVETERIA TROPICAL foi pioneira na cidade, sempre apostando em bom atendimento e produtos de
                        qualidade a preço justo.
                    </p>
                    <p class="">
                        Assim garantimos que cada cliente tenha uma experiência única ao saborear qualquer um de nossos
                        produtos, afinal de contas, além do rigoroso processo de qualidade, tudo é feito com muito
                        carinho.
                    </p>
                    <p class="">
                        A SORVETERIA TROPICAL conta com uma variedade de sorvetes e picolés, e se atualiza
                        constantemente. Garantindo assim constantes novidades a todos os clientes.
                    </p>
                    <p class="">
                        Vale ainda destacar, que há um atendimento diferenciado para nossos clientes de atacado. Não é a
                        toa que já temos diversos revendedores autorizados não somente na baixada Fluminense como também
                        no centro do Rio de Janeiro e até mesmo no interior.
                    </p>
                    <p class="">
                        Na SORVETERIA TROPICAL é assim, produtos de qualidade a preço justo. Bom atendimento e inovação
                        constante
                    </p>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 d-flex justify-content-center align-items-center">
                <div id="main-carousel" class="carousel slide carousel-fade" data-ride="carousel" data-touch="true">

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?php echo e(asset('images/loja/sorveteria-tropical-3.jpeg')); ?>" class="img-fluid"
                                alt="Foto da Empresa">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo e(asset('images/loja/sorveteria-tropical-5.jpeg')); ?>" class="img-fluid"
                                alt="Foto da Empresa">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo e(asset('images/loja/sorveteria-tropical-7.jpeg')); ?>" class="img-fluid"
                                alt="Foto da Empresa">
                        </div>
                        
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid produtos" id="produtos">
        <div class="row">
            <div class="col-lg-12">
                <h2>Conheça os Nossos Produtos</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <p>Clique na foto para mais informações.</p>
                <div class="swiper-container">
                    <!-- Additional required wrapper -->
                    <div class="swiper-wrapper">
                        <!-- Slides -->
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Açaí</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/acai/pote-acai-com-banana.png')); ?>"
                                        alt="Pote de açaí com banana" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#acai">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Picolés</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/picoles/picoles-sabores-tradicionais.png')); ?>"
                                        alt="Picolés" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#picoles">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Sorvete</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/pote-sorvetes/potes-sorvetes.png')); ?>"
                                        alt="Pode de sorvetes" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#sorvetes">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Guaraná</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/guaranas/guarana_290ml.png')); ?>"
                                        alt="Guaraná" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#guarana">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Mate</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/mates/mate_290ml.png')); ?>"
                                        alt="Mates" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#mate">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="content">
                                <h3>Coberturas</h3>
                                <div class="content-produto mt-4">
                                    <img src="<?php echo e(asset('images/home/coberturas/coberturas_diversas.png')); ?>"
                                        alt="Coberturas" class="img-fluid mx-auto d-block">
                                    <div class="inner-content">
                                        <button type="button" class="btn btn-green" data-toggle="modal"
                                            data-target="#cobertura">
                                            Veja Mais
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- If we need navigation buttons -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>

                    <!-- If we need scrollbar -->
                    <div class="swiper-scrollbar"></div>
                </div>
            </div>
        </div>

    </section>

    <section class="container-fluid contatos" id="contatos">

        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.modals-email','data' => []]); ?>
<?php $component->withName('modals-email'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

        <div class="row">
            <div class="col-lg-12">
                <h2>Entre em contato</h2>
            </div>
            <div class="col-lg-6 mt-4">
                <form id="contactForm" name="sentMessage" novalidate="novalidate">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="nome">Nome Completo* :</label>
                        <input type="text" class="form-control" id="nome" placeholder="Digite seu nome: *" name="nome"
                            required>
                        <div class="valid-feedback">Válido.</div>
                        <div class="invalid-feedback">
                            Por favor, preencha este campo.
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email* :</label>
                        <input type="email" class="form-control" id="email" placeholder="Digite seu email: *"
                            name="email" required>
                        <div class="valid-feedback">Válido.</div>
                        <div class="invalid-feedback">
                            Por favor, preencha este campo.
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone* :</label>
                        <input type="tel" class="form-control" id="telefone" placeholder="Digite seu Telefone: *"
                            name="telefone" required>
                        <div class="valid-feedback">Válido.</div>
                        <div class="invalid-feedback">
                            Por favor, preencha este campo.
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mensagem">Mensagem* :</label>
                        <textarea class="form-control" rows="5" id="mensagem" style="height: 180px;" name="mensagem"
                            required></textarea>
                        <div class="valid-feedback">Válido.</div>
                        <div class="invalid-feedback">
                            Por favor, preencha este campo.
                        </div>
                    </div>

                    <div id="success"></div>
                    <button id="sendMessageButton" type="submit" class="btn btn-green rounded-lg">Enviar</button>
                </form>
            </div>
            <div class="col-lg-6">
                <iframe class="map"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58883.28656291!2d-43.50037388945903!3d-22.720605348921442!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9968eb54baea51%3A0xccd2f04abf6c5089!2sSorveteria%20Tropical!5e0!3m2!1spt-BR!2sbr!4v1605804480628!5m2!1spt-BR!2sbr"
                    frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-lg-12">
                <h3>Endereços das nossas lojas</h3>
            </div>
        </div>
        <div class="row mt-5 px-3 d-flex justify-content-center">
            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Miguel Couto:</h4>
                        <p class="mt-4">Rua Cameron, Nº 235</p>
                        <p>Nova Iguaçu - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 2886-1848</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>

            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Miguel Couto:</h4>
                        <p class="mt-4">Estrada do Iguaçu, Nº 233</p>
                        <p>Nova Iguaçu - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 2886-2253</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>

            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Vila de Cava:</h4>
                        <p class="mt-4">Rua Mario, Nº 37, Loja 2</p>
                        <p>Nova Iguaçu - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 98486-8664</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Vila Operaria:</h4>
                        <p class="mt-4">Estrada Deputado Darcilio Aryes Raunhetti, Nº 816</p>
                        <p>Nova Iguaçu - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 2667-2632</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Centro Nova Iguaçu:</h4>
                        <p class="mt-4">Rua José Hipólito, Nº 216</p>
                        <p>Nova Iguaçu - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 2668-0854</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-md-6 mb-3">
                <div class="endereco">
                    <div>
                        <h4>Unidade Heliópolis:</h4>
                        <p class="mt-4">Rua Taperoa, 20, Próx. a praça de Heliópolis e ao lado da igreja Cristã Maranata</p>
                        <p>Belford Roxo - Rio de Janeiro</p>
                        <h4>Telefone:</h4>
                        <p class="mt-4">(21) 98987-6297</p>
                    </div>
                    <div class="separador"></div>
                </div>
            </div>


        </div>
    </section>

    <footer class="container-fluid footer">
        <div class="row d-flex justify-content-between">
            <div class="col-lg-5">
                <h5>Sobre a Empresa</h5>
                <p>A SORVETERIA TROPICAL conta com uma variedade de sorvetes e picolés, e se atualiza constantemente.
                    Garantindo assim constantes novidades a todos os clientes.</p>
            </div>
            <div class="col-lg-3">
                <h5>Redes Sociais</h5>
                <ul class="nav">
                    <li class="nav-item social-item">
                        <a href="https://www.facebook.com/Sorveteria-Tropical-467731233426564/" class="social-link"
                            class="social-link">
                            <img src="<?php echo e(asset('images/home/facebook.png')); ?>" alt="">
                        </a>
                    </li>
                    <li class="nav-item social-item">
                        <a href="https://instagram.com/jjsorveteriatropical?igshid=1c9gjbglftn1j">
                            <img src="<?php echo e(asset('images/home/instagram.png')); ?>" alt="">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="acai">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Açaí</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-acai" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/acai/copo-acai.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Açai">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Copo de Açai 250ml</h3>
                                    <p>Sabores: Banana</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/acai/pote-acai-15-litros.jpeg')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de açaí com banana"
                                        style="max-width: 50%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Pote de Açaí 1,5 Litros</h3>
                                    <p>Sabores: Banana com Leitinho e Morango com Leitinho</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/acai/pote-acai-com-banana.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de açaí com banana">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Pote de Açaí 2 Litros</h3>
                                    <p>Sabores: Banana, Morango e Natural</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/acai/caixa-acai-10L.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de açaí" style="max-width: 40%">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Caixa de 5Litros e 10Litros Tradicional</h3>
                                    <p>Sabores: Natural, Morango, Banana, Maracujá e Cupuaçu</p>
                                    <h3>Caixa de 5Litros e 10Litros Premium</h3>
                                    <p>Sabores: Banana com Leitinho, Morango com Leitinho, Pasta de Amemdoim e
                                        Ovomaltine</p>
                                </div>
                            </div>

                        </div>

                        <a class="carousel-control-prev" href="#slide-acai" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-acai" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="picoles">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Picolés</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-picoles" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/picoles/picoles-sabores-tradicionais.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Picolés sabores Tradicionais">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Picolés Sabores Tradicionais</h3>
                                    <p>Sabores: Abacaxi, Amendoim, Blue Ice, Chocolate, Coco, Flocos, Gioaba, Graviola,
                                        Leite Condençado, Limão, Manga, Maracujá, Milho Verde, Morango, Queijo, Tapioca
                                        e Uva.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/picoles/picoles-sabores-recheados.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Picolé Rechados">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Picolés Recheados</h3>
                                    <p>Sabores: Açaí com leite condensado, Maracujá com leite condensado e Queijo com
                                        Goiabada.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/picoles/picoles-skimos.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Picolés Skimo">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Picolés Skimos</h3>
                                    <p>Sabores: Brigadeiro, Chocolate branco, Coco, Maracujá, Morango, Nata e Pé de
                                        moleque.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/picoles/picole-acai.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Picolés de Açaí" style="max-width: 35%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Picolés de Açaí</h3>
                                    <p>Sabores: Banana e Morango.</p>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#slide-picoles" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-picoles" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="sorvetes">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Sorvete</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-sorvetes" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/pote-sorvetes/copinho-copao.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de sorvete de abacaxi"
                                        style="max-width: 80%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Copão e Copinho de Sorvete</h3>
                                    <p>Sabores: Abacaxi, Brigadeiro, Chocolate branco, Chocolate preto, Coco, Creme,
                                        Flocos, Maracujá, Morango, Napolitano, Passas, Salada de Frutas, Sundae, Torta
                                        Alemã.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/pote-sorvetes/pote-sorvete-15-litros.jpeg')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de sorvete 1,5 Litros"
                                        style="max-width: 50%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Pote de Sorvete 1,5 Litros</h3>
                                    <p>Sabores: Bombom, Iogurte Grego de Frutas Vermelhas, Ninho Trufado, Morango
                                        Trufado, Tapioca c/ Coco.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/pote-sorvetes/potes-sorvetes.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de sorvete de brigadeiro">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Pote de Sorvete 2 Litros</h3>
                                    <p>Sabores: Abacaxi, Brigadeiro, Chocolate preto, Coco, Creme, Flocos, Iogurte
                                        Grego, Maracujá, Morango, Napolitano, Passas, Super Trocipal, Sundae, Torta
                                        Alemã</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/pote-sorvetes/caixa-sorvetes-10L.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Pote de sorvete de coco" style="max-width: 35%">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Caixa de 5Litros e 10Litros Tradicional</h3>
                                    <p>Sabores: Abacaxi, Blue Ice, Brigadeiro, Chiclete, Chocolate branco, Chocolate
                                        preto, Chocomenta, Coco, Creme, Flocos, Iogurte Grego de Frutas Amarelas,
                                        Maracujá, Morango, Napolitano, Passas, Romeu e Julieta, Salada de frutas e Torta
                                        Alemã</p>
                                    <h3>Caixa de 5Litros e 10Litros Premium</h3>
                                    <p>Sabores: Bombom, Cupuaçu, Doce de Leite, Ferreo Rocher, Floresta Negra, Iogurte
                                        Grego de Frutas Vermelhas, Morango Trufado, Ninho com Frutas Vermelhas, Ninho
                                        Trufado, Nutella, Ovomaltine, Tapioca com coco, Torta de Limão.</p>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#slide-sorvetes" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-sorvetes" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="guarana">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Guaraná Natual</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-guarana" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/guaranas/guarana_290ml.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Guaraná 290ml"
                                        style="max-width: 80%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Guaraná 290ml</h3>
                                    <p></p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/guaranas/guarana_1L.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Guaraná 1 Litro"
                                        style="max-width: 50%;">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Guaraná 1 Litro</h3>
                                    <p></p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/guaranas/guarana_5L.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Guaraná 5 Litros">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Guaraná 5 Litros</h3>
                                    <p></p>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#slide-guarana" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-guarana" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="mate">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Mate</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-mate" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/mates/mate_290ml.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Mate 290ml" style="max-width: 35%">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Mate 290ml</h3>
                                    <p></p>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#slide-mate" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-mate" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="cobertura">
        <div class="modal-dialog">
            <div class="modal-content ">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Coberturas</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div id="slide-cobertura" class="carousel slide" data-ride="carousel" data-touch="true">

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="carousel-img">
                                    <img src="<?php echo e(asset('images/home/coberturas/coberturas_diversas.png')); ?>"
                                        class="img-fluid mx-auto d-block" alt="Coberturas" style="max-width: 70%">
                                </div>
                                <div class="carousel-caption">
                                    <h3>Coberturas</h3>
                                    <p></p>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#slide-cobertura" data-slide="prev">
                            <span class="carousel-control-prev-icon"><i class="fas fa-arrow-left text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>
                        <a class="carousel-control-next" href="#slide-cobertura" data-slide="next">
                            <span class="carousel-control-next-icon"><i class="fas fa-arrow-right text-success"
                                    style="font-size: 2rem;"></i></span>
                        </a>

                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    <a class="nav-link whatsapp"
        href="https://wa.me/5521984868667"
        target="_blank">
        <img src="<?php echo e(asset('images/home/whatsapp.png')); ?>" alt="">
    </a>

    <script src="https://kit.fontawesome.com/4783fe1c33.js" crossorigin="anonymous"></script>

    <!-- Bootstrap core JS-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

    <!-- Plugin Jquery-->

    <script src="https://unpkg.com/swiper/swiper-bundle.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="<?php echo e(asset('js/phone-mask.js')); ?>"></script>
    <script src="<?php echo e(asset('js/contato.js')); ?>"></script>
    <script src="<?php echo e(asset('js/script.js')); ?>"></script>
</body>

</html>
<?php /**PATH /Users/usuario/Documents/aplicativo-tropical/resources/views/index.blade.php ENDPATH**/ ?>