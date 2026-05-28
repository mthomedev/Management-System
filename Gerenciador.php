<?php
// Gerenciador.php

class GerenciadorProdutos { // Criação de classe e propriedade
    private string $arquivoJson = 'produtos.json';
    private array $produtos = []; // Criando arquivo JSON para armazenar infos dos produtos

    public function __construct() {
        if (file_exists($this->arquivoJson)) { // Verifica se o arquivo JSON existe
            $conteudo = file_get_contents($this->arquivoJson);
            $this->produtos = json_decode($conteudo, true) ?? [];
        }
    }

    private function salvar(): void { //Void para não retornar valor
        file_put_contents($this->arquivoJson, json_encode($this->produtos, JSON_PRETTY_PRINT));
    }


    // CRUD
    public function cadastrar(string $nome, int $quantidade, float $preco, bool $disponivel): array {
        $id = count($this->produtos) > 0 ? max(array_column($this->produtos, 'id')) + 1 : 1; // Verifica se há um ID cadastrado, extraindo os IDs dos produtos
        // Utiliza max pra verificar o maior ID e incrementa +1 para o proximo produto ": 1" caso esteja vazio será definido como 1
        
        $novoProduto = [
            'id' => $id,
            'nome' => $nome,
            'quantidade' => $quantidade,
            'preco' => $preco,
            'disponivel' => $disponivel
        ]; // Criação do array associativo para armazenamento

        $this->produtos[] = $novoProduto;
        $this->salvar();
        return $novoProduto;
    }

    public function listar(): array {
        $lista = $this->produtos;
        usort($lista, function($a, $b) { 
            return strcasecmp($a['nome'], $b['nome']); // Ordenação alfabética case-insensitive usando strcasecmp para comparar os nomes dos produtos
        });
        return $lista;
    }

    public function buscarPorNome(string $termo): array {
        return array_filter($this->produtos, function($produto) use ($termo) { // "Use" injetando a variável termo pra dentro da função
            return str_contains(mb_strtolower($produto['nome']), mb_strtolower($termo));
        });
    }

    public function buscarPorId(int $id): ?array {
        foreach ($this->produtos as $produto) {
            if ($produto['id'] === $id) {
                return $produto;
            }
        }
        return null;
    }

    public function editar(int $id, array $dadosAtualizados): bool {
        foreach ($this->produtos as $chave => $produto) {
            if ($produto['id'] === $id) {
                // Mescla os dados antigos com os novos
                $this->produtos[$chave] = array_merge($produto, $dadosAtualizados);
                $this->salvar();
                return true;
            }
        }
        return false; // Retornará false caso o ID especificado não seja encontrado
    }

    public function remover(int $id): bool {
        foreach ($this->produtos as $chave => $produto) {
            if ($produto['id'] === $id) {
                unset($this->produtos[$chave]);
                $this->produtos = array_values($this->produtos); // Reindexa o array
                $this->salvar();
                return true;
            }
        }
        return false;
    }

    public function obterEstatisticas(): array {
        $totalProdutos = count($this->produtos);
        $totalEstoque = 0;
        $somaPrecos = 0;
        $qtdDisponiveis = 0;

        foreach ($this->produtos as $p) {
            $totalEstoque += $p['quantidade'];
            $somaPrecos += $p['preco'];
            if ($p['disponivel']) {
                $qtdDisponiveis++;
            }
        }

        $mediaPreco = $totalProdutos > 0 ? $somaPrecos / $totalProdutos : 0;

        return [
            'total_itens_cadastrados' => $totalProdutos,
            'total_unidades_estoque' => $totalEstoque,
            'media_preco' => $mediaPreco,
            'disponiveis' => $qtdDisponiveis,
            'indisponiveis' => $totalProdutos - $qtdDisponiveis
        ];
    }
}