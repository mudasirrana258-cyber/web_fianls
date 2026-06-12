<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen font-sans">

    <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
        
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 pb-5 border-b border-slate-200">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-slate-900">System Analytics Overview</h1>
                <p class="text-sm text-slate-500 mt-1">Real-time monitoring database operations, user contributions, and system logs.</p>
            </div>
            <button onclick="downloadPDF()" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md transition duration-200 flex items-center justify-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Export PDF Report
            </button>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total System Users</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ count($users) }}</h3>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Items/Tasks Added</p>
                <h3 class="text-2xl font-bold text-indigo-600 mt-1">{{ $users->sum('movies_count') }}</h3>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">System Administrators</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $chartData['admins'] ?? 0 }}</h3>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Recent Change Logs</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ count($logs) }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 mb-1">User Roles</h3>
                    <p class="text-xs text-slate-400 mb-4">Ratio of standard users to system administrators</p>
                </div>
                <div class="relative max-h-[220px] flex justify-center">
                    <canvas id="roleChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 mb-1">Task Contributions</h3>
                    <p class="text-xs text-slate-400 mb-4">Proportion of added entries per registered user</p>
                </div>
                <div class="relative max-h-[220px] flex justify-center">
                    <canvas id="taskChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col">
                <div class="mb-4">
                    <h3 class="font-bold text-slate-800 mb-1">User Registry</h3>
                    <p class="text-xs text-slate-400">Detailed baseline profiles of operational users</p>
                </div>
                <div class="overflow-y-auto max-h-[220px] custom-scrollbar pr-1">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs font-semibold text-slate-400 uppercase bg-slate-50 sticky top-0">
                            <tr>
                                <th class="py-2 px-3">Name</th>
                                <th class="py-2 px-3">Role</th>
                                <th class="py-2 px-3 text-right">Activity</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-2.5 px-3 font-semibold text-slate-700">{{ $user->name }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $user->is_admin ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-100' }}">
                                        {{ $user->is_admin ? 'Admin' : 'User' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-right text-slate-500 font-medium">{{ $user->movies_count ?? $user->tasks_count ?? 0 }} items</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-slate-50/50">
                <div>
                    <h2 class="font-bold text-lg text-slate-800">Database Change Logs & Audit Trail</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Live tracking record detailing which accounts initialized database transactions.</p>
                </div>
                <button onclick="document.getElementById('logModal').classList.remove('hidden')" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 transition">
                    Expand Raw Stream Logs 
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-100/70 text-slate-500 text-xs font-bold uppercase border-b border-slate-200">
                        <tr>
                            <th class="p-4 w-48">Timestamp / Date</th>
                            <th class="p-4 w-44">Triggered By</th>
                            <th class="p-4 w-32">Event / Action</th>
                            <th class="p-4">Structural Log & Metadata Alterations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 text-xs font-mono text-slate-500 whitespace-nowrap">
                                    {{ $log->created_at ?? now()->format('Y-m-d H:i:s') }}
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-slate-200 text-[10px] font-bold flex items-center justify-center text-slate-600">
                                            {{ strtoupper(substr($log->user->name ?? 'SYS', 0, 2)) }}
                                        </div>
                                        <span class="font-medium text-slate-700 text-xs">{{ $log->user->name ?? 'System Process' }}</span>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold tracking-wide uppercase 
                                        {{ str_contains(strtolower(json_encode($log)), 'create') || str_contains(strtolower(json_encode($log)), 'add') ? 'bg-emerald-50 text-emerald-700' : '' }}
                                        {{ str_contains(strtolower(json_encode($log)), 'update') || str_contains(strtolower(json_encode($log)), 'edit') ? 'bg-blue-50 text-blue-700' : '' }}
                                        {{ str_contains(strtolower(json_encode($log)), 'delete') || str_contains(strtolower(json_encode($log)), 'remove') ? 'bg-rose-50 text-rose-700' : '' }}
                                    ">
                                        {{ $log->action ?? 'Modified' }}
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-mono text-slate-600">
                                    <div class="bg-slate-50 p-2 rounded border border-slate-100 max-w-2xl overflow-x-auto whitespace-pre-wrap">
                                        {{ is_string($log) ? $log : json_encode($log->details ?? $log) }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-slate-400 text-sm">
                                    No database change vectors or modifications recorded within the current scope window.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="logModal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white w-full max-w-3xl p-6 rounded-2xl max-h-[85vh] flex flex-col shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                <h2 class="font-black text-xl text-slate-800">Raw System Stream Trace</h2>
                <button onclick="document.getElementById('logModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">✕</button>
            </div>
            <div class="overflow-y-auto bg-slate-900 text-slate-200 p-4 rounded-xl font-mono text-xs leading-relaxed flex-1">
                @foreach($logs as $log)
                    <div class="py-1 border-b border-slate-800/60 last:border-0">{{ is_string($log) ? $log : json_encode($log) }}</div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="document.getElementById('logModal').classList.add('hidden')" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">Close Terminal View</button>
            </div>
        </div>
    </div>

    <script>
        // Chart 1: Role Configuration Breakdowns
        new Chart(document.getElementById('roleChart'), {
            type: 'pie',
            data: { 
                labels: ['Standard Users', 'Administrators'], 
                datasets: [{ 
                    data: [{{ $chartData['users'] ?? 0 }}, {{ $chartData['admins'] ?? 0 }}],
                    backgroundColor: ['#4f46e5', '#f59e0b'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }] 
            },
            options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }, responsive: true, maintainAspectRatio: false }
        });

        // Chart 2: Dynamic User Task Graph Extraction from Laravel Array Collection
        new Chart(document.getElementById('taskChart'), {
            type: 'doughnut',
            data: { 
                labels: [
                    @foreach($users as $user)
                        "{{ $user->name }}",
                    @endforeach
                ], 
                datasets: [{ 
                    label: 'Tasks Added',
                    data: [
                        @foreach($users as $user)
                            {{ $user->movies_count ?? $user->tasks_count ?? 0 }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#6366f1', '#10b981', '#3b82f6', '#ec4899', '#8b5cf6', '#f43f5e', '#06b6d4', '#eab308'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }] 
            },
            options: { 
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } },
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%'
            }
        });

        // PDF Generation Layout Structure
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.setFont("helvetica", "bold");
            doc.text("System Audit Analytics & Operations Log Report", 14, 20);
            doc.setFont("helvetica", "normal");
            doc.setFontSize(10);
            doc.text(`Generated on: ${new Date().toLocaleString()}`, 14, 28);
            doc.text("See dynamic web page application window for chart breakdowns and metadata log tracking strings.", 14, 36);
            doc.save("System-Audit-Report.pdf");
        }
    </script>
</body>
</html>