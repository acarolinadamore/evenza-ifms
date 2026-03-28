<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório - {{ $evento->nome }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            color: #000;
            line-height: 1.6;
            padding: 40px 50px;
        }

        .header {
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18pt;
            margin-bottom: 0;
            color: #000;
            font-weight: normal;
            letter-spacing: 0.5pt;
        }

        .section {
            margin-bottom: 45px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 14pt;
            font-weight: normal;
            margin-bottom: 15px;
            color: #000;
            letter-spacing: 0.5pt;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: 600;
            width: 30%;
            padding: 5px 15px 5px 0;
            color: #000;
        }

        .info-value {
            display: table-cell;
            padding: 5px 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            border-bottom: 1px solid #333;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 9pt;
            color: #000;
        }

        table td {
            padding: 10px 8px;
            font-size: 9pt;
            color: #333;
        }

        table tbody tr {
            border-bottom: 1px solid #e5e5e5;
        }

        .footer {
            position: fixed;
            bottom: 30px;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            color: #999;
        }

        .page-number:before {
            content: "Página " counter(page);
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
            font-size: 9pt;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $evento->nome }}</h1>
    </div>

    <!-- Informações do Evento -->
    @if(in_array('informacoes', $secoes))
    <div class="section">
        <div class="section-title">Informações do Evento</div>

        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nome do Evento</div>
                <div class="info-value">{{ $evento->nome }}</div>
            </div>

            @if($evento->data_evento)
            <div class="info-row">
                <div class="info-label">Data</div>
                <div class="info-value">{{ date('d/m/Y', strtotime($evento->data_evento)) }}</div>
            </div>
            @endif

            @if($evento->hora_evento)
            <div class="info-row">
                <div class="info-label">Horário</div>
                <div class="info-value">{{ date('H:i', strtotime($evento->hora_evento)) }}</div>
            </div>
            @endif

            @if($evento->local)
            <div class="info-row">
                <div class="info-label">Local</div>
                <div class="info-value">{{ $evento->local }}</div>
            </div>
            @endif

            @if($evento->endereco)
            <div class="info-row">
                <div class="info-label">Endereço</div>
                <div class="info-value">{{ $evento->endereco }}</div>
            </div>
            @endif

            @if($evento->capacidade)
            <div class="info-row">
                <div class="info-label">Capacidade</div>
                <div class="info-value">{{ $evento->capacidade }} participantes</div>
            </div>
            @endif

            @if($evento->valor_ingresso)
            <div class="info-row">
                <div class="info-label">Valor do Ingresso</div>
                <div class="info-value">R$ {{ number_format($evento->valor_ingresso, 2, ',', '.') }}</div>
            </div>
            @endif

            @if($evento->descricao)
            <div class="info-row">
                <div class="info-label">Descrição</div>
                <div class="info-value">{{ $evento->descricao }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Participantes Inscritos -->
    @if(in_array('participantes', $secoes))
    <div class="section">
        <div class="section-title">Participantes Inscritos ({{ isset($participantes) ? $participantes->count() : 0 }})</div>

        @if(isset($participantes) && $participantes->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 30%;">Nome</th>
                    <th style="width: 25%;">E-mail</th>
                    <th style="width: 20%;">Telefone</th>
                    <th style="width: 20%;">Empresa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participantes as $index => $participante)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participante->nome }}</td>
                    <td>{{ $participante->email ?? '-' }}</td>
                    <td>{{ $participante->telefone ?? '-' }}</td>
                    <td>{{ $participante->empresa ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">Nenhum participante inscrito</div>
        @endif
    </div>
    @endif

    <!-- Organizadores do Evento -->
    @if(in_array('organizadores', $secoes))
    <div class="section">
        <div class="section-title">Organizadores do Evento ({{ isset($organizadores) ? $organizadores->count() : 0 }})</div>

        @if(isset($organizadores) && $organizadores->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 30%;">Nome</th>
                    <th style="width: 20%;">Cargo</th>
                    <th style="width: 25%;">E-mail</th>
                    <th style="width: 20%;">Contato</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizadores as $index => $organizador)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $organizador->nome }}</td>
                    <td>{{ $organizador->cargo ?? '-' }}</td>
                    <td>{{ $organizador->email ?? '-' }}</td>
                    <td>{{ $organizador->contato ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">Nenhum organizador cadastrado</div>
        @endif
    </div>
    @endif

</body>
</html>
