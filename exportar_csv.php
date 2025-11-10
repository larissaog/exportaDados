<?php
// exportar dados em csv (compativel com excel)
// este script exporta os dados da tabela contatos_demo para um arquivo CSV
// ao ser acessado, ele faz o download automático do arquivo.
require __DIR__ . '/includes/db.php';

// 2) consulta dos dados no banco

$sql = 'SELECT  id, nome, email, telefone, cidade, data_cadastro
        FROM contatos_demo
        ORDER BY id ASC'; //ASC odem crescente
// prepara a consulta SQL
$st = db()-> prepare ($sql);
// executa a consulta no banco
$st -> execute();
// fetchAll()-> busca todos os registros e retorna como um array associativo
$rows= $st->fetchAll (PDO::FETCH_ASSOC);


// 3) CABEÇALHOS http para download

// aqui definimos o nome do arquivo que será baixado
$arquivo='contatos_demo.csv';

// informa ao navegador que o conteúdo é CSV e está em UTF-8
header('Content-Type: text/csv; charset=UTF-8');

// força o download do arquivo, com o nome definido acima
header('Content-Disposition: attachment; filename="' .$arquivo . '"');

// ajuda o excel e outros programas reconhecer o arquivo como UFT-8
// sem isso, acentos podem aparecer errados (ex. "joão" vira "joÃ£o")
echo "\xEF\xBB\xBF";

// 3) geração do arquivo CSV 

// fopen ('php://output', 'w') abre a saida do PHP para enviar o conteudo direto pro navegador
// ou seja, o arquivo é gerado "ao vivo" sem salvar nada no servidor
$out = fopen('php://output', 'w');

// cabeçalho do CSV (nomes das colunas)
fputcsv($out, ['ID', 'Nome', 'E-mail', 'Telefone', 'Cidade', 'Data de Cadastro']);

// loop para escrecver cada linha na tabela
foreach ($rows as $r){
    // fputcsv() converte o array em uma linha CSV (separada por vírgulas)
    fputcsv($out, [
        $r['id'],
        $r['nome'],
        $r['email'],
        $r['telefone'],
        $r['cidade'],
        $r['data_cadastro'], 
    ]);
}

// 5) finalização do arquivo

// fecha a saida de escrita
fclose($out);

// encerra o script imediatamente 
exit;

?>
