🎬 Avaliação Outsera

Fala! Este projeto foi desenvolvido como parte de um desafio técnico da Outsera.

A proposta é construir uma API REST em PHP capaz de identificar os produtores que possuem o menor e o maior intervalo entre dois prêmios consecutivos, utilizando os dados disponibilizados em um arquivo CSV.

A ideia foi manter a aplicação simples, organizada e funcional, sem complicar o que não precisava ser complicado. 🙂

🚀 Tecnologias utilizadas

PHP 8.5 – Linguagem principal.

SQLite – Banco de dados em memória.

PDO – Comunicação com o banco de dados.

Composer – Gerenciamento de dependências e autoload.

PHPUnit 13 – Testes de integração.

Git – Controle de versão.

📁 Estrutura do projeto

avaliacao-outsera/
│
├── data/
│   └── Movielist.csv
│
├── public/
│   └── index.php
│
├── src/
│   ├── Controllers/
│   │   └── ProducerController.php
│   │
│   ├── Database/
│   │   ├── Connection.php
│   │   └── Migrations.php
│   │
│   ├── Routes/
│   │   └── Route.php
│   │
│   └── Services/
│       ├── CsvImporter.php
│       └── ProducerService.php
│
├── tests/
│   └── ProducerApiTest.php
│
├── .gitignore
├── composer.json
├── composer.lock
├── phpunit.xml
└── README.md

⚙️ Como executar o projeto

1. Pré-requisitos

Antes de começar, você precisa ter instalado:

PHP 8.5 ou compatível com as dependências utilizadas.

Extensão PDO SQLite habilitada no PHP.

Composer.

Git.

2. Clonar o repositório

git clone https://github.com/brunobdelgado/avaliacao-outsera.git

Entre na pasta do projeto:

cd avaliacao-outsera

3. Instalar as dependências

Execute:

composer install

O Composer ficará responsável por instalar as dependências e configurar o autoload das classes.

4. Executar a aplicação

Inicie o servidor embutido do PHP:

php -S localhost:8000 -t public public/index.php

Pronto! A aplicação estará disponível em:

http://localhost:8000

🔎 Endpoint disponível

Consultar intervalos dos produtores

Método: GET

Rota:

/api/producers/intervals

URL completa:

http://localhost:8000/api/producers/intervals

Exemplo de resposta

{
    "min": [
        {
            "producer": "Joel Silver",
            "interval": 1,
            "previousWin": 1990,
            "followingWin": 1991
        }
    ],
    "max": [
        {
            "producer": "Matthew Vaughn",
            "interval": 13,
            "previousWin": 2002,
            "followingWin": 2015
        }
    ]
}

Onde:

min: produtor ou produtores com o menor intervalo entre premiações consecutivas.

max: produtor ou produtores com o maior intervalo entre premiações consecutivas.

producer: nome do produtor.

interval: quantidade de anos entre as premiações.

previousWin: ano da premiação anterior.

followingWin: ano da premiação seguinte.

🧠 Como funciona

O funcionamento da aplicação foi dividido em algumas responsabilidades para deixar o código mais organizado e facilitar a manutenção.

Connection: estabelece a conexão com o SQLite utilizando um banco em memória.

Migrations: cria as tabelas necessárias para armazenar filmes, produtores e seus relacionamentos.

CsvImporter: lê o arquivo CSV, interpreta os dados e cadastra os registros no banco.

ProducerService: consulta os produtores vencedores e calcula os intervalos entre premiações consecutivas.

ProducerController: organiza o resultado e disponibiliza a resposta em JSON.

Route: identifica a rota e o método HTTP, direcionando a requisição para o controller correspondente.

Para o cálculo dos intervalos, foi utilizada a função SQL LAG() com PARTITION BY e ORDER BY, permitindo identificar a premiação anterior de cada produtor diretamente na consulta.

O banco é criado em memória e os dados são importados durante a inicialização da aplicação. Dessa forma, não é necessário configurar ou manter um arquivo de banco de dados.

🧪 Testes

A aplicação conta com testes de integração utilizando PHPUnit.

Os testes verificam os principais comportamentos da API:

Cenário

Status esperado

Consulta dos intervalos

200

Método HTTP não permitido

405

Rota inexistente

404

Executar os testes

Na raiz do projeto, execute:

vendor/bin/phpunit

No Windows, também é possível utilizar:

.\vendor\bin\phpunit.bat

Os testes utilizam SQLite em memória, recriando a estrutura do banco e importando os dados do CSV para cada cenário.

📌 Considerações finais

O desenvolvimento deste projeto foi uma oportunidade de trabalhar com leitura e interpretação de arquivos CSV, manipulação de dados relacionais, consultas SQL e construção de uma API REST em PHP.

Busquei manter uma estrutura simples, com responsabilidades separadas e sem adicionar dependências desnecessárias.

Valeu por conferir o projeto! 🚀

Desenvolvido por Bruno Delgado

GitHub