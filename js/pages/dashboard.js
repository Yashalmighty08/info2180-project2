Pages.dashboard = function (container) {
    const body = container.querySelector('#contacts-body');
    const empty = container.querySelector('#contacts-empty');

    async function load(filter) {
        const reply = await apiGet('api/contacts_list.php', { filter });
        body.innerHTML = '';
        const contacts = (reply.data && reply.data.contacts) || [];
        empty.hidden = contacts.length > 0;
        contacts.forEach((c) => {
            const row = document.createElement('tr');
            const cells = [c.title + ' ' + c.firstname + ' ' + c.lastname, c.email, c.company, c.type];
            cells.forEach((text) => {
                const td = document.createElement('td');
                td.textContent = text;          // textContent keeps user text safe
                row.appendChild(td);
            });
            const last = document.createElement('td');
            const view = document.createElement('a');
            view.href = '#';
            view.textContent = 'View';
            view.dataset.page = 'contact';       // the shell opens the details page
            view.dataset.id = c.id;
            last.appendChild(view);
            row.appendChild(last);
            body.appendChild(row);
        });
    }

    container.querySelector('#filters').addEventListener('click', (event) => {
        const btn = event.target.closest('button[data-filter]');
        if (!btn) return;
        container.querySelectorAll('#filters button').forEach((b) => b.classList.toggle('active', b === btn));
        load(btn.dataset.filter);
    });

    load('all');
};