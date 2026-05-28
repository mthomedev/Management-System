# Sistema de Gestão de Produtos (Console PHP)

Um sistema robusto e leve desenvolvido em PHP puro para execução via terminal. O projeto simula um CRUD (Create, Read, Update, Delete) completo de produtos, utilizando conceitos avançados de Programação Orientada a Objetos (POO) e persistência de dados em arquivos JSON.

A arquitetura do projeto foi desenhada seguindo o princípio de separação de conceitos, dividindo o sistema entre uma **Interface de Usuário (View)** e um **Gerenciador de Dados (Controller/Model)**.

---

## Funcionalidades

- **Cadastrar Produto:** Geração automática de ID único, validação de tipos de dados e salvamento imediato.
- **Listagem Inteligente:** Exibição dos produtos em formato de tabela alinhada no terminal, com ordenação alfabética automática por nome.
- **Busca Parcial (Case-Insensitive):** Encontre produtos digitando apenas parte do nome, sem se preocupar com letras maiúsculas ou minúsculas.
- **Edição Flexível:** Permite alterar dados do produto. Caso o usuário pressione `Enter` sem digitar nada, o sistema mantém inteligentemente o valor atual.
- **Remoção com Confirmação:** Evita exclusões acidentais solicitando uma confirmação booleana antes de deletar o item e reindexar o banco de dados.
- **Painel de Estatísticas:** Exibe dados calculados em tempo real:
  - Total de tipos de itens cadastrados.
  - Quantidade total de unidades físicas no estoque.
  - Média de preço dos produtos.
  - Gráfico/Contagem de produtos disponíveis e indisponíveis.

---

## Estrutura do Projeto

O projeto é composto por três arquivos principais:

| Arquivo           | Função                                                                                                                                                    |
| :---------------- | :-------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `index.php`       | **Interface do Usuário.** Cuida do loop do menu, captura de inputs do teclado (`STDIN`), limpeza de tela multiplataforma e validações de dados.           |
| `Gerenciador.php` | **O Cérebro da Aplicação.** Classe que encapsula o array de produtos, manipula a lógica de negócios (CRUD, ordenação, filtros) e gerencia o arquivo JSON. |
| `produtos.json`   | **O Banco de Dados.** Arquivo de texto gerado automaticamente para persistir os dados do sistema de forma legível (_Pretty Print_).                       |

---

## Detalhes Técnicos e Decisões de Design

### 1. Encapsulamento e Segurança

A lista de produtos é protegida dentro da classe `GerenciadorProdutos` como uma propriedade `private`. Isso impede que a interface altere ou apague os dados acidentalmente de forma externa, garantindo a integridade dos registros.

### 2. Otimização com Funções Nativas

Em vez de loops `foreach` genéricos para todas as tarefas, o sistema utiliza o poder de processamento nativo do PHP (escrito em C) para operações complexas:

- `usort` com `strcasecmp` para ordenação alfabética sem distinção de caixa.
- `array_filter` com `str_contains` para filtragem de busca ágil.
- `array_values` para reindexação consecutiva de chaves após exclusões, evitando buracos na memória.

### 3. Validação "Loop Prego"

As funções auxiliares de leitura no terminal utilizam loops de barreira (`while(true)`). O usuário só consegue avançar no sistema quando fornecer um dado no formato estrito exigido (`ctype_digit` para inteiros, `is_numeric` para preços, etc.), blindando a aplicação contra quebras (_crashes_).

---

## Pré-requisitos

- PHP 8.0 ou superior instalado na sua máquina.
- Terminal (Prompt de Comando, PowerShell, Bash ou Git Bash).

---

## Execução

1. Clone ou baixe os arquivos do projeto para uma pasta no seu computador.
2. Abra o terminal na raiz do projeto.
3. Execute o comando abaixo para iniciar o sistema:

```bash
php index.php
```

## Licença

Este projeto foi desenvolvido para fins educacionais e de demonstração de práticas recomendadas em arquitetura de software com PHP Console. Sinta-se livre para clonar, modificar e expandir!
