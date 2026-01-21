<x-app-layout>
    <style>
        /* Custom Thin Scrollbar for the Recent Records */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }
    </style>

    <div class="py-8 bg-[#fdfdfe] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Welcome Back! 👋</h1>
                    <p class="text-slate-500 font-medium">Your CRM performance is looking great today.</p>
                </div>
                <div class="text-sm font-bold text-indigo-600 bg-indigo-50 px-4 py-2 rounded-full">
                    {{ now()->format('D, d M Y') }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm hover:shadow-indigo-100 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <span class="text-xs font-black text-green-500 bg-green-50 px-2 py-1 rounded-lg">+12%</span>
                    </div>
                    <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Total Contacts</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $totalContacts }}</h3>
                </div>

                <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm hover:shadow-indigo-100 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-blue-50 rounded-2xl text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                    </div>
                    <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">New Leads</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">24</h3>
                </div>

                <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm hover:shadow-indigo-100 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-purple-50 rounded-2xl text-purple-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    </div>
                    <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Meetings</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">12</h3>
                </div>

                <div class="bg-slate-900 p-6 rounded-[24px] shadow-xl shadow-indigo-100 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-600/20 rounded-full blur-2xl group-hover:bg-indigo-600/40 transition-all"></div>
                    <p class="text-indigo-400 text-[11px] font-black uppercase tracking-widest relative z-10">Quick Action</p>
                    <a href="/contacts" class="mt-4 bg-indigo-600 hover:bg-indigo-500 text-white text-center py-3 rounded-xl font-bold transition-all active:scale-95 relative z-10 shadow-lg shadow-indigo-500/30">
                        + Add New Lead
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h3 class="text-xl font-black text-slate-800">Recent Contacts</h3>
                        <div class="relative w-full sm:w-72">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                            <input type="text" id="contactSearch" placeholder="Search..."
                                class="pl-10 border-slate-100 bg-slate-50 rounded-xl px-4 py-2 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition-all">
                        </div>
                    </div>

                    <div class="max-h-[450px] overflow-y-auto custom-scrollbar">
                        <table class="w-full text-left border-collapse">
                            <thead class="sticky top-0 bg-white/95 backdrop-blur-sm z-10 border-b border-slate-100">
                                <tr>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest">Contact</th>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest">Company</th>
                                    <th class="px-8 py-4 text-[11px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                </tr>
                            </thead>
                            <tbody id="contactsBody" class="divide-y divide-slate-50">
                                @forelse($recentContacts as $contact)
                                    <tr class="hover:bg-slate-50/80 transition-colors contact-row group cursor-pointer"
  onclick="goToEdit({{ $contact->id }})">
                                        <td class="px-8 py-4 flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-indigo-100">
                                                {{ strtoupper(substr($contact->first_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-700 contact-name group-hover:text-indigo-600 transition-colors">
                                                    {{ $contact->first_name }} {{ $contact->last_name }}
                                                </p>
                                                <p class="text-[11px] text-slate-400 font-medium contact-email">
                                                    {{ $contact->emails->first()->email ?? '—' }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="px-8 py-4 text-sm font-bold text-slate-600 contact-company">
                                            {{ $contact->company ?? '—' }}
                                        </td>
                                        <td class="px-8 py-4">
                                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider border border-emerald-100">
                                                Active Lead
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-20 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-4 bg-slate-50 rounded-full mb-3">
                                                   <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                                </div>
                                                <p class="text-slate-400 font-bold">No contacts found</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8 flex flex-col">
                    <h3 class="text-xl font-black text-slate-800 mb-6">Growth Analytics</h3>
                    <div class="h-48 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400 hover:bg-slate-100 transition-colors cursor-pointer">
                        <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" /></svg>
                        <p class="text-xs font-black uppercase tracking-widest">Chart Insights</p>
                    </div>
                    
                    <div class="mt-8 space-y-6">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Email Reach</span>
                                <span class="text-sm font-black text-indigo-600">84%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-full rounded-full" style="width: 84%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Closing Rate</span>
                                <span class="text-sm font-black text-blue-600">62%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full rounded-full" style="width: 62%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="mergeBar" class="hidden fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900/90 backdrop-blur-md text-white px-8 py-4 rounded-2xl shadow-2xl flex items-center gap-8 border border-slate-700 z-50">
        <div class="flex flex-col">
            <span id="selectedCount" class="font-black text-indigo-400 text-sm">0 Selected</span>
            <span class="text-[10px] text-slate-400 font-bold uppercase">Ready to merge</span>
        </div>
        <button onclick="mergeSelected()" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2 rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20">
            Merge Records
        </button>
    </div>
    <script>
function goToEdit(contactId) {
    window.location.href = `/contacts?edit=${contactId}`;
}
</script>

</x-app-layout>
