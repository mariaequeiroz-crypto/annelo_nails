<?php
$tipo_servico = $_POST['tipo_servico'] ?? '';
$cuidados_extras = $_POST['cuidados_extras'] ?? 'Nenhum';
$formatos = $_POST['formato'] ?? [];
$texto_formatos = implode(", ", $formatos);
$aplicacoes = $_POST['aplicacoes'] ?? 'Nenhum';
$cupom = $_POST['cupom'] ?? '';
$qtd = count($formatos);
$atendimento = $_POST['atendimento'] ?? '';
$total = 0;
if ($qtd > 1 || $qtd < 0) {
    echo "Selecione 1 formato! <br>";
    echo "<a href='agendamento.html'>Voltar</a>";
    exit;
}
if ($tipo_servico == "Esmaltacao Simples") {
    $total = 45;
} elseif ($tipo_servico == "Esmaltacao em Gel") {
    $total = 85;
} elseif ($tipo_servico == "Alongamento em Gel") {
    $total = 150;
} else {
    $total = 165;
}
if ($cuidados_extras == "SpaMaos") {
    $total = $total + 45;
} elseif ($cuidados_extras == "Hidratacao") {
    $total = $total + 25;
} elseif ($cuidados_extras == "RemocaoGel") {
    $total = $total + 40;
} elseif ($cuidados_extras == "RemocaoFibra") {
    $total = $total + 45;
} elseif ($cuidados_extras == "CuticulagemExtra") {
    $total = $total + 20;
} elseif ($cuidados_extras == "Fortalecimento") {
    $total = $total + 30;
}
if ($aplicacoes == "Francesinha" || $aplicacoes == "Pedrarias" || $aplicacoes == "Cromado" || $aplicacoes == "Encapsulada") {
    $total = $total + 5;
} elseif ($aplicacoes == "Nenhum") {
    $total = $total + 0;
}
if ($atendimento == 'estudio') {
    $total = $total;
} elseif ($atendimento == 'domicilio') {
    $total = $total + 7;
}
if ($cupom == 'ANNELO10') {
    $total = $total - 10;
}
$msg = "Agendamento - Annelo Nails: Serviço $tipo_servico, formato(s) $texto_formatos, aplicação $aplicacoes e cuidado extra $cuidados_extras. Atendimento: $atendimento. Desconto: $cupom. Total: R$ $total";
$numero = "5511999999999";
$url = "https://api.whatsapp.com/send?phone=$numero&text=" . urlencode($msg);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annelo Nails - Resumo do Agendamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <div class="pizza">
            <img src="unhas.jpg" alt="Logo Annelo Nails" width="200">
        </div>
        <h1>💅 Resumo do Agendamento</h1>
        <p>Serviço: <?php echo $tipo_servico; ?></p>
        <p>Formatos: <?php echo $texto_formatos; ?></p>
        <p>Aplicações: <?php echo $aplicacoes; ?></p>
        <p>Cuidados Extras: <?php echo $cuidados_extras; ?></p>
        <p>Atendimento: <?php echo $atendimento; ?></p>
        <p>Desconto: <?php echo $cupom; ?></p>
        <p>Total: R$ <?php echo $total; ?></p>
        <a href="<?php echo $url; ?>" class="btn wsp" target="_blank">Agendar no WhatsApp</a>
                <a href="index.html" class="btn voltar-inicio">Voltar ao Início</a>
    </div>
</body>
</html>