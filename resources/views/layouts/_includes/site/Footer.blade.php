
<section id="pre_footer">
    <div class="row">
        <div class="col-lg-2">Cloud Nacional</div>

        <div class="col-lg-3" >Alojamento no Centro Nacional de Dados</div>

        <div class="col-lg-2">Homologação de Software</div>

        <div class="col-lg-3">Certificados Digitais e Carimbo do Tempo</div>

        <div class="col-lg-2">
            Registo de Empresas TIC
        </div>
    </div>
</section>


<footer>
    <div id="img_section"></div>
   <div  class="row div_inner justify-content-center d-flex align-items-center">

    <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
             <h4>Sobre o INFOSI</h4>
            <li><a>Quem somos</a></li>
            <li><a>Missão</a></li>
            <li><a>Departamentos provinciais</a></li>
            <li><a>Parceiros</a></li>
            <li><a>Programa de Estágio</a></li>
        </ol>
    </div>


     <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
             <h4>Suporte</h4>
            <li><a>Centro de ajuda</a></li>
            <li><a>Estado dos serviços</a></li>
            <li><a>Abrir pedido de suporte</a></li>
            <li><a>Linha (+244) 222 692 979</a></li>
        </ol>
    </div>

    <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
             <h4>Cloud e Alojamento</h4>
            <li><a>Servidores Cloud</a></li>
            <li><a>Plataforma dedicada</a></li>
            <li><a>Plataforma partilhada</a></li>
            <li><a>Plataforma mista</a></li>
        </ol>
    </div>


     <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
            <h4>Segurança</h4>
            <li><a>Certificados digitais</a></li>
            <li><a>Chaves Públicas</a></li>
            <li><a>Carimbo do Tempo</a></li>
            <li><a>Cibersegurança</a></li>
        </ol>
    </div>

     <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
             <h4>Conformidade TIC</h4>
            <li><a>Homologação de Software</a></li>
            <li><a>Software Homologado</a></li>
            <li><a>Registo de Empresas TIC</a></li>
            <li><a>Recendedores de domínios.ao</a></li>
        </ol>
    </div>


     <div class="col-lg-2 col-md-6 col-sm-12">

        <ol>
            <h4>Conta</h4>
            <li><a>Iniciar sessão</a></li>
            <li><a>Facturas e pagamentos</a></li>
            <li><a>Os meus serviços</a></li>
            <li><a>Criar conta</a></li>
        </ol>
    </div>

   </div>
   <hr>
   <div class="row">
    <div class="d-flex justify-content-between align-items-center div_bottom">
        <div>
        <img src="/site/assets/logo/white-logo.svg" width="100" />
    </div>

    <div class="icons">
        <a href="https://www.facebook.com/infosi.nacional" target="_blank"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/infosi_angola/" target="_blank"><i class="bi bi-instagram"></i></a>
       <a href="https://www.linkedin.com/company/infosinacional/" target="_blank"><i class="bi bi-linkedin"></i></a>
    </div>
    </div>


   </div>

   <div class="">
    <div class="row d-flex justify-content-between align-items-center last_part_footer">
       <div class="col-lg-8 col-md-12 col-sm-12 mb-3"> <span>&copy;2026, INFOSI, Instituto Nacional de Fomento da Socidade da Informação, Rua 17 de Setembro, 59, Cidade Alta, Luanda, geral@infosi.gov.ao</span></div>
       <div class="col-lg-4 col-md-12 col-sm-12 mb-3"> <span class="pen_span"><a href="#">Termos de serviço</a></span> <span><a href="{{ route("site.policyPrivacy") }}">Política de privacidade</a></span></div>
    </div>

   </div>

</footer>


<script>
    const server = document.getElementById('create_server');
    const cpu= document.getElementById('increase_cpu');
    const monitoring= document.getElementById('monitoring');

    server.addEventListener('mouseenter', ()=>{
        server.style.background="#F7F0EE";
         server.style.borderRadius="1rem";
        cpu.style.background="#FFF";
        monitoring.style.background="#FFF";
    });

    cpu.addEventListener('mouseenter', ()=>{
        cpu.style.background="#F7F0EE";
        cpu.style.borderRadius="1rem";
        monitoring.style.background="#FFF";
        server.style.background="#FFF";
    });

    monitoring.addEventListener('mouseenter', ()=>{
        monitoring.style.background="#F7F0EE";
        monitoring.style.borderRadius="1rem";
        cpu.style.background="#FFF";
        server.style.background="#FFF";
    });
</script>

<script>
    const firstButton = document.getElementById('tab-1');
    const secondButton = document.getElementById('tab-2');
    const thirdButton = document.getElementById('tab-3');

    secondButton.addEventListener('click', ()=>{
        firstButton.style.background="#FFF";
        firstButton.style.border="1px solid #B9B4AF";
        firstButton.style.color="#25211D";

        thirdButton.style.background="#FFF";
        thirdButton.style.border="1px solid #B9B4AF";
        thirdButton.style.color="#25211D";


        secondButton.style.background="#25211D";
        secondButton.style.color="#FFF";
        secondButton.style.border="none";
    });


       thirdButton.addEventListener('click', ()=>{

        secondButton.style.background="#FFF";
        secondButton.style.border="1px solid #B9B4AF";
        secondButton.style.color="#25211D";

        firstButton.style.background="#FFF";
        firstButton.style.border="1px solid #B9B4AF";
        firstButton.style.color="#25211D";


        thirdButton.style.background="#25211D";
        thirdButton.style.color="#FFF";
        thirdButton.style.border="none";

    });


    firstButton.addEventListener('click', ()=>{

        secondButton.style.background="#FFF";
        secondButton.style.border="1px solid #B9B4AF";
        secondButton.style.color="#25211D";

        thirdButton.style.background="#FFF";
        thirdButton.style.border="1px solid #B9B4AF";
        thirdButton.style.color="#25211D";


        firstButton.style.background="#25211D";
        firstButton.style.color="#FFF";
        firstButton.style.border="none";

    });
</script>


<script>
    class Tabs {

    constructor(root) {
        this.tabs = [...root.querySelectorAll('[role="tab"]')];
        this.panels = this.tabs.map(t => document.getElementById(t.getAttribute('aria-controls')));

        this.tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => this.select(i));
        tab.addEventListener('keydown', e => this.onKey(e, i));
        });

        // Abrir o tab indicado no hash (ex.: #panel-2)
        const idx = this.panels.findIndex(p => '#' + p.id === location.hash);
        if (idx > -1) this.select(idx, false);
    }

    select(index, focus = true) {
        this.tabs.forEach((tab, i) => {
        const active = i === index;
        tab.setAttribute('aria-selected', active);
        tab.tabIndex = active ? 0 : -1;
        this.panels[i].hidden = !active;
        });
        if (focus) this.tabs[index].focus();
        history.replaceState(null, '', '#' + this.panels[index].id);
    }

    onKey(e, i) {
        const last = this.tabs.length - 1;
        const map = {
        ArrowRight: i === last ? 0 : i + 1,
        ArrowLeft: i === 0 ? last : i - 1,
        Home: 0,
        End: last,
        };
        if (e.key in map) {
        e.preventDefault();
        this.select(map[e.key]);
        }
    }

}

    document.querySelectorAll('[data-tabs]').forEach(el => new Tabs(el));

</script>

<script>
    const input = document.getElementById('search');
    const mobile = window.matchMedia('(max-width: 768px)');

    function atualizarPlaceholder() {
        input.placeholder = mobile.matches
            ? 'O que procuras ? Ex.: servidor cloud...'
            : 'O que procuras ? Ex.: servidor cloud, alojamento, certificado digital, homologação';
    }

    atualizarPlaceholder();
    mobile.addEventListener('change', atualizarPlaceholder);
</script>

<script src="/site/assets/js/bootstrap.bundle.min.js"></script>

@yield('js')
</body>
</html>
