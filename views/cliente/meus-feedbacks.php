
<?php

session_start();

if (empty($_SESSION['usuario']) || empty($_SESSION['token'])) {
    header('Location: ../../index.php');
    exit;
}

$usuario = $_SESSION['usuario'];
$token = $_SESSION['token'];

$nome = is_array($usuario)
    ? ($usuario['nome'] ?? 'Cliente')
    : ($usuario->nome ?? 'Cliente');

$urlApi = 'http://127.0.0.1:8000/api';

$feedbacks = [];
$mensagem = '';
$tipoMensagem = '';

/*
|--------------------------------------------------------------------------
| Função para proteger a exibição de textos
|--------------------------------------------------------------------------
*/

function escapar($valor)
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| Função para consultar a API
|--------------------------------------------------------------------------
*/

function requisicaoApi($url, $token)
{
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ],
        CURLOPT_TIMEOUT => 20
    ]);

    $resposta = curl_exec($curl);

    $erroCurl = curl_error($curl);

    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($resposta === false) {
        return [
            'status' => 0,
            'dados' => null,
            'erro' => $erroCurl
        ];
    }

    $dados = json_decode($resposta, true);

    return [
        'status' => $status,
        'dados' => $dados,
        'erro' => json_last_error() === JSON_ERROR_NONE
            ? null
            : 'A API retornou uma resposta inválida.'
    ];
}

/*
|--------------------------------------------------------------------------
| Buscar feedbacks do cliente
|--------------------------------------------------------------------------
*/

$resposta = requisicaoApi(
    $urlApi . '/feedbacks',
    $token
);

if (
    $resposta['status'] >= 200 &&
    $resposta['status'] < 300
) {
    $dados = $resposta['dados'] ?? [];

    // Aceita tanto uma lista direta quanto uma lista dentro de "data".
    if (isset($dados['data']) && is_array($dados['data'])) {
        $dados = $dados['data'];
    }

    if (is_array($dados)) {
        $feedbacks = $dados;
    }

} elseif ($resposta['status'] === 401) {

    session_unset();
    session_destroy();

    header('Location: ../../index.php');
    exit;

} else {

    $mensagem = 'Não foi possível carregar seus feedbacks.';

    if (!empty($resposta['erro'])) {
        $mensagem .= ' ' . $resposta['erro'];
    }

    $tipoMensagem = 'erro';
}

/*
|--------------------------------------------------------------------------
| Nome dos status
|--------------------------------------------------------------------------
*/

function nomeStatus($status)
{
    $nomes = [
        'pendente' => 'Pendente',
        'em analise' => 'Em análise',
        'em_analise' => 'Em análise',
        'em_atendimento' => 'Em atendimento',
        'aguardando_administrador' => 'Aguardando administrador',
        'respondido_automaticamente' => 'Respondido',
        'finalizado' => 'Respondido',
        'resolvido' => 'Resolvido'
    ];

    return $nomes[$status] ?? ucfirst(
        str_replace('_', ' ', $status)
    );
}

/*
|--------------------------------------------------------------------------
| Classes CSS dos status
|--------------------------------------------------------------------------
*/

function classeStatus($status)
{
    $classes = [
        'pendente' => 'pendente',
        'em analise' => 'analise',
        'em_analise' => 'analise',
        'em_atendimento' => 'analise',
        'aguardando_administrador' => 'pendente',
        'respondido_automaticamente' => 'resolvido',
        'finalizado' => 'resolvido',
        'resolvido' => 'resolvido'
    ];

    return $classes[$status] ?? 'pendente';
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meus feedbacks | Insight CX</title>

    <link rel="stylesheet" href="../../assets/css/meus-feedbacks.css">

</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <a href="index.php" class="logo">
            Insight <span>CX</span>
        </a>

        <nav>

            <a href="index.php">Início</a>

            <a href="enviar-feedback.php">Enviar feedback</a>

            <a href="meus-feedbacks.php" class="ativo">
                Meus feedbacks
            </a>

            <a href="sugestoes.php">Sugestões</a>

        </nav>

        <div class="usuario">
            Olá, <?= escapar($nome) ?>
        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->

    <main class="container">

        <section class="cabecalho">

            <span class="subtitulo">
                ACOMPANHAMENTO
            </span>

            <h1>Meus feedbacks</h1>

            <p>
                Acompanhe suas manifestações e consulte as atualizações
                realizadas pela empresa.
            </p>

        </section>

        <!-- MENSAGEM DE ERRO -->

        <?php if (!empty($mensagem)): ?>

            <div class="mensagem erro">
                <?= escapar($mensagem) ?>
            </div>

        <!-- NENHUM FEEDBACK -->

        <?php elseif (empty($feedbacks)): ?>

            <section class="vazio">

                <div class="icone-vazio">☷</div>

                <h2>Você ainda não enviou feedbacks</h2>

                <p>
                    Quando você compartilhar sua experiência,
                    seus feedbacks aparecerão nesta página.
                </p>

                <a href="enviar-feedback.php" class="btn-enviar">
                    Enviar meu primeiro feedback
                </a>

            </section>

        <!-- LISTA DE FEEDBACKS -->

        <?php else: ?>

            <section class="lista-feedbacks">

                <div class="lista-cabecalho">

                    <h2>Histórico de feedbacks</h2>

                    <span>
                        <?= count($feedbacks) ?>
                        <?= count($feedbacks) === 1 ? 'registro' : 'registros' ?>
                    </span>

                </div>

                <?php foreach ($feedbacks as $feedback): ?>

                    <?php

                    /*
                    |--------------------------------------------------------------------------
                    | Informações do feedback
                    |--------------------------------------------------------------------------
                    */

                    $servico = $feedback['servico']
                        ?? 'Serviço não informado';

                    $assunto = $feedback['assunto']
                        ?? 'Sem assunto';

                    $comentario = $feedback['comentario']
                        ?? '';

                    $categoria = $feedback['categoria']
                        ?? '';

                    $data = 'Data não disponível';

                    if (!empty($feedback['created_at'])) {

                        $timestamp = strtotime(
                            $feedback['created_at']
                        );

                        if ($timestamp !== false) {
                            $data = date('d/m/Y', $timestamp);
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Buscar a análise mais recente
                    |--------------------------------------------------------------------------
                    */

                    $analisesChatbot = $feedback['analises_chatbot']
                        ?? $feedback['analisesChatbot']
                        ?? [];

                    $analiseIA = [];

                    if (is_array($analisesChatbot) && !empty($analisesChatbot)) {

                        // O Laravel já envia as análises em ordem decrescente.
                        // Portanto, a primeira posição é a mais recente.
                        $analiseIA = reset($analisesChatbot);

                        if (!is_array($analiseIA)) {
                            $analiseIA = [];
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Definir status exibido
                    |--------------------------------------------------------------------------
                    */

                    $statusAtendimento = $analiseIA['status_atendimento']
                        ?? '';

                    $status = !empty($statusAtendimento)
                        ? $statusAtendimento
                        : ($feedback['status'] ?? 'pendente');

                    /*
                    |--------------------------------------------------------------------------
                    | Verificar respostas
                    |--------------------------------------------------------------------------
                    */

                    $statusAprovacao = $analiseIA['status_aprovacao']
                        ?? '';

                    $respostaIA = $analiseIA['resposta_gerada']
                        ?? '';

                    $respostaManual = $analiseIA['resposta_administrador']
                        ?? '';

                    $respostaEnviadaEm = $analiseIA['resposta_enviada_em']
                        ?? null;

                    $respostaEnviada = !empty($respostaEnviadaEm);

                    $respostaFinal = '';
                    $responsavelResposta = '';

                    // Resposta manual do administrador.
                    if (
                        !empty($respostaManual) &&
                        $respostaEnviada
                    ) {

                        $respostaFinal = $respostaManual;
                        $responsavelResposta = 'Administrador';

                    // Resposta automática da IA.
                    } elseif (
                        $statusAprovacao === 'aprovada' &&
                        !empty($respostaIA) &&
                        $respostaEnviada
                    ) {

                        $respostaFinal = $respostaIA;
                        $responsavelResposta = 'Assistente virtual';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Data da resposta
                    |--------------------------------------------------------------------------
                    */

                    $dataResposta = '';

                    if ($respostaEnviadaEm) {

                        $timestampResposta = strtotime(
                            $respostaEnviadaEm
                        );

                        if ($timestampResposta !== false) {

                            $dataResposta = date(
                                'd/m/Y H:i',
                                $timestampResposta
                            );
                        }
                    }

                    ?>

                    <article class="feedback-card">

                        <!-- CABEÇALHO DO CARD -->

                        <div class="feedback-topo">

                            <div>

                                <span class="categoria">

                                    <?= escapar(
                                        $categoria === 'elogio'
                                            ? 'Elogio'
                                            : 'Reclamação'
                                    ) ?>

                                </span>

                                <h3>
                                    <?= escapar($assunto) ?>
                                </h3>

                            </div>

                            <span class="status <?= escapar(classeStatus($status)) ?>">

                                <?= escapar(nomeStatus($status)) ?>

                            </span>

                        </div>

                        <!-- SERVIÇO -->

                        <p class="servico">
                            Serviço: <?= escapar($servico) ?>
                        </p>

                        <!-- COMENTÁRIO -->

                        <p class="comentario">
                            <?= nl2br(escapar($comentario)) ?>
                        </p>

                        <!-- RESPOSTA DA EMPRESA -->

                        <?php if (!empty($respostaFinal)): ?>

                            <div class="resposta-ia">

                                <div class="resposta-ia-titulo">

                                    <strong>
                                        Resposta da empresa
                                    </strong>

                                    <span>
                                        <?= escapar($responsavelResposta) ?>
                                    </span>

                                </div>

                                <p>
                                    <?= nl2br(escapar($respostaFinal)) ?>
                                </p>

                                <?php if (!empty($dataResposta)): ?>

                                    <small>
                                        Respondido em <?= escapar($dataResposta) ?>
                                    </small>

                                <?php endif; ?>

                            </div>

                        <!-- FEEDBACK SEM RESPOSTA -->

                        <?php elseif (!empty($analiseIA)): ?>

                            <div class="resposta-ia-pendente">

                                <strong>
                                    Seu feedback está sendo acompanhado.
                                </strong>

                                <p>
                                    Nossa equipe está acompanhando sua manifestação
                                    e você poderá consultar a resposta por aqui.
                                </p>

                            </div>

                        <?php endif; ?>

                        <!-- RODAPÉ DO CARD -->

                        <div class="feedback-rodape">

                            <span>
                                Enviado em <?= escapar($data) ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

    </main>

    <!-- FOOTER -->

    <footer class="footer">

        <p>
            © <?= date('Y') ?> Insight CX. Todos os direitos reservados.
        </p>

        <span>
            Sua experiência importa.
        </span>

    </footer>

</body>

</html>
