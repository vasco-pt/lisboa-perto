# Lisboa+Perto

Site para comunicar problemas na rua, como um buraco na estrada ou um candeeiro apagado, e acompanhar a sua resolução. É um exercício académico, sem ligação à Câmara Municipal de Lisboa.

> Trabalho de grupo da licenciatura em Tecnologias de Informação, na Faculdade de Ciências da Universidade de Lisboa, publicado com o acordo do grupo. Esta é uma cópia preparada para leitura: o histórico, os relatórios e os dados internos ficaram de fora.

## A minha parte

Trabalhei um pouco em tudo: base de dados, contas, registo de ocorrências com fotografias, pesquisa e área dos funcionários. A exceção foi o serviço SOAP, feito pelos colegas, que não está nesta cópia.

## O que faz

- O cidadão cria conta, comunica um problema, escolhe a categoria e junta uma fotografia.
- Cada ocorrência passa por três estados: registada, aberta e resolvida.
- No fim, quem comunicou pode dar a sua opinião.
- Os funcionários têm uma área própria, com filtros, mudança de estado e estatísticas.

## Arrancar

Precisa de PHP e MySQL, por exemplo com o XAMPP.

1. Criar uma base de dados e importar `SQL/tables.sql`.
2. Copiar `PHP/abreconexao.exemplo.php` para `PHP/abreconexao.php` e preencher.
3. Abrir `PHP/home.php`.

Os utilizadores do SQL são fictícios. As imagens do site original não estão incluídas.

**Não está pronto para uso real.** É um dos primeiros trabalhos da licenciatura. Falta-lhe, por exemplo, verificar o tipo dos ficheiros enviados.
