const csrf = document.querySelector('meta[name="csrf-token"]').content;
const contactList = document.getElementById('contactList');
const contactForm = document.getElementById('contactForm');
const selected = new Set();

/* ================= LOAD ================= */
document.addEventListener('DOMContentLoaded', () => {
    loadContacts();
});

/* ================= LOAD CONTACTS ================= */
async function loadContacts() {
    const res = await fetch('/contacts/filter');
    const data = await res.json();
    renderContacts(data);
}

/* ================= RENDER ================= */
function renderContacts(contacts) {
    contactList.innerHTML = '';
    selected.clear();
    updateMergeBar();

    if (!contacts.length) {
        document.getElementById('noContacts').classList.remove('hidden');
        return;
    }

    document.getElementById('noContacts').classList.add('hidden');

    contacts.forEach(c => {
        contactList.innerHTML += `
        <li class="flex items-center gap-4 p-4 border-b hover:bg-slate-50">

            <!-- CHECKBOX SAFE -->


            <!-- INFO -->
            <div class="flex-1 flex justify-between items-center">
                <div>
                    <input type="checkbox" onchange="toggleSelect(${c.id}, this.checked)">
                    <div class="font-bold">${c.first_name} ${c.last_name ?? ''}</div>
                    <div class="text-xs text-gray-400">${c.company ?? '-'}</div>
                </div>

                <div class="flex gap-2">
                    <button onclick="editContact(${c.id})">✏️</button>
                    <button onclick="deleteContact(${c.id})">🗑️</button>
                </div>
            </div>
        </li>`;
    });
}

/* ================= SELECT ================= */
function toggleSelect(id, checked) {
    checked ? selected.add(id) : selected.delete(id);
    updateMergeBar();
}

function updateMergeBar() {
    const bar = document.getElementById('mergeBar');
    const count = document.getElementById('selectedCount');

    if (selected.size >= 2) {
        bar.classList.remove('hidden');
        count.innerText = `${selected.size} Selected`;
    } else {
        bar.classList.add('hidden');
    }
}

/* ================= MERGE ================= */
async function mergeSelected() {
    const ids = [...selected];
    await fetch('/contacts/merge', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
            master_id: ids[0],
            secondary_ids: ids.slice(1)
        })
    });

    loadContacts();
}

/* ================= DELETE ================= */
async function deleteContact(id) {
    await fetch(`/contacts/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrf }
    });
    loadContacts();
}

/* ================= EDIT ================= */
function editContact(id) {
    window.location.href = `/contacts?edit=${id}`;
}
