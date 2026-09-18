@extends('layouts.admin')
@section('title', $purchaseOrder->exists ? 'Edit Purchase Order' : 'Buat Purchase Order')

@section('content')
<div class="card p-4">
    <h5 class="mb-3">{{ $purchaseOrder->exists ? "Edit PO {$purchaseOrder->nomor_po}" : 'Buat Purchase Order' }}</h5>

    <form method="POST" action="{{ $purchaseOrder->exists ? route('admin.purchase-order.update', $purchaseOrder) : route('admin.purchase-order.store') }}">
        @csrf
        @if($purchaseOrder->exists) @method('PUT') @endif

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" @selected(old('supplier_id', $purchaseOrder->supplier_id) == $s->id)>{{ $s->nama_supplier }}</option>
                    @endforeach
                </select>
                @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', optional($purchaseOrder->tanggal)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" rows="2" class="form-control">{{ old('catatan', $purchaseOrder->catatan) }}</textarea>
            </div>
        </div>

        <h6 class="mb-2">Item Produk</h6>
        <table class="table" id="item-table">
            <thead><tr><th style="width:35%">Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
                @php $items = old('items', $purchaseOrder->items->map(fn($i) => ['product_id'=>$i->product_id,'qty'=>$i->qty,'harga'=>$i->harga])->toArray() ?: [['product_id'=>'','qty'=>1,'harga'=>0]]); @endphp
                @foreach($items as $i => $item)
                <tr class="item-row">
                    <td>
                        <select name="items[{{ $i }}][product_id]" class="form-select product-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $p)
                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" @selected($item['product_id']==$p->id)>{{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="items[{{ $i }}][qty]" value="{{ $item['qty'] }}" min="1" class="form-control qty-input" required></td>
                    <td><input type="number" name="items[{{ $i }}][harga]" value="{{ $item['harga'] }}" min="0" step="0.01" class="form-control harga-input" required></td>
                    <td class="subtotal-cell align-middle">Rp 0</td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button type="button" id="add-row" class="btn btn-sm btn-outline-primary mb-3"><i class="bi bi-plus"></i> Tambah Item</button>

        <h5 class="text-end">Total: <span id="grand-total">Rp 0</span></h5>

        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            <a href="{{ route('admin.purchase-order.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
let rowIndex = {{ count($items) }};

function formatRupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

function recalc() {
    let grandTotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const subtotal = qty * harga;
        row.querySelector('.subtotal-cell').textContent = formatRupiah(subtotal);
        grandTotal += subtotal;
    });
    document.getElementById('grand-total').textContent = formatRupiah(grandTotal);
}

document.getElementById('item-table').addEventListener('change', (e) => {
    if (e.target.classList.contains('product-select')) {
        const opt = e.target.selectedOptions[0];
        const row = e.target.closest('tr');
        if (opt && opt.dataset.harga) row.querySelector('.harga-input').value = opt.dataset.harga;
    }
    recalc();
});
document.getElementById('item-table').addEventListener('input', recalc);

document.getElementById('add-row').addEventListener('click', () => {
    const tbody = document.querySelector('#item-table tbody');
    const productOptions = document.querySelector('.product-select').innerHTML;
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td><select name="items[${rowIndex}][product_id]" class="form-select product-select" required>${productOptions}</select></td>
        <td><input type="number" name="items[${rowIndex}][qty]" value="1" min="1" class="form-control qty-input" required></td>
        <td><input type="number" name="items[${rowIndex}][harga]" value="0" min="0" step="0.01" class="form-control harga-input" required></td>
        <td class="subtotal-cell align-middle">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></td>`;
    tbody.appendChild(tr);
    rowIndex++;
});

document.getElementById('item-table').addEventListener('click', (e) => {
    if (e.target.closest('.remove-row')) {
        e.target.closest('tr').remove();
        recalc();
    }
});

recalc();
</script>
@endpush
