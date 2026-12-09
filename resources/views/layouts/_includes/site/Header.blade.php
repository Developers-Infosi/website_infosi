<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-wf-page="680f7f27ef28818d06c1299e"
    data-wf-site="675f38d2d1a83e76abfde741">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('titulo') - INFOSI</title>



    <meta content="Instituto Nacional de Fomento da Sociedade da Informação" name="description">
    <meta content="Instituto Nacional de Fomento da Sociedade da Informação" property="og:title">
    <meta content="Instituto Nacional de Fomento da Sociedade da Informação" property="og:description">
    <meta content="Instituto Nacional de Fomento da Sociedade da Informação" property="twitter:title">
    <meta content="Instituto Nacional de Fomento da Sociedade da Informação" property="twitter:description">

    <link rel="icon" href="/site/assets/favicon/BolaInfosi-removebg-preview.png" type="image/x-icon" />

    <link rel="stylesheet" href="/site/assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="/site/assets/css/main.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <script>
        window.PONTOS = [

        { provincia: "Bengo",   tipo: "online", nome: "Largo Antigos Combatentes - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Cine Caxito - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Instituto Médio Politécnico - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Super Mercado Marilu - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Complexo Escolar 306 - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Universidade Pedagógica - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Escola Primária 301 - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Complexo Escolar Agostinho De Carvalho Nº 351_Capari - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Largo do INFOSI - Caxito" },
        { provincia: "Bengo",   tipo: "online", nome: "Centralidade de Bucula - Dande" },

        { provincia: "Bengo",   tipo: "centro", nome: "Complexo Escolar nº 301 (Bº da Juventude - Social)" },
        { provincia: "Bengo",   tipo: "centro", nome: "Complexo Escolar nº 306 (Largo da RNA Bengo)" },

        { provincia: "Benguela", tipo: "online", nome: "Largo de África - Benguela" },
        { provincia: "Benguela", tipo: "online", nome: "Jardim do Mercado Municipal - Benguela" },
        { provincia: "Benguela", tipo: "online", nome: "Centralidade do Luhongo - Catumbela" },
        { provincia: "Benguela", tipo: "online", nome: "Laboratório de Informática do IPAG - Catumbela" },
        { provincia: "Benguela", tipo: "online", nome: "Pátio do IPAG - Catumbela" },
        { provincia: "Benguela", tipo: "online", nome: "Jardim da Identificação do Lobito - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Administração Comunal do Alto Liro - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Pátio do IMPL - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Laboratório de Informática do IMPL - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Escola Secundária Comandante N'Zaji - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Centralidade do Lobito - Bloco A - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Centralidade do Lobito - Bloco B - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Centralidade do Lobito - Bloco C - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Escola Primária Nº 1070 Bla-Kawango - Lobito" },
        { provincia: "Benguela", tipo: "online", nome: "Escola primária da Centralidade da Baia Farta - Baia Farta" },

        { provincia: "Benguela", tipo: "centro", nome: "Escola de Formação de Professores de Benguela" },
        { provincia: "Benguela", tipo: "centro", nome: "Magistério Primário 5 de Outubro" },
        { provincia: "Benguela", tipo: "centro", nome: "Escola do IIº Ciclo Agostinho Neto Balombo" },
        { provincia: "Benguela", tipo: "centro", nome: "Instituto Politécnico de Administração e Gestão - IPAG" },
        { provincia: "Benguela", tipo: "centro", nome: "Instituto Politecnico de Lobito – IPL" },
        { provincia: "Benguela", tipo: "centro", nome: "Escola Primaria 1070 Bla - Kawango" },

        { provincia: "Bié",   tipo: "online", nome: "Caminhos de Ferro - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Casa da Juventude - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Largo das Escolas  - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Largo do Governo  - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Mediateca do Bíe  - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Jardim da Sustentabilidade - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Largo Administraçao - Andulo" },
        { provincia: "Bié",   tipo: "online", nome: "Largo do 1º de Maio - Andulo" },
        { provincia: "Bié",   tipo: "online", nome: "Largo das Escolas  - Andulo" },
        { provincia: "Bié",   tipo: "online", nome: "Largo da Administraçao  - Nhareia" },
        { provincia: "Bié",   tipo: "online", nome: "Instituto Politecnico de Admnistração e Gestão - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Complexo Escolar nº 322 Precinda Albino Chicomo - Cuito" },
        { provincia: "Bié",   tipo: "online", nome: "Centro Cultural - Nhareia" },

        { provincia: "Bié",   tipo: "centro", nome: " Instituto Politecnico de Admnistração e Gestão" },
        { provincia: "Bié",   tipo: "centro", nome: "Complexo Escolar nº 322 Precinda Albino Chicomo" },

        { provincia: "Cabinda",   tipo: "online", nome: "Largo do Governo" },
        { provincia: "Cabinda",   tipo: "online", nome: "ISCED" },
        { provincia: "Cabinda",   tipo: "online", nome: "Largo da Igreja" },

        { provincia: "Cabinda",   tipo: "centro", nome: "ISCED" },
        { provincia: "Cabinda",   tipo: "centro", nome: "Escola Tchizu" },

        { provincia: "Cubango",   tipo: "online", nome: "Largo do Governo - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Caminho de ferro - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Instituto Superior Cuito Cuanavale - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Instituto Médio Politécnico de Administração e Gestão 23 - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Escola de Magistério nº 79 CM2 Muwene Vunongue - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Largo Mwene Vonongue  - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Escola de Magistério ADPP - Menongue" },
        { provincia: "Cubango",   tipo: "online", nome: "Complexo  Escolar - Menongue" },

        { provincia: "Cubango",   tipo: "centro", nome: "Instituto Medio Politécnico de Administração e Gestão - IMPAG" },
        { provincia: "Cubango",   tipo: "centro", nome: "Magistério Muene Vunonge nº 79" },


        { provincia: "Cuanza Norte",   tipo: "online", nome: "Largo 1º de Maio defronte ao GP - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Escola Samora Machel - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Largo Dr. António Agostinho Neto - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Escola 211 - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Liceu nº 35 Dr. Antonio agostinho neto - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Instituto Politécnico de Ndalatando Kim  Pavita - N'dalatando" },
        { provincia: "Cuanza Norte",   tipo: "online", nome: "Correios de Angola - N'dalatando" },

        { provincia: "Cuanza Norte",   tipo: "centro", nome: "Escola Samora Machel" },

        { provincia: "Cuanza Sul",   tipo: "online", nome: "ISP Sumbe - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Largo 1º de Maio - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Largo do Tribunal Provincial - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Largo dos Namorados - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Mesh Lab ISP Sumbe - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Complexo Escolar 14 De Abril Sumbe - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Complexo Escolar Francisco J. R. Da Cruz Sumbe - Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "online", nome: "Centralidade de Quibala -   Gangula" },

        { provincia: "Cuanza Sul",   tipo: "centro", nome: "Instituto Superior Politécnico do Sumbe" },
        { provincia: "Cuanza Sul",   tipo: "centro", nome: "Complexo escolar 14 de Abril" },
        { provincia: "Cuanza Sul",   tipo: "centro", nome: "Complexo Escolar Francisco José Ramos da Cruz" },

        { provincia: "Cunene",   tipo: "online", nome: "Largo do Governo - Ondjiva" },
        { provincia: "Cunene",   tipo: "online", nome: "Instituto Médio de Saúde - Ondjiva" },
        { provincia: "Cunene",   tipo: "online", nome: "Administração de Namacunde - Namacunde" },
        { provincia: "Cunene",   tipo: "online", nome: "Administração de Xangongo - Xangongo" },
        { provincia: "Cunene",   tipo: "online", nome: "Instituto Superior do Cunene  - Ondjiva" },

        { provincia: "Huambo",   tipo: "online", nome: "Colégio Comandante Bula - Huambo" },
        { provincia: "Huambo",   tipo: "online", nome: "Escola Joaquim Kapango - Huambo" },
        { provincia: "Huambo",   tipo: "online", nome: "Largo da Cultura - Huambo " },
        { provincia: "Huambo",   tipo: "online", nome: "Governo Provincial - Huambo" },
        { provincia: "Huambo",   tipo: "online", nome: "Digital.ao - Huambo " },
        { provincia: "Huambo",   tipo: "online", nome: "Largo Dr. Agostinho Neto - Huambo" },
        { provincia: "Huambo",   tipo: "online", nome: "Largo da Administração  - Caala" },

        { provincia: "Huíla",   tipo: "online", nome: "Caminhos de Ferro de Moçamedes" },
        { provincia: "Huíla",   tipo: "online", nome: "Largo da Sé Catedral" },
        { provincia: "Huíla",   tipo: "online", nome: "Pátio da Faculdade de Medicina" },
        { provincia: "Huíla",   tipo: "online", nome: "Edifício do Governo Provincial" },

        { provincia: "Huambo",   tipo: "centro", nome: "Escola Comandante Bula" },

        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Espaço Aplausos - Sequele" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Instituto Técnico Saúde Nº 4105_Sequele - Sequele" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Centro Socio Profressional  Auxiliar Zango 3 - Calumbo" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Administração Municipal De Cabiri Centralidade Km44 - Cabiri" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Instituto Politecnico de Administração Serviços Nº 5144 Zango 0 - Calumbo" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Instituto Tecnico Saúde Nº 4105_Sequele_1 - Sequele" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Centralidade do Zango 5000 - Calumbo" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Estação de Caminho de Ferro - Catete" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Liceu 1022 - Catete" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Parque do Jacaré - Catete" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Centro Cultural Agostinho Neto - Catete" },
        { provincia: "Icolo e Bengo",   tipo: "online", nome: "Largo do Bloco 7 Prédio 18 - Sequele" },

        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Complexo escolar do ensino Primario e I ciclo do ensino Secundario Nº 6014" },
        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Espaço Aplausos" },
        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Escola Primária Nº 6082" },
        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Centro de Formação Sócio-Profissional Auxiliadora" },
        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Instituto politécnico de Administração e Serviço" },
        { provincia: "Icolo e Bengo",   tipo: "centro", nome: "Instituto Técnico de saúde" },

        { provincia: "Lunda Sul",   tipo: "online", nome: "Jardim Cívico - Saurimo" },
        { provincia: "Lunda Sul",   tipo: "online", nome: "Largo 28 de Maio - Saurimo" },
        { provincia: "Lunda Sul",   tipo: "online", nome: "Avenida Mangueirinhas Salocombo - Saurimo" },

        { provincia: "Malanje",   tipo: "online", nome: "Faculdade de Medicina - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Largo da Liberdade - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Largo da Administração de Calandula - Calandula" },
        { provincia: "Malanje",   tipo: "online", nome: "Mediateca de Malanje - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Departamento do INFOSI - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Complexo escolar Primário Patrice Lumumba N° 134 - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Complexo escolar Nossa Senhora de Fátima N° 1 - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Complexo escolar Amilcar Cabral N° 1 - Malanje" },
        { provincia: "Malanje",   tipo: "online", nome: "Liceu 4 de Abril - Malanje" },

        { provincia: "Malanje",   tipo: "centro", nome: "Internato Dori Lombé" },
        { provincia: "Malanje",   tipo: "centro", nome: "Escola Liceu 4 de Abril" },
        { provincia: "Malanje",   tipo: "centro", nome: "Escola Liceu Merces" },
        { provincia: "Malanje",   tipo: "centro", nome: "Escola Kudielela" },

        { provincia: "Moxico",   tipo: "online", nome: "Caminho de Ferro - Luena" },
        { provincia: "Moxico",   tipo: "online", nome: "Largo da Paz - Luena" },
        { provincia: "Moxico",   tipo: "online", nome: "Governo Provincial - Luena" },

        { provincia: "Namibe",   tipo: "online", nome: "Universidade do Namibe - Moçamedes" },
        { provincia: "Namibe",   tipo: "online", nome: "Largo do Espirito Santo - Moçamedes" },
        { provincia: "Namibe",   tipo: "online", nome: "Jardim Milionário - Moçamedes" },
        { provincia: "Namibe",   tipo: "online", nome: "Escola Primária João Firmino Tchinanga - Tombwa" },
        { provincia: "Namibe",   tipo: "online", nome: "Largo Say de Mingas - Tombwa" },

        { provincia: "Namibe",   tipo: "centro", nome: "Emílio Ngongo" },
        { provincia: "Namibe",   tipo: "centro", nome: "Escola João Firmino Tchinaga" },

        { provincia: "Uíge",   tipo: "online", nome: "Largo do Governo - Uíge" },
        { provincia: "Uíge",   tipo: "online", nome: "Centralidade do Kilomosso - Uíge" },
        { provincia: "Uíge",   tipo: "online", nome: "Largo da Administração - Uíge" },

        { provincia: "Uíge",   tipo: "centro", nome: "Centro de Formação Tecnológico do Uíge" },
        { provincia: "Uíge",   tipo: "centro", nome: "Centro Móvel 11 de Novembro" },
        { provincia: "Uíge",   tipo: "centro", nome: "Centro Fixo 11 de Novembro" },
        { provincia: "Uíge",   tipo: "centro", nome: "Centro fixo do Quimbele" },

        { provincia: "Zaire",   tipo: "online", nome: "Governo  Provincial - M'banza Congo" },
        { provincia: "Zaire",   tipo: "online", nome: "Direcçao Provincial dos Registos e Modernização - M'banza Congo" },
        { provincia: "Zaire",   tipo: "online", nome: "Largo do Tumulo do Soldado Desconhecido - M'banza Congo" },
        { provincia: "Zaire",   tipo: "online", nome: "Magistério Daniel Vemba - M'banza Congo" },
        { provincia: "Zaire",   tipo: "online", nome: "Igreja Catolica Sê Catedral - M'banza Congo" },
        { provincia: "Zaire",   tipo: "online", nome: "Centro Tecnológico Kimpa Vita - M'banza Congo" },

        { provincia: "Luanda",   tipo: "online", nome: "IMIL - Ingombota" },
        { provincia: "Luanda",   tipo: "online", nome: "IMEL - Ingombota" },
        { provincia: "Luanda",   tipo: "online", nome: "Largo Tourada - Kilamba Kiaxi" },
        { provincia: "Luanda",   tipo: "online", nome: "Bibilioteca Vila Alice - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro Comunitario da Fubú - Talatona" },
        { provincia: "Luanda",   tipo: "online", nome: "Lar kuzola - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Mediateca 28 de Agosto - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Bibilioteca Samba - Samba" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro Médico do Cassequel - Kilamba Kiaxi" },
        { provincia: "Luanda",   tipo: "online", nome: "FAPA - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Igreja Santana - Kilamba Kiaxi" },
        { provincia: "Luanda",   tipo: "online", nome: "Igreja S. Domingos - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "Largo do CNIC - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Largo do INFOSI - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Igreja Sagrada Familia - Ingombota" },
        { provincia: "Luanda",   tipo: "online", nome: "Clube Desportivo - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola 3030 Cazenga - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola Angola e Cuba - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola Grande Cazenga - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola Pelé do Zangado - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "Igreja S. António - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Marco Histórico	- Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Mediateca Zé Du	- Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Poniv Cazenga - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua A - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua A2 - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua C Casa Amarela, Cas 79 - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua C1, Casa 20A - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua D, Barbaria - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua E Main - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua E1 - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua E2 - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua G, Casa 67 A - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua G1, Casa 79	- Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Rua E Gonçalves , Casa nº 34 - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro de Convenções de Belas - parque de estacionamento - Samba" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro de Convencões de Belas - Pátio A	- Samba" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro de Convencões de Belas - Refeitório	- Samba" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro de Convencões de Belas - Pátio B	- Samba" },
        { provincia: "Luanda",   tipo: "online", nome: "Vila de Cacuaco	- Cacuaco" },
        { provincia: "Luanda",   tipo: "online", nome: "Igreja Tocoista	- Talatona" },
        { provincia: "Luanda",   tipo: "online", nome: "Cidade Universitária - Talatona" },
        { provincia: "Luanda",   tipo: "online", nome: "INSTIC - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "ITEL - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "Casa da Juventude - Viana" },
        { provincia: "Luanda",   tipo: "online", nome: "Seminário Maior	- Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Passeio dos Artistas - Ingombota" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola 1 de Junho - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Jardim da cultura e Artes - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Digital.ao - Rangel" },
        { provincia: "Luanda",   tipo: "online", nome: "Instituto Médio Técnico de Hotelaria e Turismo - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Largo dos Pescadores - Cacuaco" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro Cultural de Cacuaco - Cacuaco" },
        { provincia: "Luanda",   tipo: "online", nome: "Instituto Politecnico de Administração Serviços Nº 2066 Ramiros - Benfica" },
         { provincia: "Luanda",   tipo: "online", nome: "Centro Cultural de Cacuaco - Cacuaco-sede" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro De Saúde Dikanza_Ctt Km7 - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Liceu João Beirão Nº 1504_Luanda Sul - Viana" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola D Pedro V Nº 3078_Cazenga - Cazenga" },
        { provincia: "Luanda",   tipo: "online", nome: "Escola Nº 11001 Mussulo - Mussulo" },
        { provincia: "Luanda",   tipo: "online", nome: "Complexo Escolar Morro Do Mocão Nº 7013 Kk 5000 - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Centro De Saúde Dikanza_1_Ctt Km7 - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Inst. Hotelaria E Turismo Kilamba QM - Kilamba" },
        { provincia: "Luanda",   tipo: "online", nome: "Magistério Nº 3118 Centralidade Marconi - Sambizanga" },
        { provincia: "Luanda",   tipo: "online", nome: "Complexo Escolar do Ensino Especial n.º 8001 - Kilamba Kiaxi" },
        { provincia: "Luanda",   tipo: "online", nome: "Instituto Médio Industrial Simione Mucune - Maianga" },
        { provincia: "Luanda",   tipo: "online", nome: "Colégio 12008 Camuxiba - Samba" },

        { provincia: "Luanda",   tipo: "centro", nome: "Escola Juventude em Luta Nº 1057" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Primária nº 1138 (Escola Nova)" },
        { provincia: "Luanda",   tipo: "centro", nome: "Lar Kuzola" },
        { provincia: "Luanda",   tipo: "centro", nome: "Seminário Maior" },
        { provincia: "Luanda",   tipo: "centro", nome: "Marco Histórico" },
        { provincia: "Luanda",   tipo: "centro", nome: "Mediateca Zé Du" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo do Cazenga Nº 3049" },
        { provincia: "Luanda",   tipo: "centro", nome: "Cica-Centro Feminino de Literacia Digital" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Angola & Cuba" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Pasoca Asa Branca Nº3061" },
        { provincia: "Luanda",   tipo: "centro", nome: "Igreja I.E.B.A Nº 3071" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola do Ex. Comboio Nº 3046" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola do Calawenda Nº 3045" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Maria Mazzarello" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro de Formação Anglicana" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola do 1 Junho Nº 3078" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Ex. Mata Gato Nº 3001" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Frei Benjamim Maiato Nº 3079" },
        { provincia: "Luanda",   tipo: "centro", nome: "LAASP" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro Cultural Dr. António Agostinho Neto" },
        { provincia: "Luanda",   tipo: "centro", nome: "Nossa Senhora da Luz" },
        { provincia: "Luanda",   tipo: "centro", nome: "Nossa Senhora da Graça" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro Infantil Kiesse" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Madre Raquel Celeste" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Padre Pedro Leonardi" },
        { provincia: "Luanda",   tipo: "centro", nome: "Igreja Metodista" },
        { provincia: "Luanda",   tipo: "centro", nome: "Igreja do Cristo Rei" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Ngola Mbandi" },
        { provincia: "Luanda",   tipo: "centro", nome: "AASTI" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Politécnico Médio Industrial do Kilamba Kiaxi Nº 8056" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro Comunitário de Jovens da Fubu" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro Simão Toco" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Pré-Universitário 28 de Agosto" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro de Acolhimento Mamã Muxima" },
        { provincia: "Luanda",   tipo: "centro", nome: "Igreja Monte das Oliveiras" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro de Acolhimento Pequena Semente" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola João Beirão" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Primaria Emanuel das Irmãs da Misericórdia" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Médio Privado de Saúde CICA - CEFOCA" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo Escolar Dom Bosco" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Médio de Administração e Gestão Nº 6047 Nova Vida" },
        { provincia: "Luanda",   tipo: "centro", nome: "Liceu Nº 8054 Nova vida" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo Escolar Soba Moniz 8021" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escolas dos cegos" },
        { provincia: "Luanda",   tipo: "centro", nome: "Centro de Formação profissional - Kalacabaça" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto de Hotelaria e Turismo" },
        { provincia: "Luanda",   tipo: "centro", nome: "Casa da Juventude" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo Escolar nº 1133 Oscar Ribas" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo Escolar do Ensino Especial n.º 8001" },
        { provincia: "Luanda",   tipo: "centro", nome: "Liceu n.º 3055" },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Médio Industrial Simione Mucune" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola Comunitária de Línguas e Tecnologias “Professor Master Beto”" },
        { provincia: "Luanda",   tipo: "centro", nome: "Complexo Escolar Pensador N° 2031" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola do Ensino secundário do 2° ciclo N 2032" },
        { provincia: "Luanda",   tipo: "centro", nome: "Liceu Neves e Sousa" },
        { provincia: "Luanda",   tipo: "centro", nome: "Escola 24 de Outubro 4005 (Ensino especial) " },
        { provincia: "Luanda",   tipo: "centro", nome: "Instituto Superior Politécnico Tocoista" }
        ];
</script>

</head>
<body>

