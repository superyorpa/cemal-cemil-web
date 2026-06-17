// Sidebar Toggle
const toggle = document.querySelector('.menu-toggle');
const shell = document.querySelector('.admin-shell');

if (toggle && shell) {
    toggle.addEventListener('click', () => {
        shell.classList.toggle('sidebar-open');
    });
}

// Sidebar Report Dropdown
document.querySelectorAll('[data-report-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const wrapper = button.closest('.nav-report');
        const isOpen = wrapper?.classList.toggle('open') || false;
        button.setAttribute('aria-expanded', String(isOpen));
    });
});

// Product Image Filename Preview
document.querySelectorAll('.product-image-input').forEach((input) => {
    const info = input.parentElement?.querySelector('[data-file-name]');

    input.addEventListener('change', () => {
        if (!info) {
            return;
        }

        info.textContent = input.files?.[0]?.name || 'Belum ada file dipilih';
    });
});

// Product Variant Rows
document.querySelectorAll('[data-variant-list]').forEach((list) => {
    const addButton = document.querySelector('[data-add-variant]');

    const bindRemoveButtons = () => {
        list.querySelectorAll('[data-remove-variant]').forEach((button) => {
            button.onclick = () => {
                if (list.querySelectorAll('.variant-row').length <= 1) {
                    return;
                }

                button.closest('.variant-row')?.remove();
            };
        });
    };

    addButton?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.innerHTML = `
            <input type="hidden" name="varian_id[]" value="0">
            <input class="product-line-input variant-input" name="varian_berat[]" type="number" placeholder="Berat gram" required>
            <input class="product-line-input variant-input" name="varian_harga[]" type="number" placeholder="Harga" required>
            <button class="variant-remove-button" type="button" data-remove-variant aria-label="Hapus varian">Hapus</button>
        `;
        list.appendChild(row);
        bindRemoveButtons();
        row.querySelector('input')?.focus();
    });

    bindRemoveButtons();
});

// Expense Report Form
const expenseForm = document.querySelector('[data-expense-form]');

if (expenseForm) {
    const openButton = document.querySelector('[data-open-expense-form]');
    const listView = document.querySelector('[data-expense-list-view]');
    const itemName = document.querySelector('[data-expense-item-name]');
    const itemAmount = document.querySelector('[data-expense-item-amount]');
    const itemList = document.querySelector('[data-expense-item-list]');
    const titleInput = document.querySelector('#expense_title');
    const dateInput = document.querySelector('#expense_date');
    const hiddenDate = document.querySelector('[data-expense-hidden-date]');
    const hiddenDescription = document.querySelector('[data-expense-hidden-description]');
    const hiddenNominal = document.querySelector('[data-expense-hidden-nominal]');
    const actionInput = document.querySelector('[data-expense-action]');
    const idInput = document.querySelector('[data-expense-id]');
    const subtitle = document.querySelector('#report-subtitle');
    const items = [];

    const rupiah = (value) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);

    const parseRupiah = (value) => Number(String(value).replace(/[^\d]/g, '')) || 0;

    const parseExpenseItems = (detail) => {
        return String(detail || '')
            .split('\n')
            .map((line) => line.trim())
            .filter(Boolean)
            .map((line) => {
                const cleanLine = line.replace(/^(\d+\.\s*)+/, '');
                const parts = cleanLine.split(/\s+-\s+/);
                const amountText = parts[parts.length - 1] || '';
                const amount = parseRupiah(amountText);
                const name = parts.slice(0, -1).join(' - ').trim() || cleanLine.trim();

                return {
                    name,
                    amount
                };
            })
            .filter((item) => item.name && item.amount > 0);
    };

    const renderItems = () => {
        itemList.innerHTML = '';

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'expense-empty-note';
            empty.textContent = 'Item yang ditambahkan akan muncul di sini';
            itemList.appendChild(empty);
            return;
        }

        items.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = 'expense-list-item';
            row.innerHTML = `
                <span><strong>${index + 1}. ${item.name}</strong></span>
                <span class="expense-list-meta">
                    <b>${rupiah(item.amount)}</b>
                    <button type="button" data-remove-expense-item="${index}">Hapus</button>
                </span>
            `;
            itemList.appendChild(row);
        });
    };

    itemList.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-expense-item]');
        if (!button) {
            return;
        }

        items.splice(Number(button.dataset.removeExpenseItem), 1);
        renderItems();
    });

    openButton?.addEventListener('click', () => {
        expenseForm.reset();
        items.splice(0, items.length);
        renderItems();
        actionInput.value = 'create';
        idInput.value = '';
        listView?.classList.add('d-none');
        expenseForm.classList.remove('d-none');
        subtitle && (subtitle.textContent = 'Kelola seluruh data pendapatan.');
        titleInput?.focus();
    });

    document.querySelectorAll('[data-edit-expense]').forEach((button) => {
        button.addEventListener('click', () => {
            expenseForm.reset();
            items.splice(0, items.length);

            actionInput.value = 'update';
            idInput.value = button.dataset.id || '';
            titleInput.value = button.dataset.title || '';
            dateInput.value = button.dataset.date || '';
            parseExpenseItems(button.dataset.detail).forEach((item) => items.push(item));

            renderItems();
            listView?.classList.add('d-none');
            expenseForm.classList.remove('d-none');
            subtitle && (subtitle.textContent = 'Kelola seluruh data pendapatan.');
            titleInput?.focus();
        });
    });

    document.querySelector('[data-add-expense-item]')?.addEventListener('click', () => {
        const name = itemName.value.trim();
        const amount = Number(itemAmount.value);

        if (!name || amount <= 0) {
            return;
        }

        items.push({ name, amount });
        itemName.value = '';
        itemAmount.value = '';
        itemName.focus();
        renderItems();
    });

    document.querySelector('[data-save-expense-list]')?.addEventListener('click', () => {
        if (!items.length) {
            return;
        }

        const title = titleInput.value.trim() || 'Laporan Pengeluaran';
        const date = dateInput.value || new Date().toISOString().slice(0, 10);
        const total = items.reduce((sum, item) => sum + item.amount, 0);
        const details = items.map((item, index) => `${index + 1}. ${item.name} - ${rupiah(item.amount)}`).join('\n');

        hiddenDate.value = date;
        hiddenDescription.value = `${title}\n${details}`;
        hiddenNominal.value = total;
        expenseForm.submit();
    });

    renderItems();
}

// Export Handlers
const exportFormExpense = document.querySelector('#export-form');
const exportFormIncome = document.querySelector('#export-form-income');

if (exportFormExpense) {
    document.querySelector('[data-export-expense-excel]')?.addEventListener('click', () => {
        document.querySelector('#export_type').value = 'excel';
        exportFormExpense.submit();
    });

    document.querySelector('[data-export-expense-pdf]')?.addEventListener('click', () => {
        document.querySelector('#export_type').value = 'pdf';
        exportFormExpense.submit();
    });
}

if (exportFormIncome) {
    document.querySelector('[data-export-excel]')?.addEventListener('click', () => {
        document.querySelector('#export_type_income').value = 'excel';
        exportFormIncome.submit();
    });

    document.querySelector('[data-export-pdf]')?.addEventListener('click', () => {
        document.querySelector('#export_type_income').value = 'pdf';
        exportFormIncome.submit();
    });
}
