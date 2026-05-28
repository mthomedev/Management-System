<?php
require_once 'Gerenciador.php';
$gerenciador = new GerenciadorProdutos();

// -------------------------------------------------------------
 
function lerString(string $mensagem, string $padrao = ''): string {
    while (true) {
        echo $mensagem . ($padrao !== '' ? " [$padrao]" : "") . ": ";
        $input = trim(fgets(STDIN));
        
        if ($input === '' && $padrao !== '') return $padrao; // Se o input for enviado vazio, retorna o valor padrão
        if ($input !== '') return $input; // Se o input for diferente de vazio, retorna o valor digitado
        
        echo "Erro: O campo não pode ficar em branco.\n";
    }
}

function lerInteiro(string $mensagem, ?int $padrao = null): int {
    while (true) {
        echo $mensagem . ($padrao !== null ? " [$padrao]" : "") . ": ";
        $input = trim(fgets(STDIN));
        
        if ($input === '' && $padrao !== null) return $padrao;
        if (ctype_digit($input)) return (int)$input; // Verifica se o input é composto apenas por dígitos, garantindo que seja um número inteiro positivo
        
        echo "Erro: Digite um número inteiro válido.\n";
    }
}

function lerFloat(string $mensagem, ?float $padrao = null): float {
    while (true) {
        echo $mensagem . ($padrao !== null ? " [$padrao]" : "") . ": ";
        $input = trim(fgets(STDIN));
        
        if ($input === '' && $padrao !== null) return $padrao;
        if (is_numeric($input) && (float)$input >= 0) return (float)$input;
        
        echo "Erro: Digite um valor numérico válido (Ex: 19.99).\n";
    }
}

function lerBooleano(string $mensagem, ?bool $padrao = null): bool {
    $sugestao = $padrao !== null ? ($padrao ? 'S/n' : 's/N') : 'S/N';
    while (true) {
        echo "$mensagem ($sugestao): ";
        $input = trim(fgets(STDIN));
        
        if ($input === '' && $padrao !== null) return $padrao;
        
        $input = strtoupper($input);
        if ($input === 'S') return true;
        if ($input === 'N') return false;
        
        echo "Erro: Responda apenas com 'S' para Sim ou 'N' para Não.\n";
    }
}

function limparTela() {
    PHP_OS_FAMILY === 'Windows' ? system('cls') : system('clear');
}

// --- LOOP INFINITO DO MENU (Regra 5) ---
while (true) {
    echo "\n=========================================\n";
    echo "      SISTEMA DE GESTÃO DE PRODUTOS      \n";
    echo "=========================================\n";
    echo " 1. Cadastrar Novo Produto\n";
    echo " 2. Listar Todos os Produtos\n";
    echo " 3. Buscar Produto por Nome\n";
    echo " 4. Editar Produto Existente\n";
    echo " 5. Remover Produto\n";
    echo " 6. Visualizar Estatísticas\n";
    echo " 0. Sair do Sistema\n";
    echo "-----------------------------------------\n";
    echo "Escolha uma opção: ";
    
    $opcao = trim(fgets(STDIN));

    switch ($opcao) {
        case '1':
            limparTela();
            echo ">>> CADASTRAR NOVO PRODUTO <<<\n\n";
            $nome = lerString("Nome do produto");
            $quantidade = lerInteiro("Quantidade em estoque");
            $preco = lerFloat("Preço unitário");
            $disponivel = lerBooleano("Disponível para venda?", true);

            if ($quantidade === 0 && $disponivel) {
            echo "Produto sem estoque não pode estar disponível.";
            break;
            } else {
            $gerenciador->cadastrar($nome, $quantidade, $preco, $disponivel);

            echo "\nProduto cadastrado com sucesso!\n";
            break;
            }

        case '2':
            limparTela();
            echo ">>> LISTA DE PRODUTOS (Ordem Alfabética) <<<\n\n";
            $produtos = $gerenciador->listar();
            
            if (empty($produtos)) {
                echo "Nenhum produto cadastrado até o momento.\n";
            } else {
                printf("%-4s | %-20s | %-8s | %-10s | %-10s\n", "ID", "Nome", "Qtd", "Preço", "Disponível");
                echo str_repeat("-", 62) . "\n";
                foreach ($produtos as $p) {
                    printf(
                        "%-4d | %-20s | %-8d | R$ %-7.2f | %-10s\n",
                        $p['id'],
                        strlen($p['nome']) > 20 ? substr($p['nome'], 0, 17) . '...' : $p['nome'],
                        $p['quantidade'],
                        $p['preco'],
                        $p['disponivel'] ? 'Sim' : 'Não'
                    );
                }
            }
            break;

        case '3':
            limparTela();
            echo ">>> BUSCAR PRODUTO <<<\n\n";
            echo "Digite o termo de busca: ";
            $termo = trim(fgets(STDIN));
            
            $resultados = $gerenciador->buscarPorNome($termo);
            
            if (empty($resultados)) {
                echo "\nNenhum produto correspondente a '$termo' foi encontrado.\n";
            } elseif ($termo === '') {
                echo "Digite um termo válido.\n";
            } else {
                echo "\nResultados encontrados:\n";
                printf("%-4s | %-20s | %-8s | %-10s | %-10s\n", "ID", "Nome", "Qtd", "Preço", "Disponível");
                echo str_repeat("-", 62) . "\n";
                foreach ($resultados as $p) {
                    printf(
                        "%-4d | %-20s | %-8d | R$ %-7.2f | %-10s\n",
                        $p['id'],
                        $p['nome'],
                        $p['quantidade'],
                        $p['preco'],
                        $p['disponivel'] ? 'Sim' : 'Não'
                    );
                }
            }
            break;

        case '4':
            limparTela();
            echo ">>> EDITAR PRODUTO <<<\n\n";
            $id = lerInteiro("Digite o ID do produto que deseja editar");
            $produto = $gerenciador->buscarPorId($id);

            if (!$produto) {
                echo "\nErro: Produto com o ID $id não foi encontrado.\n";
            } else {
                echo "\nEditando: {$produto['nome']} (Pressione Enter para manter o valor atual)\n\n";
                
                $novoNome = lerString("Nome", $produto['nome']);
                $novaQtd = lerInteiro("Quantidade", $produto['quantidade']);
                $novoPreco = lerFloat("Preço", $produto['preco']);
                $novoDisponivel = lerBooleano("Disponível?", $produto['disponivel']);

                $gerenciador->editar($id, [
                    'nome' => $novoNome,
                    'quantidade' => $novaQtd,
                    'preco' => $novoPreco,
                    'disponivel' => $novoDisponivel
                ]);
                echo "\nProduto atualizado com sucesso!\n";
            }
            break;

        case '5':
            limparTela();
            echo ">>> REMOVER PRODUTO <<<\n\n";
            $id = lerInteiro("Digite o ID do produto que deseja remover");
            $produto = $gerenciador->buscarPorId($id);

            if (!$produto) {
                echo "\nErro: Produto com o ID $id não foi encontrado.\n";
            } else {
                echo "Atenção: Deseja realmente excluir o produto '{$produto['nome']}'?\n";
                $confirmacao = lerBooleano("Confirmar exclusão?", false);
                
                if ($confirmacao) {
                    $gerenciador->remover($id);
                    echo "\nProduto removido com sucesso.\n";
                } else {
                    echo "\nOperação cancelada pelo usuário.\n";
                }
            }
            break;

        case '6':
            limparTela();
            echo ">>> ESTATÍSTICAS DO SISTEMA <<<\n\n";
            $stats = $gerenciador->obterEstatisticas();
            
            echo "• Total de Tipos de Produtos Cadastrados : " . $stats['total_itens_cadastrados'] . "\n";
            echo "• Quantidade Total de Itens no Estoque    : " . $stats['total_unidades_estoque'] . " unidades\n";
            echo "• Média de Preço dos Produtos            : R$ " . number_format($stats['media_preco'], 2, ',', '.') . "\n";
            echo "• Produtos Disponíveis para Venda        : " . $stats['disponiveis'] . "\n";
            echo "• Produtos Indisponíveis (Esgotados)     : " . $stats['indisponiveis'] . "\n";
            break;

        case '0':
            echo "\nFechando o sistema... Até mais!\n";
            exit(0);

        default:
            echo "\nOpção inválida! Escolha um número de 0 a 6.\n";
            break;
    }
}