@extends('layouts.merge.site')
@section('titulo', "Projecto N'gola Digital")
@section('content')

<section class="container-fluid">
     <div id="hero_inner_page" class="mt-3">
       <h4>Projecto N'gola Digital</h4>
    </div>
</section>

<section class="container">

    <div class="my-5" id="ngola_digital_header">
        <a href="{{ route("site.socialProjects") }}"> <i class="bi bi-arrow-left"></i> Voltar para Projectos Sociais</a>
    </div>


    <div class="row d-flex align-items-center mt-5">
        <div id="text_section" class="col-lg-6 col-md-12 col-sm-12">
            <span>Capacitação e Literacia Digital</span>
            <h4>Projecto N'gola Digital</h4>
            <p>Iniciativa nacional do INFOSI dedicada à formação tecnológica gratuita de
               jovens, estudantes e comunidades, fortalecendo as competências digitais em Angola.</p>
               <span class="span_item"> <i class="bi bi-mortarboard-fill"></i> Formação gratuita</span>
               <span class="span_item"><i class="bi bi-geo-alt"></i> Âmbito provincial</span>
        </div>

        <div id="image_section" class="col-lg-6 col-md-12 col-sm-12">
            <img src="/site/assets/images/ngola_digital.jpg" />
        </div>

        <hr class="my-5">
    </div>

    <div class="row">
        <div id="information" class="col-lg-8 col-md-12 col-sm-12">
            <h4>Sobre o Projecto</h4>
            <div>

                <p>
                    O Projecto N'gola Digital nasce da missão do INFOSI de reduzir a infoexclusão e preparar <br/>
                cidadãos para os desafios da economia digital. Através de sessões práticas presenciais e <br/>
                módulos orientados para o mercado, o programa oferece acesso estruturado a <br/>
                ferramentas informáticas e conhecimentos técnicos essenciais.
                </p>

                <p>
                    As acções são dinamizadas em articulação com centros comunitários, escolas e <br/>
                departamentos provinciais, garantindo que jovens fora dos grandes centros urbanos <br/>
                tenham as mesmas oportunidades de aprendizagem.
                </p>

            </div>

            <h4>Eixos de actuação</h4>

            <div class="row g-2" id="cards_item">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="cards_item">
                        <i class="bi bi-laptop"></i>
                    <h5>Literacia Digital</h5>
                    <p>
                        Domínio de ferramentas de produtividade, navegação segura e utilização de serviços públicos digitais.
                    </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="cards_item">
                        <i class="bi bi-code"></i>
                    <h5>Competências TIC</h5>
                    <p>
                        Introdução à lógica de programação, criação de conteúdos digitais e fundamentos de redes.
                    </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                   <div class="cards_item">
                     <i class="bi bi-people"></i>
                    <h5>Inclusão Comunitária</h5>
                    <p>
                        Acções itinerantes e oficinas abertas em escolas, associações juvenis e espaços municipais.
                    </p>

                   </div>
                </div>

            </div>

            <div id="card_objectives">
                <h4>Principais Objectivos</h4>
                <ul>
                    <li> <i class="bi bi-check-circle"></i> Capacitar jovens e estudantes com competências práticas aplicáveis ao ensino e ao mercado de trabalho.</li>
                    <li> <i class="bi bi-check-circle"></i> Promover a utilização responsável, ética e segura da internet e das plataformas digitais.</li>
                    <li> <i class="bi bi-check-circle"></i> Fomentar o surgimento de novos talentos tecnológicos em todas as províncias do país.</li>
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
                <span>Jovens, estudantes e comunidades</span>
                <hr>
            </div>

            <div>
                <small>Modalidade</small>
                <span>Formação presencial e oficinas práticas</span>
                <hr>
            </div>

             <div>
                <small>Custo de participação</small>
                <span>Totalmente gratuito</span>
            </div>



            <div class="white_space">
                <small>Como acompanhar</small>
                <p>
                    As turmas e calendários locais são divulgados junto dos departamentos provinciais do INFOSI e parceiros de ensino.
                </p>
            </div>
             </div>

            <div id="card_white">
                <span>Outro projecto social</span>
                <h5>Projecto Angola Online</h5>
                <p>Conheça a rede nacional de pontos de acesso Wi-Fi gratuitos em espaços públicos.</p>
                <a href="{{ route("site.angolaOnline") }}">Ver detalhes do Angola Online <i class="bi bi-arrow-right"></i> </a>
            </div>
        </div>
    </div>

</section>

@endsection
