document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('#menu[data-user-id]');

    if (!sidebar) {
        return;
    }

    const userId = sidebar.dataset.userId;
    const cacheKey = `shopit-sidebar-v1:${userId}`;
    const status = document.createElement('p');
    status.className = 'sidebar-status';
    status.setAttribute('role', 'status');
    status.textContent = 'Chargement du menu...';
    sidebar.append(status);

    const buildTree = (items) => {
        const nodes = new Map();
        const roots = [];

        items.forEach((item) => {
            nodes.set(Number(item.id), { item, children: [] });
        });

        nodes.forEach((node) => {
            const parentId = node.item.parent_id === null ? null : Number(node.item.parent_id);
            const parent = parentId === null ? null : nodes.get(parentId);

            if (parent) {
                parent.children.push(node);
            } else if (parentId === null) {
                roots.push(node);
            }
        });

        return roots;
    };

    const createChevron = () => {
        const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        icon.setAttribute('viewBox', '0 0 16 16');
        icon.setAttribute('aria-hidden', 'true');
        icon.classList.add('sidebar-chevron');

        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', 'm4 6 4 4 4-4');
        icon.append(path);

        return icon;
    };

    const createLink = (item) => {
        const link = document.createElement('a');
        const href = typeof item.href === 'string' ? item.href : '';
        link.href = href.startsWith('/') && !href.startsWith('//') ? href : '#';
        link.textContent = item.label;
        link.className = 'sidebar-link';

        if (link.pathname === window.location.pathname) {
            link.classList.add('is-active');
            link.setAttribute('aria-current', 'page');
        }

        return link;
    };

    const renderNode = (node) => {
        const listItem = document.createElement('li');
        listItem.className = 'sidebar-item';

        if (node.children.length === 0) {
            listItem.append(createLink(node.item));
            return listItem;
        }

        const hasActiveChild = node.children.some((child) => {
            const href = child.item.href;
            if (typeof href !== 'string' || !href.startsWith('/') || href.startsWith('//')) {
                return false;
            }
            return new URL(href, window.location.origin).pathname === window.location.pathname;
        });
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'sidebar-parent-toggle';
        toggle.setAttribute('aria-expanded', String(hasActiveChild));
        toggle.setAttribute('aria-controls', `menu-children-${node.item.id}`);
        toggle.append(document.createTextNode(node.item.label));
        toggle.append(createChevron());

        const children = document.createElement('ul');
        children.id = `menu-children-${node.item.id}`;
        children.className = 'sidebar-submenu';
        children.hidden = !hasActiveChild;
        node.children.forEach((child) => children.append(renderNode(child)));

        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            children.hidden = expanded;
        });

        listItem.append(toggle, children);
        return listItem;
    };

    const renderMenu = (items) => {
        status.remove();
        sidebar.querySelector('.sidebar-menu')?.remove();

        if (items.length === 0) {
            status.textContent = 'Aucun menu disponible.';
            sidebar.append(status);
            return;
        }

        const list = document.createElement('ul');
        list.className = 'sidebar-menu';
        buildTree(items).forEach((node) => list.append(renderNode(node)));
        sidebar.append(list);
    };

    const loadMenu = async () => {
        try {
            const cachedMenu = sessionStorage.getItem(cacheKey);
            if (cachedMenu !== null) {
                const items = JSON.parse(cachedMenu);
                if (Array.isArray(items)) {
                    renderMenu(items);
                    return;
                }
            }
        } catch {
            try {
                sessionStorage.removeItem(cacheKey);
            } catch {
                // Continue with a network request when browser storage is unavailable.
            }
        }

        try {
            const response = await fetch('/sidebar', {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (response.status === 401) {
                window.location.assign('/login');
                return;
            }
            if (!response.ok) {
                throw new Error(`Sidebar request failed: ${response.status}`);
            }

            const items = await response.json();
            if (!Array.isArray(items)) {
                throw new Error('Sidebar response must be an array');
            }

            try {
                sessionStorage.setItem(cacheKey, JSON.stringify(items));
            } catch {
                // The menu still works when browser storage is unavailable.
            }
            renderMenu(items);
        } catch {
            status.textContent = 'Le menu est indisponible. Rechargez la page pour réessayer.';
        }
    };

    loadMenu();
});
