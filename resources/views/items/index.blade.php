@extends('layout')

@section('page_title', 'Daftar Barang')

@section('content')

{{-- Stat Cards with Animations --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    {{-- Total Barang Card --}}
    <div class="animate-initial animate-fade-in-up animate-delay-100 bg-card border border-border rounded-xl p-5 card-hover group">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center group-hover:animate-pulse-glow transition-all duration-300">
                <svg class="w-5 h-5 text-accent icon-hover-rotate" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Total</span>
        </div>
        <p class="text-3xl font-bold text-foreground mb-1 animate-count-up" style="animation-delay: 300ms;">{{ $items->count() }}</p>
        <p class="text-sm text-muted-foreground">Barang tersedia</p>
    </div>
    
    {{-- Stok Rendah Card --}}
    <div class="animate-initial animate-fade-in-up animate-delay-200 bg-card border border-border rounded-xl p-5 card-hover group hover:border-yellow-500/50">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-yellow-500/10 flex items-center justify-center transition-all duration-300">
                <svg class="w-5 h-5 text-yellow-400 group-hover:animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Rendah</span>
        </div>
        <p class="text-3xl font-bold text-yellow-400 mb-1 animate-count-up" style="animation-delay: 400ms;">
            {{ $items->filter(fn($i) => $i->stock_barang > 0 && $i->stock_barang <= 5)->count() }}
        </p>
        <p class="text-sm text-muted-foreground">Stok rendah</p>
    </div>
    
    {{-- Stok Habis Card --}}
    <div class="animate-initial animate-fade-in-up animate-delay-300 bg-card border border-border rounded-xl p-5 card-hover group hover:border-destructive/50">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-destructive/10 flex items-center justify-center transition-all duration-300">
                <svg class="w-5 h-5 text-destructive group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Habis</span>
        </div>
        <p class="text-3xl font-bold text-destructive mb-1 animate-count-up" style="animation-delay: 500ms;">
            {{ $items->filter(fn($i) => $i->stock_barang == 0)->count() }}
        </p>
        <p class="text-sm text-muted-foreground">Stok habis</p>
    </div>
</div>

{{-- Table Card with Animation --}}
<div class="animate-initial animate-fade-in-up animate-delay-400 bg-card border border-border rounded-xl overflow-hidden">

    {{-- Table Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-border">
        <h2 class="text-sm font-semibold text-foreground flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
            Daftar Barang
        </h2>
        <div class="flex items-center gap-2 flex-wrap">
            {{-- Search --}}
            <div class="relative flex-1 sm:flex-none group">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground group-focus-within:text-accent transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text"
                       id="search-input"
                       placeholder="Cari barang..."
                       class="w-full sm:w-52 text-sm bg-secondary border border-transparent rounded-lg pl-9 pr-4 py-2
                              text-foreground placeholder-muted-foreground
                              focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent/50
                              transition-all duration-200">
            </div>
            
            {{-- Export PDF Button --}}
            <button onclick="exportToPDF()"
                    class="flex items-center gap-2 bg-destructive/10 text-destructive text-sm
                           font-medium px-4 py-2 rounded-lg hover:bg-destructive/20 
                           transition-all duration-200 btn-hover border border-destructive/20">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                </svg>
                <span class="hidden sm:inline">Export PDF</span>
            </button>
            
            {{-- Tambah Barang Button --}}
            <a href="{{ route('items.create') }}"
               class="flex items-center gap-2 bg-accent text-accent-foreground text-sm
                      font-medium px-4 py-2 rounded-lg hover:bg-accent/90 
                      transition-all duration-200 shadow-lg shadow-accent/20 btn-hover">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                </svg>
                <span class="hidden sm:inline">Tambah</span>
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="items-table">
            <thead>
                <tr class="bg-secondary/50 border-b border-border">
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-28">Kode</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Nama Barang</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-28">Stok</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-36">Harga</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-32 print-hide">Aksi</th>
                </tr>
            </thead>
            <tbody id="item-table-body" class="divide-y divide-border">
                @include('items._item_list')
            </tbody>
        </table>
    </div>
</div>

{{-- PDF Export Script --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

<script>
    // Search functionality
    const searchInput = document.getElementById('search-input');
    const tableBody = document.getElementById('item-table-body');

    searchInput.addEventListener('input', function() {
        let query = this.value;

        fetch(`{{ route('items.index') }}?search=${query}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(data => {
            tableBody.innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    });

    // Export to PDF functionality
    function exportToPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Title
        doc.setFontSize(18);
        doc.setFont('helvetica', 'bold');
        doc.text('Laporan Data Barang', 14, 22);
        
        // Subtitle with date
        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(100);
        const today = new Date().toLocaleDateString('id-ID', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        doc.text('Dicetak pada: ' + today, 14, 30);
        
        // Company info
        doc.text('Stock Manager - Premium System', 14, 36);
        
        // Line separator
        doc.setDrawColor(0, 200, 150);
        doc.setLineWidth(0.5);
        doc.line(14, 40, 196, 40);
        
        // Get table data
        const table = document.getElementById('items-table');
        const rows = table.querySelectorAll('tbody tr');
        
        let tableData = [];
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 0 && !row.querySelector('td[colspan]')) {
                // Skip the action column (last column)
                let rowData = [];
                for (let i = 0; i < cells.length - 1; i++) {
                    rowData.push(cells[i].textContent.trim());
                }
                tableData.push(rowData);
            }
        });
        
        // If no data
        if (tableData.length === 0) {
            doc.setFontSize(12);
            doc.setTextColor(150);
            doc.text('Tidak ada data barang untuk ditampilkan.', 14, 55);
        } else {
            // Create table
            doc.autoTable({
                startY: 45,
                head: [['Kode', 'Nama Barang', 'Stok', 'Harga']],
                body: tableData,
                theme: 'grid',
                headStyles: {
                    fillColor: [0, 200, 150],
                    textColor: [0, 0, 0],
                    fontStyle: 'bold',
                    halign: 'left'
                },
                bodyStyles: {
                    textColor: [50, 50, 50]
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },
                columnStyles: {
                    0: { cellWidth: 30 },
                    1: { cellWidth: 'auto' },
                    2: { cellWidth: 25, halign: 'center' },
                    3: { cellWidth: 40, halign: 'right' }
                },
                margin: { left: 14, right: 14 }
            });
        }
        
        // Footer
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.setTextColor(150);
            doc.text(
                'Halaman ' + i + ' dari ' + pageCount,
                doc.internal.pageSize.width / 2,
                doc.internal.pageSize.height - 10,
                { align: 'center' }
            );
        }
        
        // Save the PDF
        const fileName = 'laporan-barang-' + new Date().toISOString().slice(0, 10) + '.pdf';
        doc.save(fileName);
        
        // Show success notification
        showNotification('PDF berhasil diexport!', 'success');
    }
    
    // Notification function
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-in-right
            ${type === 'success' ? 'bg-accent text-accent-foreground' : 'bg-destructive text-destructive-foreground'}`;
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    ${type === 'success' 
                        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                        : '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>'}
                </svg>
                <span class="font-medium">${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'fadeIn 0.3s ease-out reverse forwards';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
</script>

<style>
    @media print {
        .print-hide {
            display: none !important;
        }
    }
</style>

@endsection
