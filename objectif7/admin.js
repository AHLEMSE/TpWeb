// admin.js : le tableau des demandes est chargé et mis à jour par AJAX (fetch),
// sans jamais recharger la page. Les données viennent de admin_api.php (JSON).

(function () {
    'use strict';

    var API        = 'admin_api.php';
    var REFRESH_MS = 5000;                       // actualisation automatique : 5 secondes

    var urlParams = new URLSearchParams(window.location.search);

    // État courant de l'affichage
    var state = {
        view:   urlParams.get('view') === 'archived' ? 'archived' : 'active',
        filter: urlParams.get('status') || 'all',
        csrf:   ''
    };

    var tbody      = document.getElementById('proposalsBody');
    var tabs       = document.getElementById('tabs');
    var filters    = document.getElementById('filters');
    var messageBox = document.getElementById('message');
    
    var hideTimer  = null;

    // ---------- Outils ----------

    // Crée un élément HTML. Le texte passe par textContent : aucun risque d'injection de code.
    function el(tag, attrs, children) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (key) {
            if (key === 'text') {
                node.textContent = attrs[key];
            } else {
                node.setAttribute(key, attrs[key]);
            }
        });
        (children || []).forEach(function (child) {
            node.appendChild(typeof child === 'string' ? document.createTextNode(child) : child);
        });
        return node;
    }

    function capitalize(text) {
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    function labelOf(statuses, value) {
        var found = statuses.filter(function (s) { return s.value === value; })[0];
        return found ? found.label : value;
    }

    function showMessage(text, isError) {
        clearTimeout(hideTimer);
        messageBox.textContent = text;
        messageBox.className = isError ? 'error' : 'success';
        messageBox.hidden = false;
        if (!isError) {
            hideTimer = setTimeout(function () { messageBox.hidden = true; }, 4000);
        }
    }

    // ---------- Communication avec le serveur ----------

    function handleResponse(response) {
        if (response.status === 401) {                  // session administrateur expirée
            window.location.href = 'admin_login.php';
            throw new Error('Session expired.');
        }
        return response.json().then(function (data) {
            if (!response.ok) {
                throw new Error(data.error || 'The request failed.');
            }
            return data;
        });
    }

    // GET : charge la liste (JSON) puis redessine la page
    function loadList() {
        var query = new URLSearchParams({ view: state.view, status: state.filter });

        return fetch(API + '?' + query.toString(), {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        })
            .then(handleResponse)
            .then(function (data) {
                state.csrf   = data.csrf;
                state.view   = data.view;
                state.filter = data.filter;
                renderNav(data);
                renderTable(data);
            })
            .catch(function (error) {
                showMessage(error.message, true);
            });
    }

    // POST : envoie une modification
    function post(fields) {
        fields.csrf = state.csrf;

        return fetch(API, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json'
            },
            body: new URLSearchParams(fields)
        }).then(handleResponse);
    }

    // ---------- Affichage : onglets et filtres ----------

    function navLink(text, view, status, active) {
        var link = el('a', { href: '#', text: text, 'data-view': view, 'data-status': status });
        if (active) {
            link.className = 'active';
        }
        return link;
    }

    function renderNav(data) {
        tabs.textContent = '';
        tabs.appendChild(navLink('Active (' + data.totals.active + ')', 'active', 'all', data.view === 'active'));
        tabs.appendChild(document.createTextNode(' | '));
        tabs.appendChild(navLink('Archived (' + data.totals.archived + ')', 'archived', 'all', data.view === 'archived'));

        var total = 0;
        data.statuses.forEach(function (s) { total += data.counts[s.value]; });

        filters.textContent = 'Status: ';
        filters.appendChild(navLink('All (' + total + ')', data.view, 'all', data.filter === 'all'));
        data.statuses.forEach(function (s) {
            filters.appendChild(document.createTextNode(' | '));
            filters.appendChild(navLink(
                s.label + ' (' + data.counts[s.value] + ')', data.view, s.value, data.filter === s.value
            ));
        });
    }

    function onNavClick(event) {
        var link = event.target.closest('a[data-view]');
        if (!link) { return; }
        event.preventDefault();
        state.view   = link.dataset.view;
        state.filter = link.dataset.status;
        loadList();
    }

    tabs.addEventListener('click', onNavClick);
    filters.addEventListener('click', onNavClick);

    // ---------- Affichage : tableau ----------

    function detailPara(label, text) {
        return el('p', { 'class': 'pre' }, [el('span', { 'class': 'label', text: label }), el('br'), text]);
    }

    function renderRow(p, data, keepOpen) {
        var tr = el('tr', { 'data-id': String(p.id) });

        tr.appendChild(el('td', { text: String(p.id) }));
        tr.appendChild(el('td', { text: p.date }));
        tr.appendChild(el('td', {}, [p.full_name, el('br'), el('small', { text: p.email })]));
        tr.appendChild(el('td', {}, [p.program.toUpperCase(), el('br'), el('small', { text: capitalize(p.call_name) })]));

        // Équipe
        var team = el('td');
        if (!p.members.length) {
            team.textContent = '-';
        } else {
            var list = el('ul');
            p.members.forEach(function (m) {
                list.appendChild(el('li', {
                    text: m.member_name + ' (' + m.institution + '), ' + m.grade + ', ' + m.role
                }));
            });
            team.appendChild(list);
        }
        tr.appendChild(team);

        // Fichiers
        var files = el('td');
        if (!p.files.length) {
            files.textContent = '-';
        } else {
            p.files.forEach(function (f) {
                files.appendChild(el('a', { href: 'download.php?id=' + Number(f.id), text: f.name }));
                files.appendChild(el('br'));
            });
        }
        tr.appendChild(files);

        // Détails (le bloc reste ouvert après une actualisation)
        var details = el('details', { 'data-id': String(p.id) }, [
            el('summary', { text: 'View' }),
            detailPara('Description', p.description),
            detailPara('Partners', p.partners),
            detailPara('Support needs', p.support)
        ]);
        details.open = keepOpen;
        tr.appendChild(el('td', {}, [details]));

        // Statut et remarques
        var select = el('select', { 'aria-label': 'Status' });
        data.statuses.forEach(function (s) {
            var option = el('option', { value: s.value, text: s.label });
            option.selected = (s.value === p.status);
            select.appendChild(option);
        });
        var note = el('textarea', { rows: '3', 'aria-label': 'Remarks', placeholder: 'Remarks (optional)' });
        note.value = p.admin_note;

        tr.appendChild(el('td', {}, [
            el('span', { 'class': 'badge badge-' + p.status, text: labelOf(data.statuses, p.status) }),
            el('div', { 'class': 'manage-form' }, [
                select,
                note,
                el('button', { type: 'button', 'data-action': 'update', text: 'Save' })
            ])
        ]));

        // Actions
        var archived = (data.view === 'archived');
        tr.appendChild(el('td', {}, [
            el('a', { 'class': 'btn btn-small', href: 'admin_edit.php?id=' + p.id, text: 'Edit' }),
            el('div', { 'class': 'manage-form' }, [
                el('button', {
                    type: 'button',
                    'data-action': archived ? 'unarchive' : 'archive',
                    text: archived ? 'Restore' : 'Archive'
                })
            ]),
            el('div', { 'class': 'manage-form' }, [
                el('button', { type: 'button', 'class': 'danger', 'data-action': 'delete', text: 'Delete' })
            ])
        ]));

        return tr;
    }

    function renderTable(data) {
        // On retient les blocs "Details" ouverts pour les rouvrir après le redessin
        var openIds = {};
        Array.prototype.forEach.call(tbody.querySelectorAll('details[open]'), function (d) {
            openIds[d.dataset.id] = true;
        });

        tbody.textContent = '';

        if (!data.proposals.length) {
            tbody.appendChild(el('tr', {}, [el('td', { colspan: '9', text: 'No proposal to show.' })]));
            return;
        }

        data.proposals.forEach(function (p) {
            tbody.appendChild(renderRow(p, data, Boolean(openIds[p.id])));
        });
    }

    // ---------- Actions sur une ligne (un seul écouteur pour tout le tableau) ----------

    tbody.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) { return; }

        var row    = button.closest('tr');
        var action = button.dataset.action;

        if (action === 'delete' &&
            !confirm('Delete this proposal permanently? Its files will be deleted too.')) {
            return;
        }

        var fields = { action: action, id: row.dataset.id };
        if (action === 'update') {
            fields.status     = row.querySelector('select').value;
            fields.admin_note = row.querySelector('textarea').value;
        }

        button.disabled = true;

        post(fields)
            .then(function (result) {
                showMessage(result.message, false);
                return loadList();                      // on recharge le tableau, sans recharger la page
            })
            .catch(function (error) {
                showMessage(error.message, true);
                button.disabled = false;
            });
    });


    // ---------- Démarrage ----------

    // Message envoyé par admin_edit.php après une modification
    if (urlParams.get('done') === 'edited') {
        showMessage('The proposal has been modified.', false);
    }
//ajax
    loadList();

    // Actualisation automatique : les nouvelles soumissions apparaissent toutes seules.
    // On n'actualise pas si l'administrateur est en train d'écrire dans le tableau.
    setInterval(function () {
        if (document.hidden || tbody.contains(document.activeElement)) { return; }
        loadList();
    }, REFRESH_MS);
})();