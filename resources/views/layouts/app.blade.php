
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Usuários | SENAI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    @livewireStyles

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f5f7;
            font-family: Arial, sans-serif;
            color: #292929;
        }

        .topo {
            background: #c8102e;
            padding: 20px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,.10);
        }

        .topo-conteudo {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .marca {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-senai {
            width: 115px;
            height: 58px;
            background: white;
            border-radius: 8px;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-senai img {
            max-width: 120%;
            max-height: 100%;
            object-fit: contain;
        }

        .logo-placeholder {
            color: #c8102e;
            font-weight: 800;
            font-size: 19px;
        }

        .topo h1 {
            color: white;
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .topo p {
            color: #ffe2e7;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .topo-status {
            color: white;
            font-size: 13px;
        }

        .conteudo {
            max-width: 760px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .titulo-secao {
            margin-bottom: 27px;
        }

        .titulo-secao small {
            color: #c8102e;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 11px;
        }

        .titulo-secao h2 {
            color: #292929;
            font-size: 27px;
            font-weight: 700;
            margin: 8px 0;
        }

        .titulo-secao p {
            color: #858585;
            font-size: 14px;
        }

        .formulario-card {
            background: white;
            border: 1px solid #e9e9e9;
            border-radius: 13px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,.045);
        }

        .card-titulo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 22px;
            margin-bottom: 25px;
            border-bottom: 1px solid #eeeeee;
        }

        .card-titulo i {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f2;
            color: #c8102e;
            border-radius: 10px;
            font-size: 20px;
        }

        .card-titulo h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .card-titulo p {
            color: #999;
            font-size: 12px;
            margin: 4px 0 0;
        }

        .form-label {
            color: #444;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            z-index: 2;
        }

        .form-control {
            height: 49px;
            padding: 12px 14px 12px 43px;
            border: 1px solid #dedede;
            border-radius: 8px !important;
            font-size: 13px;
            background: #fdfdfd;
        }

        .form-control:focus {
            border-color: #c8102e;
            box-shadow: 0 0 0 3px rgba(200,16,46,.10);
        }

        .btn-cadastrar {
            background: #c8102e;
            color: white;
            padding: 13px 24px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-cadastrar:hover {
            background: #a50c25;
            color: white;
            transform: translateY(-2px);
        }

        .banner-sucesso {
            background: #eaf8ef;
            border: 1px solid #c6e8d0;
            color: #237344;
            padding: 16px 19px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 25px;
        }

        .banner-sucesso > i {
            font-size: 24px;
        }

        .rodape {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 25px;
        }

        @media(max-width: 576px) {
            .topo-status {
                display: none;
            }

            .logo-senai {
                width: 85px;
                height: 48px;
            }

            .topo h1 {
                font-size: 17px;
            }

            .conteudo {
                margin: 35px auto;
            }

            .formulario-card {
                padding: 23px 18px;
            }

            .btn-cadastrar {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header class="topo">
        <div class="container topo-conteudo">

            <div class="marca">

                <div class="logo-senai">
                    @if(file_exists(public_path('images/logo-senai.png')))
                        <img src="{{ asset('images/logo-senai.png') }}" alt="Logo SENAI">
                    @else
                        <span class="logo-placeholder">SENAI</span>
                    @endif
                </div>

                <div>
                    <h1>Sistema de Usuários</h1>
                    <p>Gerenciamento e cadastro de usuários</p>
                </div>

            </div>

            <div class="topo-status">
                <i class="bi bi-shield-check me-1"></i>
                Área administrativa
            </div>

        </div>
    </header>

    {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @livewireScripts

</body>
</html>
