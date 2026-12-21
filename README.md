# Portal de Atendimento

Plugin para GLPI 11 que dá um visual novo à página inicial de quem abre chamados (`/Helpdesk`), na linguagem das placas
de rodovia, e deixa o menu do portal mais curto.

## O que muda

- **Placa verde no topo**, com o título, a busca e os cartões configurados no GLPI. O primeiro cartão ganha destaque.
- **Título com o nome da pessoa:** "Como podemos ajudar, Marina?". Se a entidade tiver um título próprio, ele é mantido.
- **Abas e lista de chamados do GLPI**, com o visual novo. Em telas estreitas a lista mostra menos colunas; no celular ficam
  título, status e última atualização.
- **Menu sem Catálogo de serviços e Reservas**, em todas as páginas do portal. "Home" vira "Início".
- **Aviso do gestor**, com data para sair do ar.
- **Tema claro e escuro**, conforme o tema que a pessoa escolheu no GLPI.

O visual só muda na página inicial; as outras páginas do portal recebem apenas o menu mais curto. A interface dos técnicos
não muda.

Tirar um item do menu não bloqueia a página: quem tem o endereço continua entrando. Para bloquear, use os direitos do perfil.

## Cartões, título e busca

Continuam sendo configurados no GLPI, em **Administração > Entidades > Página inicial do Helpdesk**. Os cartões também
podem vir de **Administração > Perfis > Página inicial do Helpdesk**; quando o perfil tem cartões, valem os dele.

A ordem dos cartões na placa é a do GLPI. As ilustrações dos cartões e do fundo não aparecem.

## Instalação

Requer GLPI 11.0 e PHP 8.2.

1. Copie esta pasta para `plugins/portalatendimento` no servidor do GLPI. O nome da pasta precisa ser esse.
2. Em **Configurar > Plug-ins**, clique em **Instalar** e depois em **Habilitar**.

O plugin não cria tabelas e não altera arquivos do GLPI. Desabilitar devolve a página e o menu originais; desinstalar apaga
também o aviso.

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

- Em contas compartilhadas (praça, cabine), o nome no título é o da conta.
- O visual do plugin vale por cima do CSS escrito em **Customização de IU** da entidade. Para manter uma regra sua nesta
  página, use `!important`.
- Os itens tirados do menu estão em `src/Menu.php`.

## Licença

GPL-3.0-or-later.
"# portalatendimento" 
