@extends('layouts.merge.site')
@section('titulo', 'Projectos Sociais')
@section('content')

<section class="container-fluid">
     <div id="hero_inner_page" class="mt-3">
       <h4>Projectos Sociais</h4>
    </div>
</section>

<section class="container">

    <div class="my-5" id="social_projects_header">

        <div class="row justify-content-center align-items-center ">

            <div class="col-lg-9 col-md-6 col-sm-12">

                 <h2>Dois programas de inclusão digital em Angola</h2>
                <p>O INFOSI dinamiza duas iniciativas sociais estruturantes para apróximar os cidadãos da <br/>
                tecnologia, da formação digital e da conectividade gratuita.
                </p>

            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 ml-auto">
                  <span> <i class="bi bi-globe-europe-africa"></i> 2 iniciativas nacionais</span>
            </div>

        </div>

    </div>



    <div class="my-5"  id="social_projects_item">
    <div class="row justify-content-center g-4">

            <div class="col-lg-6 col-md-12 col-sm-12 my-5">
                <div class="shadow-sm"  id="card_item">
                    <img src="/site/assets/images/ngola_digital.jpg" class="" />

                    <div class="card_body">
                        <small>Capacitação e Literacia Digital</small>
                        <h4>Projecto N'gola Digital</h4>

                        <p>Programa dedicado à formação tecnológica gratuita e ao desenvolvimento de
                            competências digitais para jovens, estudantes e comunidades em todo o
                            território nacional.</p>

                        <div class="d-flex justify-content-center align-items-center" id="alvo">
                            <div class="w-100">
                               <span>Público-alvo</span>
                               <span>Jovens e Estudantes</span>
                            </div>

                            <div class="w-100">
                                <span>Foco principal</span>
                                <span>Formação prática em TIC</span>
                            </div>
                        </div>

                        <hr>

                        <div id="access" class="d-flex align-items-center gap-4">
                            <span>Acesso gratuito nas províncias</span>

                            <a href="{{ route("site.ngolaDigital") }}" class="ml-auto">Ver Detalhes do projecto <i class="bi bi-arrow-right"></i> </a>
                        </div>
                    </div>
                </div>
            </div>

             <div class="col-lg-6 col-md-12 col-sm-12 my-5">
                <div class="shadow-sm"  id="card_item">
                    <img src="/site/assets/images/angola-online.png" class="" />

                    <div class="card_body">
                        <small>Conectividade Pública Gratuita</small>
                        <h4>Angola Online</h4>

                        <p>Rede nacional de pontos de acesso Wi-Fi gratuitos em praças, jardins, escolas e espaços
                            públicos para democratizar o acesso à informação e aos serviços digitais.</p>

                        <div class="d-flex justify-content-center align-items-center"  id="alvo">
                            <div class="w-100">
                               <span>Público-alvo</span>
                               <span>Cidadãos em geral</span>
                            </div>

                            <div class="w-100">
                                <span>Foco principal</span>
                                <span>Wi-Fi público gratuito</span>
                            </div>
                        </div>

                        <hr>

                        <div id="access" class="d-flex align-items-center gap-4">
                            <span>Pontos activos em espaços públicos</span>
                            <a href="{{ route("site.angolaOnline") }}">Ver Detalhes do projecto <i class="bi bi-arrow-right"></i> </a>
                        </div>
                    </div>
                </div>
            </div>


                <div class="col-lg-12 col-md-12 col-sm-12">
                    @include('extra.map.index')
                </div>
        </div>

    </div>

</section>

@endsection
