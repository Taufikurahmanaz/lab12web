(function () {
    'use strict';

    const script = document.currentScript;
    const endpoint = new URL(script.dataset.apiUrl, document.baseURI);
    let csrfToken = null;

    async function request(method, data, id) {
        if (method !== 'GET' && !csrfToken) {
            await request('GET');
        }

        const url = new URL(endpoint);
        const options = {
            method: method,
            headers: { Accept: 'application/json' }
        };

        if (id !== undefined) {
            url.searchParams.set('id', id);
        }
        if (data !== undefined) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }
        if (method !== 'GET') {
            options.headers['X-CSRF-Token'] = csrfToken;
        }

        const response = await fetch(url, options);
        let result;
        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Server tidak mengembalikan respons JSON yang valid.');
        }
        if (!response.ok) {
            throw new Error(result.error || 'Permintaan artikel gagal.');
        }
        if (result.csrf_token) {
            csrfToken = result.csrf_token;
        }

        return result;
    }

    function formatDate(value) {
        const date = new Date(String(value).replace(' ', 'T'));
        if (Number.isNaN(date.getTime())) {
            return '';
        }

        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        }).format(date);
    }

    function element(tagName, className, text) {
        const node = document.createElement(tagName);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }

        return node;
    }

    function routeWithId(route, id) {
        const url = new URL(route, document.baseURI);
        url.searchParams.set('id', id);
        return url.href;
    }

    function renderArticle(article, index, section) {
        const card = element('article', 'card article-card');
        card.dataset.articleId = article.id;

        const top = element('div', 'article-card-top');
        const category = element('span', 'article-category');
        category.append(element('span', 'category-dot'), document.createTextNode(' CERITA & IDE'));
        top.append(category, element('span', 'article-number', String(index + 1).padStart(2, '0')));

        const date = formatDate(article.created_at);
        const footer = element('div', 'article-card-bottom');
        footer.append(element('span', 'read-label', 'DIPERBARUI ' + date));

        if (section.dataset.canEdit === '1') {
            const actions = element('div', 'actions');
            const editLink = element('a', 'button button-light button-small', 'Ubah');
            editLink.href = routeWithId(section.dataset.editUrl, article.id);

            const deleteForm = element('form');
            deleteForm.method = 'post';
            deleteForm.action = section.dataset.deleteUrl;
            deleteForm.dataset.artikelDelete = '';
            const csrfInput = element('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = csrfToken;
            const idInput = element('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = article.id;
            const deleteButton = element('button', 'button button-danger button-small', 'Hapus');
            deleteButton.type = 'submit';
            deleteForm.append(csrfInput, idInput, deleteButton);
            actions.append(editLink, deleteForm);
            footer.append(actions);
        } else {
            footer.append(element('span', 'article-arrow', '↗'));
        }

        card.append(
            top,
            element('p', 'article-date', date),
            element('h3', '', article.judul),
            element('p', 'article-body', article.isi),
            footer
        );
        return card;
    }

    function updateArticleCounts(section, count) {
        section.querySelectorAll('[data-article-count]').forEach(function (node) {
            node.textContent = count + ' artikel';
        });
        document.querySelectorAll('[data-article-total]').forEach(function (node) {
            node.textContent = count;
        });
    }

    function setStatus(node, message, isError) {
        if (!node) {
            return;
        }
        node.textContent = message;
        node.className = isError ? 'alert alert-error' : 'alert alert-success';
        node.hidden = !message;
    }

    const api = {
        list: function () {
            return request('GET').then(function (result) { return result.data; });
        },
        get: function (id) {
            return request('GET', undefined, id).then(function (result) { return result.data; });
        },
        create: function (article) {
            return request('POST', article).then(function (result) { return result.data; });
        },
        update: function (id, article) {
            return request('PUT', Object.assign({ id: id }, article)).then(function (result) {
                return result.data;
            });
        },
        patch: function (id, changes) {
            return request('PATCH', Object.assign({ id: id }, changes)).then(function (result) {
                return result.data;
            });
        },
        remove: function (id) {
            return request('DELETE', { id: id }).then(function (result) {
                return result.message;
            });
        }
    };

    window.ArtikelApi = Object.freeze(api);

    document.querySelectorAll('[data-artikel-form]').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const status = form.querySelector('[data-fetch-status]');
            const submitButton = form.querySelector('button[type="submit"]');
            const article = {
                judul: form.elements.namedItem('judul').value.trim(),
                isi: form.elements.namedItem('isi').value.trim()
            };
            let payload = article;
            const methodControl = form.querySelector('[name="api_method"]');
            const method = methodControl ? methodControl.value : form.dataset.apiMethod;
            const id = form.dataset.articleId;

            if (method === 'PATCH') {
                const changes = {};
                ['judul', 'isi'].forEach(function (field) {
                    const input = form.elements.namedItem(field);
                    if (input.value !== input.defaultValue) {
                        changes[field] = article[field];
                    }
                });
                if (Object.keys(changes).length === 0) {
                    setStatus(status, 'Ubah setidaknya satu kolom sebelum mengirim PATCH.', true);
                    return;
                }
                payload = changes;
            }

            if (submitButton) {
                submitButton.disabled = true;
            }
            setStatus(status, 'Mengirim data artikel...', false);
            try {
                if (method === 'POST') {
                    await api.create(payload);
                } else if (method === 'PATCH') {
                    await api.patch(id, payload);
                } else {
                    await api.update(id, payload);
                }
                setStatus(status, 'Artikel berhasil disimpan. Mengarahkan ke daftar artikel...', false);
                window.location.assign(form.dataset.successUrl);
            } catch (error) {
                setStatus(status, error.message, true);
                if (submitButton) {
                    submitButton.disabled = false;
                }
            }
        });
    });

    document.addEventListener('submit', async function (event) {
        const form = event.target.closest('[data-artikel-delete]');
        if (!form) {
            return;
        }
        event.preventDefault();
        if (!window.confirm('Hapus artikel ini?')) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
        }
        try {
            await api.remove(form.elements.namedItem('id').value);
            const section = form.closest('[data-fetch-articles]');
            form.closest('.article-card').remove();
            const count = section.querySelectorAll('.article-card').length;
            updateArticleCounts(section, count);
            section.querySelector('[data-articles-empty]').hidden = count > 0;
            setStatus(section.querySelector('[data-fetch-status]'), 'Artikel berhasil dihapus.', false);
        } catch (error) {
            setStatus(form.closest('[data-fetch-articles]').querySelector('[data-fetch-status]'), error.message, true);
            if (button) {
                button.disabled = false;
            }
        }
    });

    const section = document.querySelector('[data-fetch-articles]');
    if (section) {
        const grid = section.querySelector('[data-article-grid]');
        const emptyState = section.querySelector('[data-articles-empty]');
        const status = section.querySelector('[data-fetch-status]');
        const refreshButton = section.querySelector('[data-fetch-refresh]');

        async function loadArticles() {
            if (refreshButton) {
                refreshButton.disabled = true;
            }
            setStatus(status, 'Mengambil data artikel dengan Fetch...', false);
            try {
                const articles = await api.list();
                grid.replaceChildren.apply(grid, articles.map(function (article, index) {
                    return renderArticle(article, index, section);
                }));
                updateArticleCounts(section, articles.length);
                emptyState.hidden = articles.length > 0;
                setStatus(status, 'Data berhasil dimuat: ' + articles.length + ' artikel.', false);
            } catch (error) {
                setStatus(status, error.message, true);
            } finally {
                if (refreshButton) {
                    refreshButton.disabled = false;
                }
            }
        }

        if (refreshButton) {
            refreshButton.addEventListener('click', loadArticles);
        }
        loadArticles();
    }
})();
