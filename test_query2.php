<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data_ini = '2024-01-01';
$data_fim = '2026-03-06';
$data = 'DT_ATENDIMENTO';
$prestador = '5457';
$tipo_prestador = 'CD_PRESTADOR';

echo "Buscando dados no banco de dados...\n";

// Simulando a query do controller PagamentoController
$dados1 = \App\Models\Repasse::whereBetween($data, [$data_ini, $data_fim])
            ->where($tipo_prestador, $prestador)
            ->get();

// Filtro de status exatamente igual ao controller
$status = '%%';

if($status == '%%'){
    $dados = $dados1;
}else{
    $repassesModel = new \App\Models\Repasse();
    $dados = $dados1->where('status',  $repassesModel->abrev($status));
}

// O agrupamento exatamente igual ao controller
$grupos = $dados->groupBy('status');
foreach($grupos as $key => $grupo){
    $grupos[$key] = $grupo->sum('pago');
}

echo "\nResultados do agrupamento de valores (\$grupos):\n";
foreach($grupos as $key => $valor) {
    echo "Status: " . $key . " -> R$ " . number_format($valor, 2, ',', '.') . "\n";
}

echo "\nChecando um registro aleatorio para ver os atributos virtuais:\n";
$primeiro = $dados->first();
if ($primeiro) {
    echo "Chave: " . $primeiro->chave . "\n";
    echo "Paciente: " . $primeiro->PACIENTE . "\n";
    echo "Status (Virtual): " . $primeiro->status . "\n";
    echo "Label (Virtual): " . $primeiro->label . "\n";
    echo "Pago (Virtual): " . $primeiro->pago . "\n";
    
    $historicos = \App\Models\Historico::where('chave', $primeiro->chave)->get();
    echo "Historicos no banco para esta chave (" . count($historicos) . "):\n";
    foreach($historicos as $h) {
        echo "- ID: {$h->id}, Status: {$h->status}, Valor Pago: {$h->valor_pago}\n";
    }
} else {
    echo "Nenhum dado retornado apos o filtro.\n";
}
?>
