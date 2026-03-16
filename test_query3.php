<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data_ini = '2024-01-01';
$data_fim = '2026-03-06';
$data = 'DT_ATENDIMENTO';
$prestador = '5457';
$tipo_prestador = 'CD_PRESTADOR_REPASSE'; // <- TESTANDO COMO PRESTADOR DE REPASSE

echo "Buscando dados no banco de dados como PRESTADOR DE REPASSE...\n";

// Simulando a query do controller PagamentoController
$dados1 = \App\Models\Repasse::whereBetween($data, [$data_ini, $data_fim])
            ->where($tipo_prestador, $prestador)
            ->get();

echo "Total de registros encontrados no banco: " . $dados1->count() . "\n";

$patients = $dados1->pluck('PACIENTE')->unique()->values()->all();
echo "\nTotal de pacientes unicos: " . count($patients) . "\n";
foreach($patients as $index => $p) {
    if ($index < 10) {
        echo "- $p\n";
    }
}
if(count($patients) > 10) {
    echo "- ... e mais " . (count($patients) - 10) . " pacientes.\n";
}

?>
