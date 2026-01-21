/* ================================
   CSRF TOKEN
================================ */
const csrf = document.querySelector('meta[name="csrf-token"]').content;

/* ================================
   DOM ELEMENTS
================================ */
const contactForm = document.getElementById('contactForm');
const contactList = document.getElementById('contactList');
const search = document.getElementById('search');

/* ================================
   ON LOAD
================================ */
document.addEventListener('DOMContentLoaded', () => {
    loadCustomFields();
    loadContacts();

    const params = new URLSearchParams(window.location.search);
    const editId = params.get('edit');
    if (editId) {
        loadContactForEdit(editId);
    }
});

/* ================================
   CREATE / UPDATE CONTACT
================================ */
if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = document.getElementById('contact_id').value;
        const url = id ? `/contacts/${id}` : '/contacts';

        const formData = new FormData();
        formData.append('first_name', first_name.value);
        formData.append('last_name', last_name.value);
        formData.append('company', company.value);

        // emails
        document.querySelectorAll('.email').forEach(input => {
            if (input.value) formData.append('emails[]', input.value);
        });

        // phones
        document.querySelectorAll('.phone').forEach(input => {
            if (input.value) formData.append('phones[]', input.value);
        });

        // profile image
        if (profile_image && profile_image.files[0]) {
            formData.append('profile_image', profile_image.files[0]);
        }

        // custom fields
        document.querySelectorAll('.custom-field').forEach(input => {
            formData.append(
                `custom_fields[${input.dataset.field}]`,
                input.value
            );
        });

        // update method
        if (id) {
            formData.append('_method', 'PUT');
        }

        await fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            body: formData
        });

        resetForm();
        loadContacts();
    });
}

/* ================================
   LOAD CONTACTS (AJAX)
================================ */
async function loadContacts() {
    const res = await fetch('/contacts/filter');
    const contacts = await res.json();
    renderContacts(contacts);
}

/* ================================
   RENDER CONTACT LIST
================================ */
function renderContacts(contacts) {
    const empty = document.getElementById('noContacts');
    contactList.innerHTML = '';

    if (!contacts.length) {
        empty?.classList.remove('hidden');
        return;
    }

    empty?.classList.add('hidden');

    contacts.forEach(c => {
        contactList.innerHTML += `
        <li class="p-6 hover:bg-indigo-50/30 transition-all group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold">
                        ${c.first_name.charAt(0)}
                    </div>
                    <div>
                        <h4 class="font-bold">${c.first_name} ${c.last_name ?? ''}</h4>
                        <p class="text-xs text-slate-400">${c.company ?? '-'}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="editContact(${c.id})"
                        class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-white rounded-xl">
                        ✏️
                    </button>
                    <button onclick="deleteContact(${c.id})"
                        class="p-2 text-slate-400 hover:text-red-600 hover:bg-white rounded-xl">
                        🗑️
                    </button>
                </div>
            </div>
        </li>`;
    });
}

/* ================================
   EDIT CONTACT
================================ */
function editContact(id) {
    history.pushState(null, '', `?edit=${id}`);
    loadContactForEdit(id);
    document.getElementById('contactFormCard')
        ?.scrollIntoView({ behavior: 'smooth' });
}

async function loadContactForEdit(id) {
    const res = await fetch(`/contacts/${id}`);
    const contact = await res.json();

    document.getElementById('contact_id').value = contact.id;
    first_name.value = contact.first_name;
    last_name.value = contact.last_name ?? '';
    company.value = contact.company ?? '';

    document.querySelector('.email').value =
        contact.emails[0]?.email ?? '';

    document.querySelector('.phone').value =
        contact.phones[0]?.phone ?? '';
}

/* ================================
   DELETE CONTACT (SOFT DELETE)
================================ */
async function deleteContact(id) {
    if (!confirm('Delete this contact?')) return;

    await fetch(`/contacts/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrf }
    });

    if (document.getElementById('contact_id').value == id) {
        resetForm();
    }

    loadContacts();
}

/* ================================
   RESET FORM
================================ */
function resetForm() {
    contactForm.reset();
    document.getElementById('contact_id').value = '';
    history.pushState(null, '', window.location.pathname);
}

/* ================================
   SEARCH / FILTER
================================ */
if (search) {
    search.addEventListener('keyup', async () => {
        const res = await fetch(
            `/contacts/filter?keyword=${search.value}`
        );
        const data = await res.json();
        renderContacts(data);
    });
}

/* ================================
   LOAD CUSTOM FIELDS
================================ */
async function loadCustomFields() {
    const res = await fetch('/custom-fields');
    const fields = await res.json();

    const wrapper = document.getElementById('customFields');
    if (!wrapper) return;

    wrapper.innerHTML = '';

    fields.forEach(f => {
        wrapper.innerHTML += `
            <label class="block mt-2 text-xs font-bold">${f.name}</label>
            <input
                type="${f.type}"
                class="border p-2 w-full custom-field"
                data-field="${f.id}"
            >
        `;
    });
}

/* ================================
   MERGE CONTACTS
================================ */
async function mergeContacts(masterId, secondaryIds) {
    await fetch('/contacts/merge', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
            master_id: masterId,
            secondary_ids: secondaryIds
        })
    });

    loadContacts();
}

/* ================================
   MERGE HISTORY (DEBUG / AUDIT)
================================ */
async function loadMergeHistory(contactId) {
    const res = await fetch(`/contacts/${contactId}/merge-history`);
    const history = await res.json();
    console.log(history);
}
