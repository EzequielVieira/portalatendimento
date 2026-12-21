# Portal de Atendimento

Plugin para GLPI 11 que dá um visual novo ao portal de quem abre chamados, com um tema por entidade.

## Temas

- **NovaRodovias (padrão):** barra lateral marinho, destaque azul.
- **Nova 364:** barra lateral marinho, destaque verde.
- **Nova 381:** barra lateral laranja, destaque laranja.

Para escolher, vá em **Configurar > Plug-ins**, clique na chave inglesa do **Portal de Atendimento** e, em **Tema de cada
entidade**, aplique um tema à entidade. É preciso o direito de alterar a configuração geral do GLPI.

- Vale a entidade em que a pessoa está trabalhando. Quem tem acesso a mais de uma muda de tema ao trocar de entidade.
- Uma entidade sem tema usa o da entidade acima dela. Se nenhuma tiver tema, vale o NovaRodovias.
- **Remover** faz a entidade voltar a herdar.

## O que muda

- **Todas as páginas do portal:** início, catálogo de serviços, formulários, chamados, reservas e FAQ. A interface dos
  técnicos não muda.
- **Página inicial:** título com o nome da pessoa ("Como podemos ajudar, Marina?"), busca, a solução que espera conferência,
  chamados em andamento, solucionados e até três lembretes públicos.
- **Menu na lateral**, com o botão **Abrir chamado**, que leva ao catálogo de serviços. Em telas estreitas o menu vai para o alto.
  O botão não aparece se a entidade não usa o catálogo ou se a pessoa não pode abrir chamados.
- **Listas de chamados** com menos colunas em telas estreitas; no celular ficam título, status e última atualização.
- **Aviso do gestor**, com data para sair do ar.
- **Modo claro e escuro**, conforme o tema que a pessoa escolheu no GLPI.

## Menu e página inicial

Na mesma tela dos temas, em **Menu e página inicial**, marque o que aparece no portal. Vale para todos os temas e entidades.

- **Menu:** botão Abrir chamado, Início, Catálogo de serviços, Chamados, Reservas, FAQ e outros plug-ins.
- **Página inicial:** solução para conferir, chamados em andamento, chamados solucionados e lembretes.

De início, Catálogo de serviços e Reservas ficam escondidos. Esconder um item não bloqueia a página: quem tem o endereço
continua entrando. Para bloquear, use os direitos do perfil.

## Cartões, título e busca

O título e a busca continuam sendo configurados no GLPI, em **Administração > Entidades > Página inicial do Helpdesk**. Um título
próprio da entidade é mantido.

Os cartões do GLPI só aparecem na página inicial quando a entidade não usa o catálogo de serviços ou a pessoa não pode abrir
chamados.

## Instalação

Requer GLPI 11.0 e PHP 8.2.

1. Copie esta pasta para `plugins/portalatendimento` no servidor do GLPI. O nome da pasta precisa ser esse.
2. Em **Configurar > Plug-ins**, clique em **Instalar** e depois em **Habilitar**.

O plugin não cria tabelas e não altera arquivos do GLPI. Desabilitar devolve a página e o menu originais; desinstalar apaga
também o aviso, os temas e os itens escolhidos.

### Atualização

Substitua a pasta inteira pela versão nova. Em **Configurar > Plug-ins**, clique em **Atualizar** e depois em **Habilitar**.

## Aviso do gestor

Em **Configurar > Plug-ins**, clique na chave inglesa do **Portal de Atendimento**. É preciso o direito de alterar a
configuração geral do GLPI.

- **Aviso:** até 280 caracteres, sem formatação.
- **Tipo:** Informação ou Problema.
- **Mostrar até:** depois disso o aviso some sozinho. Em branco, vale até o fim do dia. Quem abre chamados não vê esta data;
  se houver previsão de retorno, escreva no texto.

O aviso aparece para todos que usam o portal. Para um público específico, use os Lembretes públicos do GLPI.

## Bom saber

- As fontes (Barlow e Barlow Semi Condensed) vêm do Google Fonts. Sem internet, o portal usa Arial.
- As cores, a fonte e o logo de cada tema estão em `public/novarodovias.css`, `public/nova364.css` e `public/nova381.css`.
- Em contas compartilhadas, o nome no título é o da conta.
- O visual do plugin vale por cima do CSS escrito em **Customização de IU** da entidade. Para manter uma regra sua, use `!important`.
- O menu está em `src/Menu.php`.

## Licença

GPL-3.0-or-later.
"# portalatendimento" 
