<?php

/**
 * Laravel-admin - admin builder based on Laravel.
 * @author z-song <https://github.com/z-song>
 *
 * Bootstraper for Admin.
 *
 * Here you can remove builtin form field:
 * Encore\Admin\Form::forget(['map', 'editor']);
 *
 * Or extend custom form field:
 * Encore\Admin\Form::extend('php', PHPEditor::class);
 *
 * Or require js and css assets:
 * Admin::css('/packages/prettydocs/css/styles.css');
 * Admin::js('/packages/prettydocs/js/main.js');
 *
 */

Encore\Admin\Form::forget(['map', 'editor']);

// Thème DEEP (couleurs, typographie, composants) : voir public/css/deep-admin.css
Encore\Admin\Admin::css('/css/deep-admin.css');

// Interface d'administration en français (resources/lang/fr/admin.php et resources/lang/fr.json).
// Le site public n'est pas concerné : ce fichier n'est chargé que sur les routes /admin.
app()->setLocale('fr');

// Masque les champs techniques dans tous les formulaires (ils restent dans la page
// et sont envoyés avec leurs valeurs par défaut : le comportement ne change pas).
Encore\Admin\Admin::script(<<<'JS'
(function () {
    ['created_by', 'updated_by', 'deleted_by', 'created_at', 'updated_at', 'deleted_at'].forEach(function (name) {
        $('form [name="' + name + '"]').closest('.form-group').hide();
    });
})();
JS
);

// Centrage des boutons : le balisage de Laravel-Admin place des espaces insécables autour des
// libellés (« &nbsp;&nbsp;Enregistrer »), ce qui décale texte et icône. On les retire côté
// affichage uniquement, y compris pour les boutons créés dynamiquement (hasMany, modales).
Encore\Admin\Admin::script(<<<'JS'
(function () {
    var SEL = '.btn, .btn-box-tool, .close';
    function clean(el) {
        var kids = Array.prototype.slice.call(el.childNodes);
        kids.forEach(function (n, i) {
            if (n.nodeType === 3) {
                var t = n.nodeValue.replace(/[\u00a0\s]+/g, ' ');
                if (i === 0) t = t.replace(/^\s+/, '');
                if (i === kids.length - 1) t = t.replace(/\s+$/, '');
                if (/^\s*$/.test(t) && kids.length > 1) { el.removeChild(n); return; }
                if (t !== n.nodeValue) n.nodeValue = t;
            } else if (n.nodeType === 1 && (n.tagName === 'I' || n.tagName === 'SPAN' || n.tagName === 'B')) {
                if (n.children.length === 0) {
                    var v = n.textContent;
                    var w = v.replace(/[\u00a0\s]+/g, ' ').replace(/^\s+|\s+$/g, '');
                    if (n.tagName === 'I' && /^[\s\u00a0]*$/.test(v)) w = '';
                    if (w !== v) n.textContent = w;
                }
            }
        });
    }
    function run(root) {
        var $r = $(root);
        $r.find(SEL).addBack(SEL).each(function () {
            if (this.tagName === 'INPUT') return;
            clean(this);
        });
    }
    run(document);
    if (window.MutationObserver) {
        var queued = false;
        new MutationObserver(function () {
            if (queued) return; queued = true;
            setTimeout(function () { queued = false; run(document); }, 30);
        }).observe(document.body, { childList: true, subtree: true });
    }
})();
JS
);

// Dates (jj/mm/aaaa HH:mm) et images (miniatures) uniformes dans tous les tableaux.
App\Support\GridDisplay::register();

// Menu latéral : l'élément actif suit toujours la page affichée (liste, création, modification),
// y compris après une navigation sans rechargement (pjax). Les autres groupes se referment,
// pour que les sous-onglets ne se mélangent pas.
Encore\Admin\Admin::script(str_replace('__ADMIN__', '/' . trim(config('admin.route.prefix'), '/'), <<<'JS'
(function () {
    var ADMIN = '__ADMIN__';
    function sync() {
        var path = location.pathname.replace(/\/+$/, '');
        var best = null, bestLen = -1;
        $('.sidebar-menu li:not(.treeview) > a[href]').each(function () {
            var p = (this.pathname || '').replace(/\/+$/, '');
            if (!p || this.getAttribute('href') === '#') return;
            var exact = path === p;
            var prefix = p !== ADMIN && path.indexOf(p + '/') === 0;   // /admin/xxx/3/edit appartient à /admin/xxx
            if ((exact || prefix) && p.length > bestLen) { best = this; bestLen = p.length; }
        });
        if (!best) return;
        var $li = $(best).parent();
        var $chain = $li.parents('li.treeview');
        $('.sidebar-menu li').removeClass('active');
        $('.sidebar-menu li.treeview').not($chain).each(function () {
            $(this).removeClass('menu-open').children('ul.treeview-menu').removeClass('menu-open').hide();
        });
        $li.addClass('active');
        $chain.addClass('active');
        $chain.children('ul.treeview-menu').addClass('menu-open').show();
    }
    sync();
    $(document).on('pjax:complete', sync);
})();
JS
));

// Menu d'actions des tableaux (Modifier / Voir / Supprimer) :
//  - libellé « Voir » (la traduction « Affiche » sert aussi à « Affiche 20 lignes ») et retrait du style en ligne imposé par Laravel-Admin ;
//  - le menu est positionné à l'écran (position fixe) : il n'est plus rogné par le cadre du tableau, et s'ouvre vers le haut s'il manque de place en bas.
Encore\Admin\Admin::script(<<<'JS'
(function () {
    function preparer() {
        $('.grid-dropdown-actions .dropdown-menu').removeAttr('style');
        $('.grid-dropdown-actions .dropdown-menu > li > a').each(function () {
            if ($.trim($(this).text()) === 'Affiche') { $(this).text('Voir'); }
        });
    }
    function placer($groupe) {
        var $menu = $groupe.children('.dropdown-menu');
        var bouton = $groupe.children('.dropdown-toggle')[0];
        if (!$menu.length || !bouton) return;
        var r = bouton.getBoundingClientRect();
        var h = $menu.outerHeight();
        var haut = (r.bottom + 8 + h > window.innerHeight - 8 && r.top - 8 - h > 8) ? r.top - 8 - h : r.bottom + 8;
        var fixe = function (nom, valeur) { $menu[0].style.setProperty(nom, valeur, 'important'); };
        fixe('position', 'fixed');
        fixe('left', 'auto');
        fixe('bottom', 'auto');
        fixe('top', Math.round(haut) + 'px');
        fixe('right', Math.max(8, Math.round(window.innerWidth - r.right)) + 'px');
    }
    preparer();
    $(document).on('pjax:complete', preparer);
    $(document).on('shown.bs.dropdown', '.grid-dropdown-actions', function () { placer($(this)); });
    $(window).on('scroll resize', function () { $('.grid-dropdown-actions.open').removeClass('open'); });
    if (window.MutationObserver) {
        new MutationObserver(function () { preparer(); }).observe(document.body, { childList: true, subtree: true });
    }
})();
JS
);
