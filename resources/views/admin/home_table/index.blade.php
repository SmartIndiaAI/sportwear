@extends('layouts.admin')

@section('title', 'Homepage Table Matrix')

@section('content')
<div class="max-w-6xl">
    <div class="bg-black/30 border border-white/5 rounded-3xl overflow-hidden backdrop-blur-md">
        <div class="p-8 border-b border-white/5 bg-white/5 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-black uppercase tracking-widest text-white">Dynamic Grid Orchestrator</h3>
                <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Define structural dimensions and populate cell telemetry</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 bg-black/40 p-2 rounded-xl border border-white/10">
                    <div class="space-y-1">
                        <label class="text-[9px] uppercase font-black tracking-widest text-gray-500 block">Rows</label>
                        <input type="number" id="rows" value="{{ $tableConfig['rows'] }}" min="1" onchange="generateGrid()"
                               class="w-16 bg-white/5 border border-white/10 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                    <div class="text-gray-700 font-bold">×</div>
                    <div class="space-y-1">
                        <label class="text-[9px] uppercase font-black tracking-widest text-gray-500 block">Columns</label>
                        <input type="number" id="cols" value="{{ $tableConfig['cols'] }}" min="1" onchange="generateGrid()"
                               class="w-16 bg-white/5 border border-white/10 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#E63946]">
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.home_table.update') }}" method="POST" class="p-8 space-y-8">
            @csrf
            {{-- Hidden inputs to pass dimensions --}}
            <input type="hidden" name="rows" id="hidden_rows" value="{{ $tableConfig['rows'] }}">
            <input type="hidden" name="cols" id="hidden_cols" value="{{ $tableConfig['cols'] }}">

            <div class="overflow-x-auto p-2 bg-black/20 rounded-2xl border border-white/5 custom-scrollbar">
                <div id="grid-container" class="min-w-full inline-block align-middle">
                    <!-- Dynamic Grid Manifests Here -->
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex items-center justify-between">
                <p class="text-[10px] text-gray-600 uppercase tracking-widest">Structural synchronization will manifest instantly in the featured sector.</p>
                <button type="submit" class="bg-[#E63946] text-white px-10 py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-red-600 transition-all shadow-2xl">
                    Deploy Grid Pulse
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const initialConfig = @json($tableConfig);

    function generateGrid() {
        const rows = parseInt(document.getElementById('rows').value) || 1;
        const cols = parseInt(document.getElementById('cols').value) || 1;
        
        // Sync hidden fields for form submission
        document.getElementById('hidden_rows').value = rows;
        document.getElementById('hidden_cols').value = cols;

        const container = document.getElementById('grid-container');
        
        let html = `<table class="w-full border-collapse">`;
        for(let r = 0; r < rows; r++) {
            html += `<tr>`;
            for(let c = 0; c < cols; c++) {
                const key = `${r}_${c}`;
                const val = (initialConfig.data && initialConfig.data[key]) ? initialConfig.data[key] : '';
                html += `<td class="p-2 border border-white/5">
                            <input type="text" name="cell[${key}]" value="${val}" placeholder="R${r+1} C${c+1}"
                                   class="w-full bg-white/5 border-2 border-transparent rounded-lg px-4 py-3 text-xs font-black uppercase text-white focus:bg-black/40 focus:border-[#E63946] transition-all outline-none">
                         </td>`;
            }
            html += `</tr>`;
        }
        html += `</table>`;
        container.innerHTML = html;
    }

    document.addEventListener('DOMContentLoaded', generateGrid);
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(230,57,70,0.3); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(230,57,70,0.5); }
</style>
@endsection
