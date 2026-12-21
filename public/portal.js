/* Retoques da página inicial que o CSS não alcança: textos da barra e da busca.
   Se este arquivo não carregar, a página continua funcionando. */
(() => {
    'use strict';

    const bloco = document.querySelector('.pa-linha');
    if (!bloco) {
        return; // o arquivo carrega em todo o portal; só a página inicial tem o bloco
    }
    const { nome, primeiroNome } = bloco.dataset;

    const texto = (classe, valor) => {
        const span = document.createElement('span');
        span.className = classe;
        span.textContent = valor;
        return span;
    };

    // O GLPI traz dois menus do usuário, um para tela larga e outro para celular.
    for (const menu of document.querySelectorAll('.topbar .user-menu-dropdown-toggle')) {
        menu.append(texto('pa-usuario', nome), texto('pa-usuario-curto', primeiroNome || nome));
    }
    const menu = document.querySelector('.topbar .navbar-toggler');
    if (menu) {
        menu.append(texto('pa-menu', 'Menu'));
        menu.setAttribute('aria-label', 'Menu');
    }

    // Título e rótulo antes do campo, para o leitor de tela ouvir na mesma ordem que se vê.
    const busca = document.querySelector('.search-banner-content');
    busca?.prepend(...bloco.querySelectorAll('.pa-titulo, .pa-rotulo'));
    busca?.querySelector('#search-input')?.setAttribute('placeholder', 'Ex.: impressora, acesso, rádio');
})();
