<x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium CRM Contacts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Modern Input Styling */
        .crm-input {
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }
        .crm-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-800">

    <div class="max-w-6xl mx-auto p-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Contacts Directory</h1>
                <p class="text-slate-500 font-medium">Manage your relationships and track interactions.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input id="search" type="text" placeholder="Quick search..." 
                        class="pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl w-64 crm-input shadow-sm text-sm">
                </div>
                <button onclick="document.getElementById('contactFormCard').scrollIntoView({behavior: 'smooth'})" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl font-bold shadow-lg shadow-indigo-200 transition-all active:scale-95 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Contact
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-5">
                <div id="contactFormCard" class="bg-white rounded-[32px] border border-slate-100 shadow-xl shadow-slate-200/50 p-8 sticky top-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-800">Contact Details</h2>
                    </div>

                    <form id="contactForm" class="space-y-4">
                        <input type="hidden" id="contact_id">
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1 block ml-1">First Name</label>
                                <input id="first_name" class="w-full crm-input p-3 rounded-xl text-sm font-semibold bg-slate-50/50" placeholder="John">
                            </div>
                            <div>
                                <label class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1 block ml-1">Last Name</label>
                                <input id="last_name" class="w-full crm-input p-3 rounded-xl text-sm font-semibold bg-slate-50/50" placeholder="Doe">
                            </div>
                        </div>

                        <div>
                            <label class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1 block ml-1">Company</label>
                            <input id="company" class="w-full crm-input p-3 rounded-xl text-sm font-semibold bg-slate-50/50" placeholder="Tech Industries Ltd.">
                        </div>

                        <div>
                            <label class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1 block ml-1">Profile Image</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-indigo-400 transition-colors cursor-pointer group">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-8 w-8 text-slate-400 group-hover:text-indigo-500" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    <div class="flex text-xs text-slate-600">
                                        <label for="profile_image" class="relative cursor-pointer bg-white rounded-md font-bold text-indigo-600 hover:text-indigo-500">
                                            <span>Upload a file</span>
                                            <input id="profile_image" type="file" class="sr-only">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <input class="w-full pl-10 crm-input p-3 rounded-xl text-sm font-semibold email" placeholder="email@example.com">
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <input class="w-full pl-10 crm-input p-3 rounded-xl text-sm font-semibold phone" placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div id="customFields" class="space-y-2"></div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white p-4 rounded-2xl font-bold transition-all shadow-xl shadow-slate-200 mt-4">
                            Save Contact
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                        <h3 class="font-black text-slate-800 uppercase tracking-widest text-xs">Recent Connections</h3>
                        <span class="text-[10px] font-bold bg-indigo-100 text-indigo-700 px-2 py-1 rounded-lg">LIVE UPDATES</span>
                    </div>
                    
                    <ul id="contactList" class="divide-y divide-slate-50"></ul>

                    <div id="noContacts" class="py-20 text-center hidden">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <p class="text-slate-400 font-bold">No contacts found</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div id="mergeBar"
    class="hidden fixed bottom-8 left-1/2 -translate-x-1/2
           bg-slate-900 text-white px-8 py-4 rounded-2xl
           shadow-2xl flex items-center gap-6 z-50">

    <span id="selectedCount"
        class="font-bold text-indigo-400 text-sm">0 Selected</span>

    <button onclick="mergeSelected()"
        class="bg-indigo-600 hover:bg-indigo-500
               px-6 py-2 rounded-xl font-bold">
        Merge Selected
    </button>
</div>

</body>
</html>
<script src="{{ asset('js/contacts.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const editId = params.get('edit');

    if (editId) {
        loadContactForEdit(editId);
    }
});

async function loadContactForEdit(id) {
    const res = await fetch(`/contacts/${id}`);
    const contact = await res.json();

    document.getElementById('contact_id').value = contact.id;
    first_name.value = contact.first_name;
    last_name.value = contact.last_name;
    company.value = contact.company;

    // emails
    document.querySelector('.email').value = contact.emails[0]?.email ?? '';

    // phones
    document.querySelector('.phone').value = contact.phones[0]?.phone ?? '';
}

</script>
</x-app-layout>
