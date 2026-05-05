import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js').catch(() => {});
    });
}

const networkIndicator = document.getElementById('networkIndicator');

function renderGlobalNetworkStatus() {
    if (!networkIndicator) {
        return;
    }

    const online = navigator.onLine;
    networkIndicator.classList.toggle('is-online', online);
    networkIndicator.classList.toggle('is-offline', !online);
    networkIndicator.querySelector('strong').textContent = online ? 'Online' : 'Offline';
}

window.addEventListener('online', renderGlobalNetworkStatus);
window.addEventListener('offline', renderGlobalNetworkStatus);
window.addEventListener('load', renderGlobalNetworkStatus);

const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarClose = document.querySelector('[data-sidebar-close]');

function syncSidebarForViewport() {
    if (!document.body.classList.contains('has-admin-sidebar')) {
        return;
    }

    toggleSidebar(window.innerWidth >= 992);
}

function toggleSidebar(force) {
    const shouldOpen = typeof force === 'boolean'
        ? force
        : !document.body.classList.contains('sidebar-open');

    document.body.classList.toggle('sidebar-open', shouldOpen);
}

sidebarToggle?.addEventListener('click', () => toggleSidebar());
sidebarClose?.addEventListener('click', () => toggleSidebar(false));
window.addEventListener('load', syncSidebarForViewport);
window.addEventListener('resize', syncSidebarForViewport);

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        toggleSidebar(false);
    }
});

function normalizeText(value) {
    return value.replace(/\s+/g, ' ').trim().toLowerCase();
}

function initDataTable(table) {
    if (table.dataset.datatableReady === 'true') {
        return;
    }

    const tbody = table.tBodies[0];
    const headers = Array.from(table.tHead?.querySelectorAll('th') ?? []);

    if (!tbody || headers.length === 0) {
        return;
    }

    table.dataset.datatableReady = 'true';

    const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.querySelector('[colspan]'));
    const emptyRow = Array.from(tbody.querySelectorAll('tr')).find(row => row.querySelector('[colspan]'));

    if (rows.length === 0) {
        return;
    }

    const wrapper = document.createElement('div');
    wrapper.className = 'solatip-datatable';
    table.parentNode.insertBefore(wrapper, table);
    wrapper.appendChild(table);

    const toolbar = document.createElement('div');
    toolbar.className = 'datatable-toolbar';
    toolbar.innerHTML = `
        <div class="datatable-search">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control" placeholder="Cari semua data...">
        </div>
        <div class="datatable-length">
            <span>Tampil</span>
            <select class="form-select">
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="-1">Semua</option>
            </select>
        </div>
    `;
    wrapper.insertBefore(toolbar, table);

    const footer = document.createElement('div');
    footer.className = 'datatable-footer';
    footer.innerHTML = `
        <div class="datatable-info"></div>
        <div class="datatable-pages"></div>
    `;
    wrapper.appendChild(footer);

    const searchInput = toolbar.querySelector('input');
    const lengthSelect = toolbar.querySelector('select');
    const info = footer.querySelector('.datatable-info');
    const pages = footer.querySelector('.datatable-pages');

    let currentPage = 1;
    let sortColumn = null;
    let sortDirection = 'asc';

    headers.forEach((header, index) => {
        if (header.dataset.sortable === 'false') {
            return;
        }

        header.classList.add('datatable-sortable');
        header.tabIndex = 0;
        header.addEventListener('click', () => sortBy(index));
        header.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                sortBy(index);
            }
        });
    });

    function rowText(row) {
        return normalizeText(row.textContent ?? '');
    }

    function cellText(row, index) {
        return normalizeText(row.cells[index]?.textContent ?? '');
    }

    function sortBy(index) {
        sortDirection = sortColumn === index && sortDirection === 'asc' ? 'desc' : 'asc';
        sortColumn = index;
        currentPage = 1;
        render();
    }

    function filteredRows() {
        const keyword = normalizeText(searchInput.value);
        let result = keyword ? rows.filter(row => rowText(row).includes(keyword)) : [...rows];

        if (sortColumn !== null) {
            result.sort((a, b) => {
                const left = cellText(a, sortColumn);
                const right = cellText(b, sortColumn);
                const leftNumber = Number(left.replace(/[^\d.-]/g, ''));
                const rightNumber = Number(right.replace(/[^\d.-]/g, ''));
                const bothNumeric = Number.isFinite(leftNumber) && Number.isFinite(rightNumber) && /\d/.test(left) && /\d/.test(right);
                const compare = bothNumeric ? leftNumber - rightNumber : left.localeCompare(right, 'id');

                return sortDirection === 'asc' ? compare : -compare;
            });
        }

        return result;
    }

    function render() {
        const result = filteredRows();
        const pageLength = Number(lengthSelect.value);
        const totalPages = pageLength === -1 ? 1 : Math.max(1, Math.ceil(result.length / pageLength));
        currentPage = Math.min(currentPage, totalPages);

        rows.forEach(row => row.classList.add('d-none'));
        emptyRow?.classList.add('d-none');

        const start = pageLength === -1 ? 0 : (currentPage - 1) * pageLength;
        const visibleRows = pageLength === -1 ? result : result.slice(start, start + pageLength);

        visibleRows.forEach(row => row.classList.remove('d-none'));

        if (result.length === 0 && emptyRow) {
            emptyRow.classList.remove('d-none');
            emptyRow.querySelector('td').textContent = 'Data tidak ditemukan.';
        }

        headers.forEach((header, index) => {
            header.classList.toggle('sorted-asc', sortColumn === index && sortDirection === 'asc');
            header.classList.toggle('sorted-desc', sortColumn === index && sortDirection === 'desc');
        });

        const end = Math.min(start + visibleRows.length, result.length);
        info.textContent = result.length === 0
            ? `Tidak ada data dari ${rows.length} total`
            : `Menampilkan ${start + 1}-${end} dari ${result.length} data`;

        renderPages(totalPages);
    }

    function renderPages(totalPages) {
        pages.innerHTML = '';

        if (totalPages <= 1) {
            return;
        }

        const makeButton = (label, page, disabled = false, active = false) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `btn btn-sm ${active ? 'btn-teal' : 'btn-outline-secondary'}`;
            button.textContent = label;
            button.disabled = disabled;
            button.addEventListener('click', () => {
                currentPage = page;
                render();
            });

            return button;
        };

        pages.appendChild(makeButton('Prev', Math.max(1, currentPage - 1), currentPage === 1));

        const from = Math.max(1, currentPage - 2);
        const to = Math.min(totalPages, currentPage + 2);
        for (let page = from; page <= to; page += 1) {
            pages.appendChild(makeButton(String(page), page, false, page === currentPage));
        }

        pages.appendChild(makeButton('Next', Math.min(totalPages, currentPage + 1), currentPage === totalPages));
    }

    searchInput.addEventListener('input', () => {
        currentPage = 1;
        render();
    });
    lengthSelect.addEventListener('change', () => {
        currentPage = 1;
        render();
    });

    render();
}

window.addEventListener('load', () => {
    document.querySelectorAll('table[data-datatable]').forEach(initDataTable);
});
