/* O que o CSS não alcança. Se este arquivo não carregar, o portal continua funcionando. */
(() => {
    'use strict';

    // Fonte do tema. Entra por aqui para não atrasar a página em rede sem internet: aí vale a Arial.
    const fonte = document.createElement('link');
    fonte.rel = 'stylesheet';
    const familia = getComputedStyle(document.body).getPropertyValue('--pa-fonte').split(',')[0].replace(/["']/g, '').trim() || 'Barlow';
    fonte.href = `https://fonts.googleapis.com/css2?family=${familia.replaceAll(' ', '+')}:wght@400;500;600;700&display=swap`;
    document.head.append(fonte);

    const criar = (tag, classe, valor) => {
        const elemento = document.createElement(tag);
        elemento.className = classe;
        elemento.textContent = valor;
        return elemento;
    };

    // Nome da pessoa no lugar do perfil e da foto. O GLPI traz dois menus, um por largura de tela.
    for (const menu of document.querySelectorAll('.topbar .user-menu')) {
        const nome = menu.querySelector('.dropdown-header')?.textContent.trim();
        if (nome) {
            menu.querySelector('.user-menu-dropdown-toggle')?.append(criar('span', 'pa-usuario', nome));
        }
    }
    const botao = document.querySelector('.topbar .navbar-toggler');
    if (botao) {
        botao.append(criar('span', 'pa-menu', 'Menu'));
        botao.setAttribute('aria-label', 'Menu');
    }
    // O GLPI não marca a página inicial no menu.
    (document.querySelector('.topbar .nav-item.active > .nav-link')
        ?? (location.pathname.endsWith('/Helpdesk') ? document.querySelector('.topbar .nav-link[href$="/Helpdesk"]') : null)
    )?.setAttribute('aria-current', 'page');

    // Páginas do GLPI que não têm título.
    const caminho = location.pathname;
    const titulo = caminho.endsWith('/front/ticket.php') ? 'Seus chamados'
        : caminho.endsWith('/front/helpdesk.faq.php') && !new URLSearchParams(location.search).has('id') ? 'Perguntas frequentes'
        : '';
    if (titulo) {
        document.querySelector('#page')?.prepend(criar('h1', 'pa-titulo-pagina', titulo));
    }

    const bloco = document.querySelector('.pa-linha');
    if (!bloco) {
        return; // daqui para baixo, só a página inicial
    }

    // Título e rótulo antes do campo, para o leitor de tela ouvir na mesma ordem que se vê.
    const busca = document.querySelector('.search-banner-content');
    busca?.prepend(...bloco.querySelectorAll('.pa-titulo, .pa-abrir, .pa-rotulo'));
    busca?.querySelector('#search-input')?.setAttribute('placeholder', 'Ex.: impressora, acesso, rádio');

    // Lembretes: no menu lateral em tela larga, no meio da página nas outras.
    const lembretes = bloco.querySelector('.pa-lembretes');
    const lateral = document.querySelector('#navbar-menu');
    if (lembretes && lateral) {
        const lugar = document.createComment('lembretes');
        lembretes.before(lugar);
        const larga = matchMedia('(min-width: 1200px)');
        const mover = () => (larga.matches ? lateral.append(lembretes) : lugar.after(lembretes));
        larga.addEventListener('change', mover);
        mover();
    }
})();
