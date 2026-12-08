@extends('layouts.merge.site')
@section('titulo', "Projecto Angola Online")
@section('content')

<section class="container-fluid">
     <div id="hero_inner_page" class="mt-3">
       <h4>Projecto Angola Online</h4>
    </div>
</section>

<section class="container">

    <div class="my-5" id="ngola_digital_header">
        <a href="{{ route("site.socialProjects") }}"> <i class="bi bi-arrow-left"></i> Voltar para Projectos Sociais</a>
    </div>


    <div class="row d-flex align-items-center mt-5">
        <div id="text_section" class="col-lg-6 col-md-12 col-sm-12">
            <span>Conectividade Pública Gratuita</span>
            <h4>Projecto Angola Online</h4>
            <p>Rede nacional de pontos de acesso Wi-Fi gratuitos em praças, jardins, instituições de ensino
                e espaços públicos, democratizando o acesso à internet para todos os cidadãos.</p>
               <span class="span_item"> <i class="bi bi-wifi"></i> Wi-fi gratuito</span>
               <span class="span_item"> <i class="bi bi-tree"></i> Espaços públicos</span>
        </div>

        <div id="image_section" class="col-lg-6 col-md-12 col-sm-12">
            <img src="/site/assets/images/angola-online.png" />
        </div>

        <hr class="my-5">
    </div>

    <div class="row">
        <div id="information" class="col-lg-8 col-md-12 col-sm-12">
            <h4>Sobre o Projecto</h4>
            <div>

                <p>
                    O Angola Online é o programa do INFOSI concebido para ampliar a conectividade pública <br/>
                    em zonas urbanas e periurbanas. Ao instalar pontos de acesso sem fios em locais <br/>
                     de grande circulação, o projecto elimina barreiras económicas de acesso à informação, à <br/>
                      pesquisa académica e aos serviços públicos digitais. <br/>
                </p>

                <p>
                    Qualquer cidadão com um telemóvel, tablet ou computador portátil pode ligar-se à rede <br/>
                     nas zonas abrangidas, promovendo a inclusão social e o uso quotidiano das tecnologias de informação.
                </p>

            </div>

            <h4>Como funciona na prática</h4>

            <div class="row g-2" id="cards_item">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="cards_item">
                        <i class="bi bi-router"></i>
                    <h5>Zonas de Cobertura</h5>
                    <p>
                        Instalação de pontos Wi-Fi em praças centrais, parques, bibliotecas e recintos escolares.
                    </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="cards_item">
                        <i class="bi bi-pc-display"></i>
                    <h5>Ligação Imediata</h5>
                    <p>
                        Acesso aberto sem necessidade de subscrição paga, compatível com qualquer dispositivo Wi-Fi.
                    </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                   <div class="cards_item">
                     <i class="bi bi-book"></i>
                    <h5>Apoio ao Estudo</h5>
                    <p>
                        Facilita a consulta de conteúdos educativos, portais governamentais e comunicação diária.
                    </p>

                   </div>
                </div>

            </div>

            <div id="card_objectives">
                <h4>Principais Objectivos</h4>
                <ul>
                    <li> <i class="bi bi-check-circle"></i> Democratizar o acesso gratuito à internet em espaços públicos de convívio e aprendizagem.</li>
                    <li> <i class="bi bi-check-circle"></i> Apoiar estudantes e investigadores no acesso a bibliotecas digitais e recursos académicos.</li>
                    <li> <i class="bi bi-check-circle"></i> Aproximar os cidadãos dos serviços públicos electrónicos disponibilizados pelo Estado.</li>
                </ul>
            </div>

        </div>

        <div class="col-lg-4 col-md-12 col-sm-12">
            <div id="ficha_project">

                <div>
                <h4>Ficha do projecto</h4>
                <small>Entidade promotora</small>
                <span>INFOSI</span>
                <hr>
            </div>

             <div>
                <small>Público-alvo</small>
                <span>Cidadãos em geral e estudantes</span>
                <hr>
            </div>

            <div>
                <small>Locais de cobertura</small>
                <span>Praças, jardins e espaços públicos</span>
                <hr>
            </div>

             <div>
                <small>Custo de utilização</small>
                <span>Totalmente gratuito</span>
            </div>



            <div class="white_space">
                <small>Como ligar-se</small>
                <p>
                    Active o Wi-Fi do seu dispositivo numa zona sinalizada Angola Online e seleccione a rede pública para iniciar a navegação.
                </p>
            </div>
             </div>

            <div id="card_white">
                <span>Outro projecto social</span>
                <h5>Projecto N'gola Digital</h5>
                <p>Conheça o programa de formação tecnológica gratuita para jovens e comunidades.</p>
                <a href="{{ route("site.ngolaDigital") }}">Ver detalhes do N'gola Digital <i class="bi bi-arrow-right"></i> </a>
            </div>
        </div>
    </div>

</section>

@endsection
